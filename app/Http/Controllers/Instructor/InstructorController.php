<?php

namespace App\Http\Controllers\Instructor;

use Exception;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class InstructorController extends Controller
{

    public function editInstructor(Instructor $instructor)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        return view('instructor.pages.instructor.edit_instructor', compact('title', 'description', 'instructor'));
    }

    public function instructorDetails($tab = "overview")
    {
        if (!in_array($tab, ['courses', 'enrollments', 'reviews'])) {
            $tab = "overview";
        }
        $instructor = auth()->user()->instructor;
    

        if (!$instructor->contact_person->wallet) {
            $instructor->contact_person->wallet()->create();
        }
        return view("instructor.pages.instructor.instructor_details_{$tab}", compact('instructor', 'tab'));
    }

    public function updateInstructor(Request $request, Instructor $instructor)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $validators = Validator::make($request->all(), [
            'name' => 'required',
            'user_name' => 'required',
            'user_email' => 'required|email|unique:users,email,' . $instructor->contact_person->id,
            'user_phone' => 'required|unique:users,phone,' . $instructor->contact_person->id,
            'email' => 'required|email|unique:instructors,email,' . $instructor->id,
            'phone' => 'required|unique:instructors,phone,' . $instructor->id,
            'identity_type' => 'required',
            'identity_number' => 'required',
        ]);
        if ($validators->fails()) {
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                if (Storage::disk('public')->exists($instructor->logo)) {
                    Storage::disk('public')->delete($instructor->logo);
                }
                $instructor->logo = $request->file('image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
            $instructor->name = $request->name;
            $instructor->email = $request->email;
            $instructor->phone = $request->phone;
            $instructor->social_links = $request->social_links;
            $instructor->save();

            $user = $instructor->contact_person;
            $user->name = $request->user_name;
            $user->email = $request->user_email;
            $user->phone = $request->phone;
            $user->password = $request->password ? bcrypt($request->password) : $user->password;
            $user->address = $request->address;
            $user->identity_type = $request->identity_type;
            $user->identity_number = $request->identity_number;
            if ($request->hasFile('identity_image')) {
                if (Storage::disk('public')->exists($user->identity_proof)) {
                    Storage::disk('public')->delete($user->identity_proof);
                }
                $user->identity_proof = $request->file('identity_image')->storeAs('instructor/identity', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
            $user->save();
            $user->assignRole('instructor');
            DB::commit();
            return redirect()->back();
        } catch (Exception $ex) {
            DB::rollBack();
            $validators->getMessageBag()->add('server-error', $ex->getMessage());
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }
    }

    public function instructorDestroy(Instructor $instructor)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        if (Storage::disk('public')->exists($instructor->logo)) {
            Storage::disk('public')->delete($instructor->logo);
        }


        if (Storage::disk('public')->exists($instructor->contact_person->identity_proof)) {
            Storage::disk('public')->delete($instructor->contact_person->identity_proof);
        }
        $instructor->contact_person()->delete();
        $instructor->delete();
        Toastr::success('Instructor deleted successfully!');
        return back();
    }

    public function updateStatus(Instructor $instructor)
    {
        $instructor->contact_person->status = !$instructor->contact_person->status;
        $instructor->contact_person->save();
        return response()->json([
            "message" => trans('data-status-update-success', ['data' => trans('instructor')])
        ]);
    }
}
