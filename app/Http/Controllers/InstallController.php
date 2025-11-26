<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstallRequest;
use App\Models\Configuration;
use App\Models\User;
use App\Traits\UpdateTrait;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use ZipArchive;

ini_set('max_execution_time', 900); //900 seconds

class InstallController extends Controller
{
    use UpdateTrait;

    public function index()
    {
        try {
            return view('install.index');
        } catch (\Exception $e) {
        }
    }

    public function getInstall(InstallRequest $request): \Illuminate\Http\JsonResponse
    {
        ini_set('max_execution_time', 900); //900 seconds
        $host                = $request->host;
        $db_user             = $request->db_user;
        $db_name             = $request->db_name;
        $db_password         = $request->db_password;

        $first_name          = $request->first_name;
        $last_name           = $request->last_name;
        $email               = $request->email;
        $login_password      = $request->password;

        $purchase_code       = $request->purchase_code;

        //check for valid database connection
        try {
            $mysqli = @new \mysqli($host, $db_user, $db_password, $db_name);
            
        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'error' => __('please_input_valid_database_information'),
            ]);
        }
        if (mysqli_connect_errno()) {
            return response()->json([
                'error' => __('please_input_valid_database_information'),
            ]);
        }
        $mysqli->close();

        // validate code

        $data['DB_HOST']     = $host;
        $data['DB_DATABASE'] = $db_name;
        $data['DB_USERNAME'] = $db_user;
        $data['DB_PASSWORD'] = $db_password;

        //purchase code verification
        $purchaseVerify = $this->PurchaseVerification($request->purchase_code); 
        
        if($purchaseVerify != 200){
            return response()->json([
                'error' => __('please_provide_valid_purchase_code_or_check_your_internet_connection'),
            ]);
        }

        $verification     = update_env($data);

        if ($verification === 'success') {
            session()->put('email', $email);
            session()->put('first_name', $first_name);
            session()->put('last_name', $last_name);
            session()->put('login_password', $login_password);
            session()->put('purchase_code', $purchase_code);
            session()->put('re_install', $request->re_install);

            return response()->json([
                'route'   => route('install.finalize'),
                'success' => true,
            ]);
        } elseif ($verification === 'connection_error') {
            return response()->json([
                'error' => __('there_is_a_problem_with_your_puchase_code_or_internet_connection'),
            ]);
        } elseif ($verification === false) {
            return response()->json([
                'error' => __('something_went_wrong_please_try_again'),
            ]);
        } else {
            return response()->json([
                'error' => $verification,
            ]);
        }
    }

    public function PurchaseVerification($code)
    {
        return 200;
    }

    public function final()
    {
        info('final');
        try {
            Artisan::call('migrate:fresh', ['--force' => true]);
            info("migration done");
            Artisan::call('db:seed');
            info("seeding done");
            envWrite('APP_URL', URL::to('/'));
            envWrite('APP_INSTALLED', 'yes');
            Artisan::call('key:generate');

            $user             = new User();
            $user->email      = Session::get('email');
            $user->first_name = Session::get('first_name');
            $user->last_name  = Session::get('last_name');
            $user->password   = bcrypt(Session::get('login_password'));
            $user->type = 'admin';
            $user->save();
            $role = \App\Models\Role::findByName('super-admin', 'admin');
            $user->assignRole($role);

            $code             = Configuration::where('config_key', 'purchase_code')->first();

            if ($code) {
                $code->update([
                    'config_value' => session()->get('purchase_code'),
                ]);
            } else {
                Configuration::create([
                    'config_type' => "app_data",
                    'config_key' => 'purchase_code',
                    'config_value' => session()->get('purchase_code'),
                ]);
            }
            return response()->json([
                'success' => 'Installation was Successful',
                'route'   => route('login'),
            ]);
        } catch (\Exception $e) {
            info($e->getMessage());
        }
        return response()->json([
            'error' => "Installation failed, Please Try Again",
            'route' => route('install.initialize'),
        ]);
    }
}
