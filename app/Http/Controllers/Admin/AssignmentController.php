<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Course;
use App\Models\Section;
use App\Models\Assignment;
use Illuminate\Http\Request;
use App\Models\CourseResource;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function store(Request $request, Course $course, Section $section)
    {
        $request->validate([
            'assignment_title' => 'required',
            'assignment_description' => 'required'
        ]);
        $assignment = new Assignment();
        $assignment->assignment_title = $request->assignment_title;
        $assignment->assignment_description = $request->assignment_description;
        $assignment->course_id = $course->id;
        $assignment->section_id = $section->id;
        $assignment->save();

        Toastr::success('Assignment added successfully');
        return back();
    }

    public function show(Assignment $assignment)
    {
        return response()->json(['view' => view('admin.components.assignment.form', compact('assignment'))->render()]);
    }


    public function update(Request $request, Assignment $assignment)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'assignment_title' => 'required',
            'assignment_description' => 'required'
        ]);
        $assignment->assignment_title = $request->assignment_title;
        $assignment->assignment_description = $request->assignment_description;

        try {
            DB::beginTransaction();
            $assignment->save();
            if ($request->hasFile('assignment_resource') && $request->file('assignment_resource')->isValid()) {
                $name = $request->file('assignment_resource')->getClientOriginalName();
                $ext = $request->file('assignment_resource')->getClientOriginalExtension();
                if ($assignment->assignment_resource) {
                    $resource = $assignment->assignment_resource;
                    if (Storage::disk('public')->exists($resource->path)) {
                        Storage::disk('public')->delete($resource->path);
                    }
                } else {
                    $resource = new CourseResource();
                }
                $resource->course_id = $assignment->course_id;
                $resource->assignment_id = $assignment->id;
                $resource->resourse_type = 'assignment_resource';
                $resource->file_name = "{$name}.{$ext}";
                $resource->path = $request->file('assignment_resource')->storeAs('assignment/resources', now()->getTimestamp() . uniqid() . '.' . $ext, 'public');
                $resource->mime_type = $request->file('assignment_resource')->getClientMimeType();
                $resource->save();
            }

            if ($request->hasFile('assignment_solution') && $request->file('assignment_solution')->isValid()) {
                $name2 = $request->file('assignment_solution')->getClientOriginalName();
                $ext2 = $request->file('assignment_solution')->getClientOriginalExtension();
                if ($assignment->assignment_solution) {
                    $resource2 = $assignment->assignment_solution;
                    if (Storage::disk('public')->exists($resource2->path)) {
                        Storage::disk('public')->delete($resource2->path);
                    }
                } else {
                    $resource2 = new CourseResource();
                }
                $resource2->course_id = $assignment->course_id;
                $resource2->assignment_id = $assignment->id;
                $resource2->resourse_type = 'assignment_solution';
                $resource2->file_name = "{$name2}.{$ext2}";
                $resource2->path = $request->file('assignment_solution')->storeAs('assignment/resources', now()->getTimestamp() . uniqid() . '.' . $ext2, 'public');
                $resource2->mime_type = $request->file('assignment_solution')->getClientMimeType();
                $resource2->save();
            }

            DB::commit();
            Toastr::success('Assignment updated successfully');
            return back();
        } catch (Exception $ex) {
            return back()->withErrors($ex->getMessage());
        }
        Toastr::success('Assignment updated successfully');
        return back();
    }

    public function destroy(Assignment $assignment)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 

        $assignment->delete();

        Toastr::success('Assignment deleted successfully');
        return back();
    }
}
