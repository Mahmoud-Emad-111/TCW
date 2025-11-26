<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::latest()->paginate(10);
        return view('admin.components.settings._faq-content', compact('faqs'));
    }

    public function store(Request $request)
    {
        $request->validate(['question' => 'required', 'answer' => 'required']);
        Faq::create($request->all());
        Toastr::success('FAQ created successfully!');
        return back();
    }

    public function edit(Faq $faq)
    {
        return response()->json($faq);
    }

    public function update(Request $request, Faq $faq)
    {
        $request->validate(['question' => 'required', 'answer' => 'required']);
        $faq->update($request->all());
        Toastr::success('FAQ updated successfully!');
        return back();
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        Toastr::success('FAQ deleted successfully!');
        return back();
    }
}