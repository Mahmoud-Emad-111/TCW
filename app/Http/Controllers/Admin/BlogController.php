<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News; // Using News as Blog model
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Brian2694\Toastr\Facades\Toastr;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $blogs = $query->latest()->paginate(8);
        return view('admin.components.settings._blogs-content', compact('blogs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:published,paused',
            'overview' => 'required|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $request->file('cover_image')->store('news', 'public');

        News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'status' => $request->status,
            'excerpt' => $request->overview, // Using overview for excerpt
            'content' => $request->overview, // And for main content
            'image' => $imagePath,
            'category' => 'General', // Default category
        ]);

        Toastr::success('Blog created successfully!');
        return back();
    }

    public function edit(News $blog)
    {
        return response()->json($blog);
    }

    public function update(Request $request, News $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:published,paused',
            'overview' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('cover_image')->store('news', 'public');
        }

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $blog->id, // Ensure slug remains unique
            'status' => $request->status,
            'excerpt' => $request->overview,
            'content' => $request->overview,
            'image' => $imagePath,
        ]);

        Toastr::success('Blog updated successfully!');
        return back();
    }

    public function destroy(News $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
        Toastr::success('Blog deleted successfully!');
        return back();
    }
}