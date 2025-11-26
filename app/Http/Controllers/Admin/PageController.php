<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Configuration;
use App\Http\Controllers\Controller;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{

    public function index($page)
    {
        $data = Configuration::where('config_type', 'page_setup')->where('config_key', $page)->firstOrFail();

        return view("admin.pages.page_setup.index", ['page' => $page, 'data' => $data]);
    }

    public function store(Request $request, $page)
    {
        $page_config = Configuration::where('config_type', 'page_setup')->where('config_key', $page)->firstOrFail();
        $page_config->config_value = $request->config_value;
        $page_config->save();

        Toastr::success('Page data saved!');
        return back();
    }

    public function landing_page_settings_index (){
        return view('admin.pages.page_setup.landing_page_index');
    }

    public function landing_page_settings(Request $request,)
    {
        $data['top_section'] = json_decode(Configuration::where('config_key', 'top_Section')->first()?->config_value);
        $data['support_section'] = json_decode(Configuration::where('config_key', 'support_section')->first()?->config_value);
        $data['course_quality_section'] = json_decode(Configuration::where('config_key', 'course_quality_section')->first()?->config_value);
        $data['course_section'] = json_decode(Configuration::where('config_key', 'course_section')->first()?->config_value);
        $data['best_instructor_section'] = json_decode(Configuration::where('config_key', 'best_instructor_section')->first()?->config_value);
        $data['instructor_section'] = json_decode(Configuration::where('config_key', 'instructor_section')->first()?->config_value);
        $data['register_instructor_section'] = json_decode(Configuration::where('config_key', 'register_instructor_section')->first()?->config_value);
        $data['happy_student'] = json_decode(Configuration::where('config_key', 'happy_student')->first()?->config_value);
        $data['happy_student_section'] = json_decode(Configuration::where('config_key', 'happy_student_section')->first()?->config_value);
        return view('admin.pages.page_setup.landing_page', $data);
    }

    public function landing_page_settings_top_section_idx(){
        $data['top_section'] = json_decode(Configuration::where('config_key', 'top_Section')->first()?->config_value);
        return view('admin.pages.page_setup.top_section', $data);
    }
    public function landing_page_settings_get_help_idx(){
        $data['support_section'] = json_decode(Configuration::where('config_key', 'support_section')->first()?->config_value);

        return view('admin.pages.page_setup.get_help', $data);
    }
    public function landing_page_settings_register_idx(){
        $data['register_instructor_section'] = json_decode(Configuration::where('config_key', 'register_instructor_section')->first()?->config_value);
        return view('admin.pages.page_setup.register', $data);
    }
    public function landing_page_settings_happy_student_idx(){
        return view('admin.pages.page_setup.happy_student');
    }

    public function landing_page_settings_happy_student_json() {
        $data['happy_student'] = json_decode(Configuration::where('config_key', 'happy_student')->first()?->config_value);
        return response()->json($data, 200);
    }
    
    
    public function landing_page_settings_course_quality_idx(){
        return view('admin.pages.page_setup.course_quality');
    }

    public function landing_page_course_quality_json(){
        $data['course_quality_section'] = json_decode(Configuration::where('config_key', 'course_quality_section')->first()?->config_value);
        return response()->json($data, 200);
    }
    
    public function landing_page_settings_best_instructor_idx(){
        return view('admin.pages.page_setup.instructor');
    }
    public function landing_page_settings_best_instructor_json(){
        $data['instructor_section'] = json_decode(Configuration::where('config_key', 'instructor_section')->first()?->config_value);
        return response()->json($data, 200);
    }

    public function landing_page_top_section_store(Request $request){
        $topsections = [
            "top_section_title" => $request->top_section_title,
            "top_section_sub_title" => $request->top_section_sub_title,
            "top_section_google_play" => $request->top_section_google_play,
            "top_section_apple_store" => $request->top_section_apple_store,
            "top_section_visit_website" => $request->top_section_visit_website,
            "top_section_learn_with_us" => $request->top_section_learn_with_us,
            "top_section_cover_image" => " ",
        ];
        $config = Configuration::where('config_key', 'top_Section')->first() ?? new Configuration();

        if ($request->hasFile('top_section_cover_image')) {
            if ($config->top_section_cover_image && Storage::disk('public')->exists('storage/' . $config->top_section_cover_image)) {
                Storage::disk('public')->delete($config->top_section_cover_image);
            }
            $topsections['top_section_cover_image'] = $request->file('top_section_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
        }

        // dd($topsections);
        $config->config_type = 'landing_page';
        $config->config_key = 'top_Section';
        $config->config_value = json_encode($topsections);
        $config->status = 1;
        $config->save();
        
        Toastr::success('Data saved successfully!');
        return back();
    }
    public function landing_page_support_section_store(Request $request){
        $supportsections = [
            "support_section_title" => $request->support_section_title,
            "support_section_sub_title" => $request->support_section_sub_title,
            "support_section_cover_image" => ''

        ];
        $config = Configuration::where('config_key', 'support_section')->first() ?? new Configuration();
        // image 
        if ($request->hasFile('support_section_cover_image')) {
            if ($config->support_section_cover_image && Storage::disk('public')->exists('storage/' . $config->support_section_cover_image)) {
                Storage::disk('public')->delete($config->support_section_cover_image);
            }
            $supportsections['support_section_cover_image'] = $request->file('support_section_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
        }
        $config->config_type = 'landing_page';
        $config->config_key = 'support_section';
        $config->config_value = json_encode($supportsections);
        $config->status = 1;
        $config->save();

        Toastr::success('Data saved successfully!');
        return back();
    }
    public function landing_page_course_quality_section_store(Request $request) {
        try {
            $request->validate([
                'course_quality_section_title' => 'required|string|max:255',
                'course_title' => 'required|string|max:255',
                'course_sub_title' => 'required|string|max:255',
                'course_cover_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
    
            $config = Configuration::where('config_key', 'course_quality_section')->first() ?? new Configuration();
    
            $existingData = $config->config_value ? json_decode($config->config_value, true) : [];
    
            $newDataItem = [
                "course_quality_section_title" => $request->course_quality_section_title,
                "course_title" => $request->course_title,
                "course_sub_title" => $request->course_sub_title,
                "course_cover_image" => ''
            ];
    
            if ($request->hasFile('course_cover_image')) {
                if ($config->course_cover_image && Storage::disk('public')->exists('storage/' . $config->course_cover_image)) {
                    Storage::disk('public')->delete($config->course_cover_image);
                }
                $newDataItem['course_cover_image'] = $request->file('course_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
    
            $existingData[] = $newDataItem;
    
            $config->config_type = 'landing_page';
            $config->config_key = 'course_quality_section';
            $config->config_value = json_encode($existingData);
            $config->status = 1;
            $config->save();
    
            Toastr::success('Data saved successfully!');
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Toastr::error('An error occurred. Please try again later.');
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function landing_page_config_value_delete(Request $request, ){
        try {
            $config = Configuration::where('config_key', $request->config_key)->first();
        
            if (!$config) {
                throw new \Exception('Configuration not found');
            }
        
            $existingData = $config->config_value ? json_decode($config->config_value, true) : [];
        
            // Ensure that the index to delete is within the array bounds
            if (isset($existingData[$request->id])) {
                // Remove the item at the specified index
                unset($existingData[$request->id]);
                // Reindex the array
                $existingData = array_values($existingData);
                
                // Update the config with the modified data
                $config->config_value = json_encode($existingData);
                $config->save();        
                return response()->json(['success' => true]);
            } else {
                throw new \Exception('Item not found');
            }
        } catch (\Exception $e) {
            Toastr::error('Error deleting data: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function landing_page_instructor_store(Request $request)
    {
        try {
            $rules = [
                'instructor_section_title' => 'required|string|max:255',
                'instructor_section_sub_title' => 'required|string|max:255',
                'instructor_section_cover_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ];
    
            $messages = [
                'instructor_section_cover_image.image' => 'The file must be an image.',
            ];
    
            $validatedData = $request->validate($rules, $messages);
    
            $config = Configuration::where('config_key', 'instructor_section')->first() ?? new Configuration();
    
            $prevDataArray = [];
            if ($config->config_value) {
                $prevDataArray = json_decode($config->config_value, true);
            }
    
            $instructor_section = [
                "instructor_section_title" => $validatedData['instructor_section_title'],
                "instructor_section_sub_title" => $validatedData['instructor_section_sub_title'],
                "instructor_section_cover_image" => '',
            ];
    
            if ($request->hasFile('instructor_section_cover_image')) {
                if ($config->instructor_section_cover_image && Storage::disk('public')->exists('storage/' . $config->instructor_section_cover_image)) {
                    Storage::disk('public')->delete($config->instructor_section_cover_image);
                }
    
                $imagePath = $request->file('instructor_section_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
                $instructor_section['instructor_section_cover_image'] = $imagePath;
            }
    
            $prevDataArray[] = $instructor_section;
    
            $config->config_type = 'landing_page';
            $config->config_key = 'instructor_section';
            $config->config_value = json_encode($prevDataArray);
            $config->status = 1;
            $config->save();
    
            return response()->json(['status' => 'success']);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->validator->errors()]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    

    public function landing_page_register_store(Request $request){
        $rules = [
            'register_instructor_section_title' => 'required|string|max:255',
            'register_instructor_section_sub_title' => 'required|string|max:255',
            'register_instructor_section_button' => 'required|string|max:255',
            'register_instructor_section_cover_image' => 'required|image|mimes:png,jpeg,jpg,gif|max:2048', // adjust the mime types and size as needed
        ];
    
        $messages = [
            'register_instructor_section_cover_image.required' => 'The cover image is required.',
            'register_instructor_section_cover_image.image' => 'The file must be an image.',
            'register_instructor_section_cover_image.mimes' => 'The image must be a file of type: png, jpeg, jpg, gif.',
            'register_instructor_section_cover_image.max' => 'The image must not be greater than 2048 kilobytes.',
        ];
    
        $request->validate($rules, $messages);
    
        $topsections = [
            "register_instructor_section_title" => $request->register_instructor_section_title,
            "register_instructor_section_sub_title" => $request->register_instructor_section_sub_title,
            "register_instructor_section_button" => $request->register_instructor_section_button,
            "register_instructor_section_cover_image" => ''
        ];
    
        $config = Configuration::where('config_key', 'register_instructor_section')->first() ?? new Configuration();
    
        if ($request->hasFile('register_instructor_section_cover_image')) {
            if ($config->register_instructor_section_cover_image && Storage::disk('public')->exists('storage/' . $config->register_instructor_section_cover_image)) {
                Storage::disk('public')->delete($config->register_instructor_section_cover_image);
            }
            $topsections['register_instructor_section_cover_image'] = $request->file('register_instructor_section_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
        }
    
        $config->config_type = 'landing_page';
        $config->config_key = 'register_instructor_section';
        $config->config_value = json_encode($topsections);
        $config->status = 1;
        $config->save();
    
        Toastr::success('Data saved successfully!');
        return back();
    }
    

    public function landing_page_happy_student_store(Request $request) {
        try {
            // Request validation
            $request->validate([
                'happy_student_name' => 'required|string',
                'happy_student_description' => 'required|string',
                'happy_student_cover_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
    
            $happy_student = [
                "happy_student_name" => $request->happy_student_name,
                "happy_student_description" => $request->happy_student_description,
                "happy_student_cover_image" => ''
            ];
    
            $config = Configuration::where('config_key', 'happy_student')->first();
    
            if ($request->hasFile('happy_student_cover_image')) {
                if ($config && $config->happy_student_cover_image && Storage::disk('public')->exists($config->happy_student_cover_image)) {
                    Storage::disk('public')->delete($config->happy_student_cover_image);
                }
    
                $happy_student_cover_image = $request->file('happy_student_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
                $happy_student['happy_student_cover_image'] = $happy_student_cover_image;
            }
    
            if ($config) {
                $existing_courses = json_decode($config->config_value, true);
                $existing_courses[] = $happy_student;
                $config->config_value = json_encode($existing_courses);
                $config->save();
    
                return response()->json(['success' => true]);
            }
    
            $config = new Configuration();
            $config->config_type = 'landing_page';
            $config->config_key = 'happy_student';
            $config->config_value = json_encode([$happy_student]);
            $config->status = 1;
            $config->save();
    
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error saving data: ' . $e->getMessage()], 500);
        }
    }

    public function landing_page_store(Request $request)
    {
        // dd($request->all());
        // =========================top section=======================================
        if ($request->top_section) {
           
        }

        // ==================== Support Section==========================
        if ($request->support_section) {
           
        }
        // ==================== course quality Section==========================
        if ($request->course_quality_section) {
            
        }

        // ==================== courses Section==========================
        if ($request->course_section) {
            $config = Configuration::where('config_key', 'course_section')->first();
            if ($request->hasFile('course_cover_image')) {
                if ($config->course_cover_image && Storage::disk('public')->exists($config->course_cover_image)) {
                    Storage::disk('public')->delete($config->course_cover_image);
                }
                $course_cover_image = $request->file('course_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
            $course_section[] = [
                "course_title" => $request->course_title,
                "course_sub_title" => $request->course_sub_title,
                "course_cover_image" => $course_cover_image
            ];


            if ($config?->config_value) {
                $existing_courses = json_decode($config->config_value, true);
                $merged_aourses = array_merge($existing_courses, $course_section);
                $config->config_value = json_encode($merged_aourses);
                $config->save();
                Toastr::success('Data saved successfully!');
                return back();
            }

            $config = new Configuration();
            $config->config_type = 'landing_page';
            $config->config_key = 'course_section';
            $config->config_value = json_encode($course_section);
            $config->status = 1;
            $config->save();
        }
        // ==================== best_instructor_section ==========================
        if ($request->best_instructor_section) {
            $config = Configuration::where('config_key', 'best_instructor_section')->first();
            if ($request->hasFile('best_instructor_section_cover_image')) {
                if ($config?->best_instructor_section_cover_image && Storage::disk('public')->exists($config->best_instructor_section_cover_image)) {
                    Storage::disk('public')->delete($config->best_instructor_section_cover_image);
                }
                $best_instructor_section_cover_image = $request->file('best_instructor_section_cover_image')->storeAs('landingpage', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
            $best_instructor_section[] = [
                "best_instructor_name" => $request->best_instructor_name,
                "best_instructor_designation" => $request->best_instructor_designation,
                "best_instructor_section_cover_image" => $best_instructor_section_cover_image
            ];

            if ($config?->config_value) {
                $existing_courses = json_decode($config->config_value, true);
                $merged_aourses = array_merge($existing_courses, $best_instructor_section);
                $config->config_value = json_encode($merged_aourses);
                $config->save();
                Toastr::success('Data saved successfully!');
                return back();
            }

            $config = new Configuration();
            $config->config_type = 'landing_page';
            $config->config_key = 'best_instructor_section';
            $config->config_value = json_encode($best_instructor_section);
            $config->status = 1;
            $config->save();
        }
        // ==================== instructor Section==========================
        if ($request->instructor_section) {
           
        }

        // ==================== Register Instructor Section==========================
        if ($request->register_instructor_section) {
           
        }

        // ==================== happy student ==========================
        if ($request->happy_student) {
           
        }

        // ==================== course quality Section==========================
        if ($request->happy_student_section) {
            $happy_student_section = [
                "happy_student_section_title" => $request->happy_student_section_title,

            ];
            $config = Configuration::where('config_key', 'happy_student_section')->first() ?? new Configuration();
            $config->config_type = 'landing_page';
            $config->config_key = 'happy_student_section';
            $config->config_value = json_encode($happy_student_section);
            $config->status = 1;
            $config->save();
        }

        Toastr::success('Data saved successfully!');
        return back();
    }
}
