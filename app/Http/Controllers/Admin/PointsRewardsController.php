<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointEarningRule;
use App\Models\Reward;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class PointsRewardsController extends Controller
{
    // =======================================================
    //  METHODS FOR POINT EARNING RULES
    // =======================================================

    public function storeRule(Request $request)
    {
        $request->validate([
            'display_text' => 'required|string|max:255',
            'action_type' => 'required|string|max:255|unique:point_earning_rules,action_type',
            'points' => 'required|integer',
        ]);

        PointEarningRule::create($request->all());
        Toastr::success('Point rule created successfully!');
        return back();
    }

    public function editRule(PointEarningRule $rule)
    {
        return response()->json($rule);
    }

    public function updateRule(Request $request, PointEarningRule $rule)
    {
        $request->validate([
            'display_text' => 'required|string|max:255',
            'action_type' => 'required|string|max:255|unique:point_earning_rules,action_type,' . $rule->id,
            'points' => 'required|integer',
        ]);

        $rule->update($request->all());
        Toastr::success('Point rule updated successfully!');
        return back();
    }

    public function destroyRule(PointEarningRule $rule)
    {
        $rule->delete();
        Toastr::success('Point rule deleted successfully!');
        return back();
    }

    // =======================================================
    //  METHODS FOR REWARDS
    // =======================================================

    public function storeReward(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'points_cost' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'points_cost', 'type', 'is_active']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }

        Reward::create($data);
        Toastr::success('Reward created successfully!');
        return back();
    }

    public function editReward(Reward $reward)
    {
        return response()->json($reward);
    }

    public function updateReward(Request $request, Reward $reward)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'points_cost' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'points_cost', 'type', 'is_active']);
        if ($request->hasFile('image')) {
            if ($reward->image && Storage::disk('public')->exists($reward->image)) {
                Storage::disk('public')->delete($reward->image);
            }
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }
        
        $reward->update($data);
        Toastr::success('Reward updated successfully!');
        return back();
    }

    public function destroyReward(Reward $reward)
    {
        if ($reward->image && Storage::disk('public')->exists($reward->image)) {
            Storage::disk('public')->delete($reward->image);
        }
        $reward->delete();
        Toastr::success('Reward deleted successfully!');
        return back();
    }
}