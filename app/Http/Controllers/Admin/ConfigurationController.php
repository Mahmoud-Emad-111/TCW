<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Helpers\MyApp;
use Illuminate\Http\Request;
use App\Models\Configuration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class ConfigurationController extends Controller
{

    public function index($tab = null)
    {
        if ($tab && in_array($tab, ['3rdparty', 'app-configuration', 'notifications', 'payments', 'sms', 'certificate-setup', 'social-login'])) {
            return view('admin.pages.configuration.notification_management', compact('tab'));
        }
        return view('admin.pages.configuration.configuration_list');
    }

    public function update(Request $request, $tab, $type)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        $configuration = Configuration::where('config_type', $type)->where('config_key', $tab)->firstOrNew();
        $configuration->config_key = $tab;
        $configuration->config_type = $type;
        $configuration->config_value = $request->value ? (is_array($request->value) ? json_encode($request->value) : $request->value) : null;
        $configuration->status = $request->status ?? false;
        $configuration->save();
        Toastr::success('Configuration updated!');

        return back();
    }

    public function editCertificate()
    {
        $config = MyApp::getConfig('certificate_positions', true);

        $positions = [];
        if ($config?->config_value && is_array($config->config_value)) {
            foreach ($config->config_value as $item) {
                $id = $item['id'];
                unset($item['id']); // Remove the 'id' column from the values
                $positions[$id] = $item;
            }
        }
        $certificate_template_message = MyApp::getConfig('certificate_template_message');
        $certificate_template_image = MyApp::getConfig('certificate_template_image');
        return view('admin.pages.configuration.edit-certificate', ['positions' => $positions, 'certificate_template_message' => $certificate_template_message, "certificate_template_image" => $certificate_template_image]);
    }

    public function updateCertificate(Request $request)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 

        $request->validate([
            "datafiles.certificate-setup.certificate_template_image" => "nullable|image|dimensions:ratio=3/2"
        ]);

        try {
            DB::beginTransaction();
            foreach ($request->config as $key => $value) {
                foreach ($value as $k => $v) {
                    Configuration::updateOrInsert(
                        ["config_type" => $key, "config_key" => $k],
                        ["config_value" => $v]
                    );
                }
            }
            DB::commit();
            if (is_array($request->datafiles)) {
                foreach ($request->datafiles as $key => $value) {
                    foreach ($value as $k => $v) {
                        if ($request->hasFile("datafiles.{$key}.{$k}")) {
                            $data = Configuration::where(["config_type" => $key, "config_key" => $k])->first();
                            if ($data && Storage::disk('public')->exists($data->config_value)) {
                                Storage::disk('public')->delete($data->config_value);
                            } else {
                                $data = new Configuration();
                                $data->config_type = $key;
                                $data->config_key = $k;
                            }
                            $data->config_value = $request->file("datafiles.{$key}.{$k}")->storeAs($key, now()->getTimestamp() . uniqid() . '.png', 'public');
                            $data->save();
                        }
                    }
                }
            }
            Toastr::success('Certificate data updated successfully!');
            return back();
        } catch (Exception $ex) {
            Toastr::error($ex->getMessage());
            return back();
        }
    }
}
