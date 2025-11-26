<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Instructor;
use Illuminate\Http\Request;
use App\Models\WithdrawRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $title = "Instructor";
        $description = "Manage your instructor very easily!";
        $search_text = $request->search_text;
        $instructors = Instructor::with(['contact_person'])->withCount(['courses', 'enrollment_details'])->when($search_text, function ($query, $search) {
                return  $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })->paginate(25);

        return view('admin.pages.instructor.instructor_list', compact('title', 'description', 'instructors',));
    }

    public function addNewInstructor()
    {
        return view('admin.pages.instructor.add_new_instructor',);
    }

    public function editInstructor(Instructor $instructor)
    {
        return view('admin.pages.instructor.edit_instructor', compact('instructor'));
    }

    public function instructorDetails(Instructor $instructor, $tab = "overview")
    {
        if (!in_array($tab, ['courses', 'enrollments', 'commission_info', 'reviews'])) {
            $tab = "overview";
        }
        return view("admin.pages.instructor.instructor_details_{$tab}", compact( 'instructor', 'tab'));
    }


    public function withdrawRequests(Request $request)
    {
    
        $status = $request->status;
        $search_text = $request->search_text;


        $withdraw_requests = WithdrawRequest::with('requested_user.instructor')->latest()->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->when($search_text, function ($query, $search) {
            return  $query->where('trx_id', $search);
        })->paginate(25);

        return view('admin.pages.instructor.withdraw_request_list', compact('withdraw_requests',));
    }

    public function withdrawRequestDetails($id)
    {
        $withdraw_request = WithdrawRequest::findOrFail($id);

        return response()->json([
            'view' => view('admin.components.withdraw-request-form-modal', ['data' => $withdraw_request])->render()
        ]);
    }

    public function withdrawRequestApprove(Request $request, $id)
    {
        $withdraw_request = WithdrawRequest::findOrFail($id);
        $withdraw_request->comments = $request->comments ?? $withdraw_request->comments;

        if ($withdraw_request->status == 'pending') {
            $withdraw_request->status = 'approved';
            $withdraw_request->save();
        } elseif ($withdraw_request->status == 'approved') {
            if (!$wallet = Wallet::where('user_id', $withdraw_request->requested_by)->first()) {
                return back()->withErrors('Wallet not found!');
            }
            $withdraw_request->status = 'completed';
            // $withdraw_request->comments = $request->comments;
            $wallet->total_withdrawn = $wallet->total_withdrawn + $withdraw_request->amount;
            $wallet->pending_withdraw = $wallet->pending_withdraw - $withdraw_request->amount;

            try {
                DB::beginTransaction();
                $withdraw_request->save();
                $wallet->save();
                DB::commit();
                Toastr::success('Withdraw request completed successfully!');
                return back();
            } catch (Exception $ex) {
                DB::rollback();
                return back()->withErrors($ex->getMessage());
            }
        }

        Toastr::success('Withdraw request approved!');
        return back();
    }

    public function withdrawRequestReject(Request $request, $id)
    {
        $withdraw_request = WithdrawRequest::findOrFail($id);

        $wallet = Wallet::findOrFail($withdraw_request->requested_by);

        $withdraw_request->status = 'rejected';
        // $withdraw_request->comments = $request->comments;
        $wallet->balance = $wallet->balance + $withdraw_request->amount;
        $wallet->pending_withdraw = $wallet->pending_withdraw - $withdraw_request->amount;

        try {
            DB::beginTransaction();
            $withdraw_request->save();
            $wallet->save();
            DB::commit();
            Toastr::success('Withdraw request rejected successfully!');
            return back();
        } catch (Exception $ex) {
            DB::rollback();
            return back()->withErrors($ex->getMessage());
        }
    }

    public function instructorStore(Request $request)
    {
        $validators = Validator::make($request->all(), [
            'name' => 'required',
            'user_name' => 'required',
            'user_email' => 'required|email|unique:users,email',
            'user_phone' => 'required|unique:users,phone',
            'email' => 'required|email|unique:instructors',
            'phone' => 'required|unique:instructors',
            'password' => 'required',
            'image' => 'required|image',
            'identity_type' => 'required',
            'identity_number' => 'required',
            'identity_image' => 'required|image'
        ]);
        if ($validators->fails()) {
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }

        try {
            DB::beginTransaction();
            $user = new User();
            $user->name = $request->user_name;
            $user->email = $request->user_email;
            $user->phone = $request->phone;
            $user->password = bcrypt($request->password);
            $user->address = $request->address;
            $user->type = 'instructor';
            $user->status = 1;
            $user->identity_type = $request->identity_type;
            $user->identity_number = $request->identity_number;
            $user->identity_proof = $request->file('identity_image')->storeAs('instructor/identity', now()->getTimestamp() . uniqid() . '.png', 'public');
            $user->save();

            $role = \App\Models\Role::findByName('instructor', 'instructor');
            $user->assignRole($role);

            $instructor = new Instructor();
            $instructor->name = $request->name;
            $instructor->email = $request->email;
            $instructor->phone = $request->phone;
            $instructor->logo = $request->file('image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public');
            $instructor->user_id = $user->id;
            $instructor->social_links = $request->social_links;
            $instructor->save();
            DB::commit();
            return redirect()->back();
        } catch (Exception $ex) {
            DB::rollBack();
            $validators->getMessageBag()->add('server-error', $ex->getMessage());
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }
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
            $role = \App\Models\Role::findByName('instructor', 'instructor');
            $user->assignRole($role);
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
