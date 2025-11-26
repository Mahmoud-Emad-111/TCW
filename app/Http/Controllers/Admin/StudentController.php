<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $search_text = $request->search_text;

        $students = User::where('type', 'student')->when($search_text, function ($query, $search) {
            return  $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        })->paginate(25);

        return view('admin.pages.student.student_list', compact('title', 'description', 'students'));
    }

    public function details(User $student)
    {
        if ($student->type != 'student') {
            abort(404);
        }
        $totalEnrollment = $student->enrollments()->count();
        $totalAmount = $student->enrollments()->sum('amount');
        $totalCompletedEnrollment = $student->enrollments()->whereIn('status', ['enrolled', 'cancelled', 'completed'])->count();
        $totalCancelledEnrollment = $student->enrollments()->where('status', 'cancelled')->count();

        $title = "Ecommerce Products";
        $description = "Some description for the page";
        return view('admin.pages.student.student_details', compact('title', 'description', 'student', 'totalEnrollment', 'totalAmount', 'totalCompletedEnrollment', 'totalCancelledEnrollment'));
    }

    public function getStudent(User $student, Request $request)
    {
        $student = $student::where('type', 'student')->whereId($request->id)->first();
        if ($student) {
            return response()->json(['status' => 'success', 'student' => $student]);
        }
        return response()->json(['status' => 'error']);
    }

    public function updateStudent(Request $request, User $student)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        try {
            $student = $student::where('type', 'student')->whereId($request->id)->first();
            $student->first_name = $request->first_name ?? '';
            $student->last_name = $request->last_name ?? '';
            $student->email = $request->email;
            $student->phone = $request->phone;
            if ($request->password) {
                $student->password = bcrypt($request->password);
            }
            if ($request->file('student_image')) {
                if ($student->image && Storage::disk('public')->exists($student->image)) {
                    Storage::disk('public')->delete($student->image);
                }
                $student->image = $request->file('student_image')->storeAs('student', now()->getTimestamp() . uniqid() . '.png', 'public');
            }
            $student->save();
            Toastr::success('Student updated successfully!');

            return redirect()->back()->with('success', 'Student updated successfully!');
        } catch (\Exception $e) {
            Toastr::error('Error updating student: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating student: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
            'image' => 'required|image'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $student = new User();
        $student->name = $request->first_name . ' ' . $request->last_name ?? '';
        $student->first_name = $request->first_name ?? '';
        $student->last_name = $request->last_name ?? '';
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->password = bcrypt($request->password);
        $student->type = 'student';
        $student->image = $request->file('image')->storeAs('student', now()->getTimestamp() . uniqid() . '.png', 'public');
        $student->save();

        return response()->json(['status' => 'success']);
    }

    public function destroy(User $student)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        if ($student->image && Storage::disk('public')->exists($student->image)) {
            Storage::disk('public')->delete($student->image);
        }
        if ($student->identity_proof &&  Storage::disk('public')->exists($student->identity_proof)) {
            Storage::disk('public')->delete($student->identity_proof);
        }
        $student->delete();
        Toastr::success('Student deleted successfully!');
        return back();
    }
}
