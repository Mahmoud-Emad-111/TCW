<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display ecommerce product list of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function courseSubCategory(Request $request)
    {
        $title = "Ecommerce Product List";
        $description = "Some description for the page";
        $is_featured = $request->is_featured;
        $status = $request->status;
        $search_text = $request->search_text;

        $sub_categories = Category::when($is_featured, function ($query, $is_featured) {
            return $query->where('is_featured', $is_featured);
        })->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->when($search_text, function ($query, $search_text) {
            return $query->where('category_name', 'like', '%' . $search_text . '%');
        })->withCount(['courses'])->whereNotNull('parent_id')->paginate(20);

        $categories = Category::whereNull('parent_id')->get(['id', 'category_name']);
        return view('admin.pages.course.course_sub_category', compact('title', 'description', 'categories', 'sub_categories'));
    }

    /**
     * Display ecommerce product list of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function courseCategory(Request $request)
    {
        $title = "Ecommerce Product List";
        $description = "Some description for the page";
        $is_featured = $request->is_featured;
        $status = $request->status;
        $search_text = $request->search_text;

        $categories = Category::when($is_featured, function ($query, $is_featured) {
            return $query->where('is_featured', $is_featured);
        })->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->when($search_text, function ($query, $search_text) {
            return $query->where('category_name', 'like', '%' . $search_text . '%');
        })->withCount(['sub_categories', 'course_list'])->whereNull('parent_id')->paginate(20);

        return view('admin.pages.course.course_category', compact('title', 'description', 'categories'));
    }

    public function storeCourseCategory(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category_name' => 'required|unique:categories',
            'image' => 'required'
        ]);

        $category = new Category();
        $category->category_name = $request->category_name;
        $category->thumb = $request->file('image')->storeAs('category', now()->getTimestamp() . uniqid() . '.png', 'public');
        $category->parent_id = $request->parent_id;
        $category->position = (int)$request->has('parent_id') + 1;
        $category->save();
        return redirect()->back()->with('message', 'New category added successfully');
    }

    public function updateCourseCategory(Request $request,  Category $category)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'category_name' => 'required|unique:categories,category_name,' . $category->id,
        ]);

        $category->category_name = $request->category_name;
        $category->parent_id = $request->parent_id;
        $category->position = (int)$request->has('parent_id') + 1;

        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists($category->thumb)) {
                Storage::disk('public')->delete($category->thumb);
            }
            $category->thumb = $request->file('image')->storeAs('category', now()->getTimestamp() . uniqid() . '.png', 'public');
        }

        $category->save();
        return redirect()->back()->with('message', 'New category added successfully');
    }

    public function updateCourseCategorySettings($data, Category $category)
    {

        if (!in_array($data, ['status', 'is_featured'])) abort(404);
        $category->{$data} = !$category->{$data};
        $category->save();
        return redirect()->back()->with('message', 'Category updated successfully');
    }

    public function createCategory($position = 1)
    {
        if ($position == 1) {
            $view = view('admin.components.category-form-modal',)->render();
        } else {
            $categories = Category::whereNull('parent_id')->get(['id', 'category_name']);
            $view = view('admin.components.sub-category-form-modal', ['categories' => $categories])->render();
        }
        return response()->json([
            'view' => $view
        ]);
    }

    public function getCategory(Category $category)
    {
        if ($category->position == 1) {
            $view = view('admin.components.category-form-modal', ['cat' => $category])->render();
        } else {
            $categories = Category::whereNull('parent_id')->get(['id', 'category_name']);
            $view = view('admin.components.sub-category-form-modal', ['cat' => $category, 'categories' => $categories])->render();
        }
        return response()->json([
            'view' => $view
        ]);
    }

    public function getSubCategories(Request $request, $category_id)
    {
        $sub_categories = Category::where('parent_id', $category_id)->get(['id', 'category_name']);
    
        return response()->json([
            'sub_categories' => $sub_categories,
        ]);
    }

    public function destroy(Category $category)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        if ($category->sub_categories()->count()) {
            Toastr::error('Category has sub category. Please delete them first!');
            return back();
        } elseif ($category->courses()->count()) {
            Toastr::error('Sub category has course(s). Please delete them first!');
            return back();
        }
        if (Storage::disk('public')->exists($category->thumb)) {
            Storage::disk('public')->delete($category->thumb);
        }
        $category->delete();
        Toastr::success('Category deleted successfully');
        return redirect()->back();
    }
}
