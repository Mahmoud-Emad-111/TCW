<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PromotionalBanner;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class PromotionalBannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = "Promotional Banner";
        $description = "Promotional Banner description";
        $promotionalBanners = PromotionalBanner::query();

        $sort_type = null;
        if ($request->type != null) {
            $sort_type = $request->type;
            $promotionalBanners = $promotionalBanners->where('status', $sort_type);
        }
        $promotionalBanners = $promotionalBanners->paginate(2);
        return view('admin.pages.promotional_banner.index', compact('title', 'description', 'promotionalBanners', 'sort_type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'view' => view('admin.components.banner-form-modal')->render()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'banner_title' => 'required',
            'banner_type' => 'required|in:category_wise,course_wise,redirect_link',
            'image' => 'required|image',
            'category_id' => 'required_if:banner_type,category_wise',
            'course_id' => 'required_if:banner_type,course_wise',
            'redirect_link' => 'required_if:banner_type,redirect_link',
        ]);

        $banner = new PromotionalBanner();
        $banner->title = $request->banner_title;
        $banner->banner_type = $request->banner_type;
        $banner->category_id = $request->banner_type == 'category_wise' ? $request->category_id : null;
        $banner->course_id = $request->banner_type == 'course_wise' ? $request->course_id : null;
        $banner->redirect_link = $request->redirect_link;
        $banner->cover_image = $request->file('image')->storeAs('banner', now()->getTimestamp() . uniqid() . '.png', 'public');
        $banner->save();

        if ($banner) {
            Toastr::success('Banner created successfully');
            return back();
        }
        Toastr::error('Failed to create banner!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(PromotionalBanner $promotionalBanner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PromotionalBanner $promotionalBanner)
    {
        return response()->json([
            'view' => view('admin.components.banner-form-modal', ['data' => $promotionalBanner])->render()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PromotionalBanner $promotionalBanner)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'banner_title' => 'required',
            'banner_type' => 'required|in:category_wise,course_wise,redirect_link',
            'image' => 'required|image',
            'category_id' => 'required_if:banner_type,category_wise',
            'course_id' => 'required_if:banner_type,course_wise',
            'redirect_link' => 'required_if:banner_type,redirect_link',
        ]);

        $promotionalBanner->title = $request->banner_title;
        $promotionalBanner->banner_type = $request->banner_type;
        $promotionalBanner->category_id = $request->banner_type == 'category_wise' ? $request->category_id : null;
        $promotionalBanner->course_id = $request->banner_type == 'course_wise' ? $request->course_id : null;
        $promotionalBanner->redirect_link = $request->redirect_link;
        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists($promotionalBanner->cover_image)) {
                Storage::disk('public')->delete($promotionalBanner->cover_image);
            }
            $promotionalBanner->cover_image = $request->file('image')->storeAs('banner', now()->getTimestamp() . uniqid() . '.png', 'public');
        }

        $promotionalBanner->save();

        if ($promotionalBanner) {
            Toastr::success(trans('data-update-success', ['data' => trans('banner')]));
            return back();
        }
        Toastr::error('Failed to update banner!');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PromotionalBanner $promotionalBanner)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        if (Storage::disk('public')->exists($promotionalBanner->cover_image)) {
            Storage::disk('public')->delete($promotionalBanner->cover_image);
        }
        $promotionalBanner->delete();

        Toastr::success('Banner deleted successfully');
        return back();
    }

    public function updateStatus(PromotionalBanner $promotionalBanner)
    {
        $promotionalBanner->status = !$promotionalBanner->status;
        $promotionalBanner->save();
        Toastr::success(trans('data-status-update-success', ['data' => trans('banner')]));
        return back();
    }
}
