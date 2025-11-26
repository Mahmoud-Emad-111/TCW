<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Helpers\MyApp;
use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentDetails;
use App\Models\EnrollmentTransaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfigController extends Controller
{
    public function configurations()
    {
        $data = Configuration::where('config_type', '<>', 'payment_settings')->get()->pluck('config_value', 'config_key');
        $payment_gateways = Configuration::where('config_type', 'payment_settings')->whereNotIn('config_key', ['digital_payment', 'offline_payment'])->where('status', '1')->get()->pluck('config_key');
        $currency_code = isset($data['currency_code']) ? $data['currency_code'] : "USD";
        $currency_symbol = MyApp::CURRENCIES[$currency_code]['currency_symbol'];
        return response()->json([
            "business_name" => isset($data['business_name']) ? $data['business_name'] : null,
            "logo" => isset($data['fav_icon']) ? Storage::url($data['fav_icon']) : null,
            "country_code" => isset($data['operation_country']) ? $data['operation_country'] : null,
            "business_address" => isset($data['business_address']) ? $data['business_address'] : null,
            "business_email" => isset($data['platform_email']) ? $data['platform_email'] : null,
            "currency_decimal_point" => isset($data['point_after_currency']) ? $data['point_after_currency'] : null,
            "currency_symbol_position" => isset($data['currency_symbol_position']) ? $data['currency_symbol_position'] : null,
            "currency_code" => $currency_code,
            "currency_symbol" => $currency_symbol,
            "privacy_policy" => isset($data['privacy_policy']) ? $data['privacy_policy'] : null,
            "terms_and_conditions" => isset($data['terms_and_conditions']) ? $data['terms_and_conditions'] : null,
            "cancelation_policy" => isset($data['cancelation_policy']) ? $data['cancelation_policy'] : null,
            "refund_policy" => isset($data['refund_policy']) ? $data['refund_policy'] : null,
            "about_us" => isset($data['about_us']) ? $data['about_us'] : null,
            "country" => isset($data['country']) ? $data['country'] : null,
            "default_location" => isset($data['default_location']) ? $data['default_location'] : null,
            "app_url_android" => isset($data['app_url_android']) ? $data['app_url_android'] : null,
            "app_url_ios" => isset($data['app_url_ios']) ? $data['app_url_ios'] : null,
            "sms_verification" => isset($data['sms_verification']) ? $data['sms_verification'] : null,
            "map_api_key" => isset($data['map_api_key']) ? $data['map_api_key'] : null,
            "pagination_limit" => isset($data['pagination_limit']) ? $data['pagination_limit'] : null,
            "languages" => isset($data['languages']) ? $data['languages'] : null,
            "currencies" => isset($data['currencies']) ? $data['currencies'] : null,
            "countries" => isset($data['countries']) ? $data['countries'] : null,
            "time_zone" => isset($data['time_zone']) ? $data['time_zone'] : null,
            "payment_gateways" => $payment_gateways,
        ]);
    }

    public function business_summary()
    {
        $instructor_id = auth()->user()->instructor->id;
        $last_three_enrollments = Enrollment::leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
            ->where('enrollment_details.instructor_id', $instructor_id)
            ->orderBy('enrollments.created_at', 'desc')->limit(3)->get();

        $total_course = Course::where('instructor_id', $instructor_id)->count();
        $total_student = EnrollmentDetails::where('instructor_id', $instructor_id)->count();
        $total_commission = EnrollmentTransaction::where('instructor_id', $instructor_id)->sum('admin_commission');

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_course' => $total_course,
                'total_student' => $total_student,
                'total_earning' => seller_total_earning(auth()->id()),
                'total_commission' => $total_commission,
                'last_three_enrollments' => $last_three_enrollments,
            ]
        ]);
    }
}
