<?php

namespace App\Http\Controllers\Api;

use App\Helpers\MyApp;
use App\Models\Configuration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ConfigurationController extends Controller
{

    public function configurations()
    {
        $data = Configuration::where('config_type', '<>', 'payment_settings')->get()->pluck('config_value', 'config_key');
        $payment_gateways = Configuration::where('config_type', 'payment_settings')->where('status', '1')->get()->pluck('config_key');
        $currency_code = isset($data['currency_code']) ? $data['currency_code'] : "USD";
        $currency_symbol = MyApp::CURRENCIES[$currency_code]['currency_symbol'];
        return response()->json([
            "business_name" => isset($data['business_name']) ? $data['business_name'] : null,
            "logo" => isset($data['fav_icon']) ? Storage::url($data['fav_icon']) : null,
            "country_code" => isset($data['operation_country']) ? $data['operation_country'] : null,
            "business_address" => isset($data['business_address']) ? $data['business_address'] : null,
            "business_email" => isset($data['platform_email']) ? $data['platform_email'] : null,
            "business_phone" => isset($data['business_phone']) ? $data['business_phone'] : null,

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
            "app_minimum_version_android" => (isset($data['app-configuration']) && isset(json_decode($data['app-configuration'], true)['android_min_version'])) ? json_decode($data['app-configuration'], true)['android_min_version'] : null,
            "app_minimum_version_ios" => (isset($data['app-configuration']) && isset(json_decode($data['app-configuration'], true)['ios_min_version'])) ? json_decode($data['app-configuration'], true)['ios_min_version'] : null,
            "maintenance_mode" => (bool)(isset($data['maintenance_mode']) ? $data['maintenance_mode'] : false),
        ]);
    }

    public function pages()
    {
        $data = Configuration::where('config_type', 'page_setup')->where('status', '1')->get()->pluck('config_value', 'config_key');
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}
