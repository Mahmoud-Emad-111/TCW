<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\WithdrawMethod;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class WithdrawMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Instructor Withdraw Methods";
        $description = "Manage withdraw methods";
        $withdraw_methods = WithdrawMethod::all();
        return view('admin.pages.instructor.withdraw_methods', compact('title', 'description', 'withdraw_methods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'view' => view('admin.components.withdraw-method-form-modal')->render()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'method_title' => 'required',
            'required_fields' => 'required',
            'method_icon' => 'nullable|image'
        ]);

        $withdraw_method = new WithdrawMethod();
        $withdraw_method->method_title = $request->method_title;
        $withdraw_method->required_fields = $request->required_fields;
        $withdraw_method->method_icon = $request->file('method_icon')->storeAs('withdraw_methods', now()->getTimestamp() . uniqid() . "." . $request->file('method_icon')->getClientOriginalExtension(), 'public');
        $withdraw_method->save();

        if ($withdraw_method) {
            Toastr::success('Withdraw method created successfully');
            return back();
        }
        Toastr::error('Failed to create Withdraw method!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(WithdrawMethod $withdraw_method)
    {
        return response()->json([
            'view' => view('admin.components.withdraw-method-form-modal', ['data' => $withdraw_method])->render()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WithdrawMethod $withdraw_method)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'method_title' => 'required',
            'required_fields' => 'required',
            'method_icon' => 'required|image'
        ]);

        if ($request->hasFile('method_icon')) {
            if (Storage::disk('public')->exists($withdraw_method->method_icon)) {
                Storage::disk('public')->delete($withdraw_method->method_icon);
            }
            $withdraw_method->method_icon = $request->file('method_icon')->storeAs('withdraw_methods', now()->getTimestamp() . uniqid() . "." . $request->file('method_icon')->getClientOriginalExtension(), 'public');
        }
        $withdraw_method->method_title = $request->method_title;
        $withdraw_method->required_fields = $request->required_fields;
        $withdraw_method->save();

        if ($withdraw_method) {
            Toastr::success('Withdraw method updated successfully');
            return back();
        }
        Toastr::error('Failed to update Withdraw method!');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WithdrawMethod $withdraw_method)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        if (Storage::disk('public')->exists($withdraw_method->method_icon)) {
            Storage::disk('public')->delete($withdraw_method->method_icon);
        }
        $withdraw_method->delete();

        Toastr::success('Withdraw method deleted successfully');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function updateStatus(WithdrawMethod $withdraw_method)
    {
        if ($withdraw_method->status && $withdraw_method->is_default) {
            Toastr::error('You can not disable default method!');
            return back();
        }
        $withdraw_method->update(['status' => !$withdraw_method->status]);

        Toastr::success('Withdraw method status updated!');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function updateDefaultStatus(WithdrawMethod $withdraw_method)
    {
        if (!$withdraw_method->is_default) {
            WithdrawMethod::where('is_default', '1')->update(['is_default' => '0']);

            $withdraw_method->update([
                'status' => '1',
                'is_default' => '1'
            ]);
        }

        Toastr::success('Default withdraw method updated!');
        return back();
    }
}
