<?php

namespace Database\Seeders;

use App\Models\Configuration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'config_type' => 'payment_settings',
                'config_key' => 'digital_payment',
                'config_value' => '0',
                'status' => 1
            ],
            [
                'config_type' => 'payment_settings',
                'config_key' => 'offline_payment',
                'config_value' => '0',
                'status' => 1
            ],
            [
                'config_type' => 'discount_settings',
                'config_key' => 'discount_cost_bearer',
                'config_value' => 'instructor',
                'status' => 1
            ],
            [
                'config_type' => 'discount_settings',
                'config_key' => 'coupon_cost_bearer',
                'config_value' => 'admin',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'business_name',
                'config_value' => 'Garrett Villarreal',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'business_phone',
                'config_value' => '',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'business_address',
                'config_value' => '',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'operation_country',
                'config_value' => 'AU',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'currency_symbol',
                'config_value' => 'USD',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'default_admin_commission',
                'config_value' => '10',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'minimum_withdraw_amount',
                'config_value' => '100',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'copywrite_text',
                'config_value' => 'Coyright Text',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'point_after_currency',
                'config_value' => '2',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'pagination_limit',
                'config_value' => '20',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'password_verification_method',
                'config_value' => 'email',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'cookies_text',
                'config_value' => 'cookies_text',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'fav_icon',
                'config_value' => 'business_settings/fav_icon.png',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'cover_image',
                'config_value' => 'business_settings/cover_image.png',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'currency_symbol_position',
                'config_value' => 'left',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'currency_code',
                'config_value' => 'USD',
                'status' => 1
            ],
            [
                'config_type' => 'notifications',
                'config_key' => 'notifications',
                'config_value' => 'Hello dear',
                'status' => 1
            ],
            [
                'config_type' => '3rdparty',
                'config_key' => 'firebase',
                'config_value' => '{\"server_key\":\"server_key\"}',
                'status' => 1
            ],
            [
                'config_type' => '3rdparty',
                'config_key' => 'open_ai',
                'config_value' => '{\"server_key\":\"server_key\"}',
                'status' => 1
            ],
            [
                'config_type' => '3rdparty',
                'config_key' => 'recaptcha',
                'config_value' => '{\"site_key\":\"Site Key\",\"secret_key\":\"Secret Key\"}',
                'status' => 1
            ],
            [
                'config_type' => '3rdparty',
                'config_key' => 'app-configuration',
                'config_value' => '{\"android_min_version\":\"2.10.0\",\"ios_min_version\":\"1.2.0\"}',
                'status' => 1
            ],
            [
                'config_type' => 'sms_settings',
                'config_key' => 'twilio',
                'config_value' => '{\"sid\":\"Dicta esse possimus\",\"service_id\":\"Nam sunt expedita p\",\"token_key\":\"Temporibus ex volupt\",\"from_key\":\"Laborum cupidatat in\",\"otp_templete\":\"Irure corporis labor\"}',
                'status' => 1
            ],
            [
                'config_type' => 'payment_settings',
                'config_key' => 'stripe',
                'config_value' => '{\"publishable_key\":\"pk_test_51OVTFQJ8DN6JXVg3Ki53t1RvTJlZvx3glQ2JUZNv7n3gGL4ecHJGp7bw0oVsSbY85FCG8djL4dmKMHKnutynrSrx00Dkb9bXP8\",\"secret_key\":\"sk_test_51OVTFQJ8DN6JXVg30OD09M311rI9qzojMor2KUrHoMZbtPjREmQMO03dXlzQYbS41tyhhbVNrf77SMGAZzDcb3JJ00pzp6W7Qy\",\"title\":\"Pay with stripe\"}',
                'status' => 0
            ],
            [
                'config_type' => 'page_setup',
                'config_key' => 'about_us',
                'config_value' => '',
                'status' => 1
            ],
            [
                'config_type' => 'page_setup',
                'config_key' => 'privacy_policy',
                'config_value' => '',
                'status' => 1
            ],
            [
                'config_type' => 'page_setup',
                'config_key' => 'terms_and_conditions',
                'config_value' => '',
                'status' => 1
            ],
            [
                'config_type' => 'business_settings',
                'config_key' => 'tax',
                'config_value' => '10',
                'status' => 1
            ],
            [
                'config_type' => 'certificate_setup',
                'config_key' => 'certificate_positions',
                'config_value' => '[{\"id\":\"qr-code\",\"left\":87,\"top\":196},{\"id\":\"instructor\",\"left\":379,\"top\":213},{\"id\":\"date\",\"left\":696,\"top\":196},{\"id\":\"student\",\"left\":89,\"top\":479},{\"id\":\"content\",\"left\":348,\"top\":280}]',
                'status' => 1
            ],
            [
                'config_type' => 'certificate-setup',
                'config_key' => 'certificate_template_message',
                'config_value' => 'This is to certify that Mr. / Ms, {student} successfully completed the course with on certificate for {course} done',
                'status' => 1
            ],
            [
                'config_type' => 'social-login',
                'config_key' => 'google_login',
                'config_value' => '{\"client_id\":\"410567710787-dlki6g93nhod89ps8igf2o8o9fi82d7f.apps.googleusercontent.com\",\"client_secret\":\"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\",\"redirect\":\"http:\\/\\/127.0.0.1:8000\\/api\\/auth\\/social\\/login\\/google\\/callback\"}',
                'status' => 1
            ],
            [
                'config_type' => 'social-login',
                'config_key' => 'facebook_login',
                'config_value' => '{\"client_id\":\"FACEBOOK CLIENT ID\",\"client_secret\":\"FACEBOOK CLIENT SECRET\",\"redirect\":\"http:\\/\\/127.0.0.1:8000\\/api\\/auth\\/social\\/login\\/facebook\\/callback\"}',
                'status' => 1
            ]
        ];

        Configuration::insert($configs);
    }
}
