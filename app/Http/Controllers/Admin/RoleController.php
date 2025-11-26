<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $search_text = $request->search_text;
        $roles = Role::when(
            $search_text,
            function ($query, $search_text) {
                return $query->where('name', 'like', '%' . $search_text . '%');
            }
        )->paginate(25);
        return view('admin.pages.employee.employee_role_list', compact('title', 'description', 'roles'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'permissions' => 'required|array'
        ]);
        $role = Role::create(['guard_name' => 'employee', 'name' => $request->name]);
        $permissions = Permission::whereIn('name', $request->permissions)->where('guard_name', 'employee')->get();
        $role->syncPermissions($permissions);
        Toastr::success('Role created successfully');
        return back();
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'view' => view('admin.components.employee-role-form-modal')->render()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return response()->json([
            'view' => view('admin.components.employee-role-form-modal', ['data' => $role])->render()
        ]);
    }

    public function update(Request $request, Role $role)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        try {
            DB::beginTransaction();
            $request->validate([
                'name' => 'required',
                'permissions' => 'required|array'
            ]);
            $role->name = $request->name;
            $role->save();

            $permissions = Permission::whereIn('name', $request->permissions)->where('guard_name', $role->guard_name)->get();
            $role->syncPermissions($permissions);
            DB::commit();
            Toastr::success('Role updated successfully');
            return back();
        } catch (Exception $ex) {
            DB::rollBack();
            Toastr::error($ex->getMessage());
            return back();
        }
    }

    public function destroy(Role $role)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        $role->syncPermissions([]);
        $role->delete();
        Toastr::success('Role deleted successfully!');
        return back();
    }
}
