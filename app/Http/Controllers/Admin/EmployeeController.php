<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->status;
        $search_text = $request->search_text;
        $employees = User::where('type', 'employee')->when(
            $search_text,
            function ($query, $search_text) {
                return $query->where('first_name', 'like', '%' . $search_text . '%')
                    ->orWhere('last_name', 'like', '%' . $search_text . '%')
                    ->orWhere('email', 'like', '%' . $search_text . '%')
                    ->orWhere('name', 'like', '%' . $search_text . '%')
                    ->orWhere('phone', 'like', '%' . $search_text . '%');
            }
        )->when(
            $status,
            function ($query, $status) {
                return $query->where('status', $status);
            }
        )->paginate(10);

        return view('admin.pages.employee.employee_list', compact('employees',));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'view' => view('admin.components.employee-form-model')->render()
        ]);
    }

    public function employeeRoles()
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $roles = Role::paginate(25);
        return view('admin.pages.employee.employee_role_list', compact('title', 'description', 'roles'));
    }

    public function store(Request $request)
    {
        // dd($request->role);
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        DB::beginTransaction();
        $user = new User();
        $user->name = $request->first_name;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->password = bcrypt($request->password);
        $user->type = 'employee';
        $user->image = $request->file('image')->storeAs('employee', now()->getTimestamp() . uniqid() . '.png', 'public');
        $user->save();


        // $employee = new Employee();
        // $employee->first_name = $request->first_name;
        // $employee->last_name = $request->last_name;
        // $employee->email = $request->email;
        // $employee->phone = $request->phone;
        // $employee->image = $request->file('image')->storeAs('employee',now()->getTimestamp().uniqid().'.png', 'public');
        // $employee->user_id = $user->id;
        // $employee->save();
        $role = \App\Models\Role::findByName($request->role, 'employee');
        $user->assignRole($role);
        // $user->assignRole($role);
        DB::commit();
        return back();
    }


    public function storeRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'models' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $role = Role::create(['name' => $request->name]);
        foreach ($request->models as $model) {
            foreach (Permission::where('name', 'like', '%' . $model)->get() as $permission) {
                $permission->assignRole($role);
            }
        }

        Toastr::success('Role created successfully');
        return back();
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $employee)
    {
        return response()->json([
            'view' => view('admin.components.employee-form-model', ['data' => $employee])->render()
        ]);
    }

    public function update(Request $request, User $employee)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        try {
            DB::beginTransaction();
            if ($request->hasFile('image')) {
                if (Storage::disk('public')->exists($employee->image)) {
                    Storage::disk('public')->delete($employee->image);
                }
                $employee->image = $request->file('image')->storeAs('employee', now()->getTimestamp() . uniqid() . '.png', 'public');
            }

            $employee->first_name = $request->first_name ?? '';
            $employee->last_name = $request->last_name ?? '';
            $employee->email = $request->email;
            $employee->phone = $request->phone;
            // $employee->password = bcrypt($request->password);
            // $user->password = $request->password ? bcrypt($request->password) : $user->password;

            $employee->save();
            DB::commit();
            return back();
        } catch (Exception $ex) {
            DB::rollBack();
            // $validator->getMessageBag()->add('server-error',$ex->getMessage());
            return response()->json(['errors' => $ex]);
        }
    }

    public function destroy(User $employee)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        // if (Storage::disk('public')->exists($employee->image)) {
        //     Storage::disk('public')->delete($employee->image);
        // }
        // if (Storage::disk('public')->exists($employee->identity_proof)) {
        //     Storage::disk('public')->delete($employee->identity_proof);
        // }
        $employee->delete();
        Toastr::success('Employee deleted successfully!');
        return back();
    }
}
