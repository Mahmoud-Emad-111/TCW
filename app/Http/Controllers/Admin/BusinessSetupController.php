<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Configuration;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use App\Models\ChatBotQuestion; 
use App\Models\News;
use App\Models\ShopProduct;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\NotificationSetting; // <-- أضف هذا السطر
use App\Models\PointEarningRule;
use App\Models\Reward;
use App\Models\PointTransaction;


class BusinessSetupController extends Controller
{
public function index(Request $request)
{
    $activeTab = $request->query('tab', 'tcw_data');
    $data = Configuration::get()->pluck('config_value', 'config_key');
    $viewData = compact('data', 'activeTab');

    if ($activeTab === 'blogs') {
        $query = News::query();
        // Apply status filter if present in the URL
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $blogs = $query->latest()->paginate(8); // Paginate with 8 items
        $viewData['blogs'] = $blogs;
    }
      if ($activeTab === 'shop') {
        $query = ShopProduct::query();
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'published' ? 1 : 0);
        }
        $products = $query->latest()->paginate(8);
        $viewData['products'] = $products;
    }
     if ($activeTab === 'faq') {
        $faqs = Faq::latest()->paginate(10);
        $viewData['faqs'] = $faqs;
    }
    if ($activeTab === 'privacy_plans') {
        $plans = PricingPlan::orderBy('ordering', 'asc')->get();
        $viewData['plans'] = $plans;
    }
    if ($activeTab === 'notification') {
            // جلب جميع إعدادات الإشعارات من قاعدة البيانات
            // وتجميعها حسب الفئة (category)
            $notificationSettings = NotificationSetting::all()->groupBy('category');
            
            // إضافة المتغير إلى مصفوفة البيانات التي سيتم تمريرها للـ view
            $viewData['notificationSettings'] = $notificationSettings;
        }
        if ($activeTab === 'points_rewards') {
        $viewData['pointRules'] = PointEarningRule::all();
        $viewData['rewards'] = Reward::all();
        $viewData['transactions'] = PointTransaction::with('user')->latest()->paginate(10);
    }
    
     if ($activeTab === 'chat_bot') {
        $chatBotQuestions = ChatBotQuestion::latest()->paginate(15);
        $viewData['chatBotQuestions'] = $chatBotQuestions;
    }
        
    return view('admin.pages.business_setup.business_setup', $viewData);
}
    
      public function storeChatBotQuestion(Request $request)
    {
        $request->validate(['question' => 'required|string|max:255']);
        ChatBotQuestion::create($request->only('question'));
        return back()->with('success', 'Question added successfully.');
    }

    public function destroyChatBotQuestion(ChatBotQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Question deleted successfully.');
    }


    public function update(Request $request)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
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
                            if (!$data) {
                                $data = new Configuration();
                            }
                            if ($data && $data->condig_value&& Storage::disk('public')->exists($data->config_value)) {
                                Storage::disk('public')->delete($data->config_value);
                            } else {
                                $data->config_type = $key;
                                $data->config_key = $k;
                            }
                            $data->config_value = $request->file("datafiles.{$key}.{$k}")->storeAs($key, now()->getTimestamp() . uniqid() . '.png', 'public');
                            $data->save();
                        }
                    }
                }
            }
            Toastr::success('Business settings data updated successfully!');
            return back();
        } catch (Exception $ex) {
            Toastr::error($ex->getMessage());
            return back();
        }
    }

    public function updateToggleSettings($settings_type, $key, $value)
    {
        Configuration::updateOrInsert(
            ['config_type' => $settings_type, 'config_key' => $key],
            ['config_value' => $value]
        );
        return response()->json([
            'message' => 'Business settings data updated successfully!'
        ]);
    }
    
    public function updateFile(Request $request)
{
    if ($request->hasFile('datafiles.business_settings.fav_icon')) {
        $key = 'business_settings';
        $k = 'fav_icon';
        
        $config = Configuration::firstOrNew(["config_type" => $key, "config_key" => $k]);

        if ($config->config_value && Storage::disk('public')->exists($config->config_value)) {
            Storage::disk('public')->delete($config->config_value);
        }

        $path = $request->file("datafiles.{$key}.{$k}")->store($key, 'public');
        $config->config_value = $path;
        $config->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Icon updated successfully!',
            'new_url' => asset('public/storage/' . $path)
        ]);
    }

    return response()->json(['success' => false, 'message' => 'No file was uploaded.'], 400);
}
    
    
}
