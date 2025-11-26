<?php

namespace App\Http\Controllers\Instructor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Brian2694\Toastr\Facades\Toastr;

class ProfileController extends Controller
{

    public function index()
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $user = auth()->user();
        return view('instructor.pages.profile.admin-profile-setup', compact('title', 'description', 'user'));
    }

    public function updateProfile(Request $request)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        // dd("inside_update_profile");
        // if (isDemoMode()) {
        //     $data = [
        //         'status' => 'danger',
        //         'error'  => __('this_function_is_disabled_in_demo_server'),
        //         'title'  => 'error',
        //     ];

        //     return response()->json($data);
        // }

        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'phone' => 'required|unique:users,phone,' . $request->user()->id,
            'password' => 'required_with:confirm_password',
            'confirm_password' => 'nullable|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $admin = $request->user();
        $admin->name = $request->first_name . ' ' . $request->last_name ?? '';
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->password = $request->password ? bcrypt($request->password) : $admin->password;
        $admin->image = $request->hasFile('image') ? $request->file('image')->storeAs('admin', now()->getTimestamp() . uniqid() . '.png', 'public') : null;
        $admin->save();

        return redirect()->back()->with('message', 'Profile Updated successfully');
    }


    public function updatePassword(Request $request)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'password' => 'required_with:confirm_password',
            'confirm_password' => 'nullable|same:password',
        ]);


        $admin = $request->user();
        $admin->password = $request->password ? bcrypt($request->password) : $admin->password;
        $admin->save();
        return redirect()->back()->with('message', 'Password Updated successfully');
    }



    // public function updateCourseCategorySettings($lang, $data, Category $category){
    //     if(!in_array($data, ['status', 'is_featured'])) abort(404);
    //     $category->{$data} = !$category->{$data};
    //     $category->save();
    //     return redirect()->back()->with('message','Category updated successfully');
    // }



}
