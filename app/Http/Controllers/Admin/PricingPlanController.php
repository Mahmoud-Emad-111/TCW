<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class PricingPlanController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::orderBy('ordering', 'asc')->get();
        return view('admin.components.settings._plans-content', compact('plans'));
    }

    public function store(Request $request)
    {
        // Add validation
        PricingPlan::create($request->all());
        Toastr::success('Plan created successfully!');
        return back();
    }

    public function edit(PricingPlan $plan)
    {
        return response()->json($plan);
    }

    public function update(Request $request, PricingPlan $plan)
    {
        // Add validation
        $plan->update($request->all());
        Toastr::success('Plan updated successfully!');
        return back();
    }

    public function destroy(PricingPlan $plan)
    {
        $plan->delete();
        Toastr::success('Plan deleted successfully!');
        return back();
    }
}