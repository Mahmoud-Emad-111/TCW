<?php

namespace App\Http\Controllers\Instructor;

use Exception;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Models\CourseResource;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class LessonController extends Controller
{
    public function create(Request $request)
    {
        $course_id = $request->course_id;
        $section_id = $request->section_id;
        return response()->json(['view' => view('instructor.components.lesson.form', compact('course_id', 'section_id'))->render()]);
    }

    public function store(Request $request, Course $course, Section $section)
    {
        $request->validate([
            'lecture_title' => 'required',
            'lecture_description' => 'required',
            'video_resource' => 'nullable|mimes:mp4,mov,avi|max:2048'
        ]);
        $lesson = new Lesson();
        $lesson->lecture_title = $request->lecture_title;
        $lesson->lecture_description = $request->lecture_description;
        $lesson->course_id = $course->id;
        $lesson->section_id = $section->id;
        try {
            DB::beginTransaction();
            $lesson->save();
            if ($request->hasFile('video_resource') && $request->file('video_resource')->isValid()) {
                $name = $request->file('video_resource')->getClientOriginalName();
                $ext = $request->file('video_resource')->getClientOriginalExtension();
                $resource = new CourseResource();
                $resource->course_id = $course->id;
                $resource->lesson_id = $lesson->id;
                $resource->resourse_type = 'lesson_video';
                $resource->video_source_type = $request->video_source_type;
                $resource->file_name = $name;
                $resource->path = $request->file('video_resource')->storeAs('course/resources', now()->getTimestamp() . uniqid() . '.' . $ext, 'public');
                $resource->mime_type = $request->file('video_resource')->getClientMimeType();
                $resource->save();
            }

            if ($request->hasFile('upload-2') && $request->file('upload-2')->isValid()) {
                $name2 = $request->file('upload-2')->getClientOriginalName();
                $ext2 = $request->file('upload-2')->getClientOriginalExtension();
                $resource2 = new CourseResource();
                $resource2->course_id = $course->id;
                $resource2->lesson_id = $lesson->id;
                $resource2->resourse_type = 'lesson_resource';
                $resource2->file_name = $name2;
                $resource2->path = $request->file('upload-2')->storeAs('course/resources', now()->getTimestamp() . uniqid() . '.' . $ext2, 'public');
                $resource2->mime_type = $request->file('upload-2')->getClientMimeType();
                $resource2->save();
            }
            
            if ($request->video_source_type == 'youtube' || $request->video_source_type == 'vimeo') {
                $resource3 = new CourseResource();
                $resource3->course_id = $course->id;
                $resource3->lesson_id = $lesson->id;
                $resource3->resourse_type = 'lesson_video';
                $resource3->video_source_type = $request->video_source_type;
                if ($request->video_source_type == 'youtube'){
                    $newUrl = $this->convertYoutubeUrl($request->video_link_path);
                    $resource3->video_link_path = $newUrl;
                } elseif ($request->video_source_type == 'vimeo') {
                    $newUrl = $this->convertVimeoUrl($request->video_link_path);
                    $resource3->video_link_path = $newUrl;
                }
                $resource3->save();
            }

            if ($request->video_source_type == 'video_mp4_url') {
                $resource4 = new CourseResource();
                $resource4->course_id = $course->id;
                $resource4->lesson_id = $lesson->id;
                $resource4->resourse_type = 'lesson_video';
                $resource4->video_source_type = $request->video_source_type;
                $resource4->video_link_path = $request->video_link_path;
                $resource4->save();
            }
            
            DB::commit();
            Toastr::success('Lecture added successfully');
            return back();
        } catch (Exception $ex) {
            return back()->withErrors($ex->getMessage());
        }
    }

    public function show(Lesson $lesson)
    {
        $course_id = $lesson->course_id;
        $section_id = $lesson->section_id;
        return response()->json(['view' => view('instructor.components.lesson.form', compact('lesson', 'course_id', 'section_id'))->render()]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'lecture_title' => 'required',
            'lecture_description' => 'required'
        ]);

        $lesson->lecture_title = $request->lecture_title;
        $lesson->lecture_description = $request->lecture_description;

        try {
            DB::beginTransaction();
            $lesson->save();
            if ($request->hasFile('video_resource') && $request->file('video_resource')->isValid()) {
                $name = $request->file('video_resource')->getClientOriginalName();
                $ext = $request->file('video_resource')->getClientOriginalExtension();
                if ($lesson->video_resource) {
                    $resource = $lesson->video_resource;
                } else {
                    $resource = new CourseResource();
                }
                $resource->course_id = $lesson->course_id;
                $resource->lesson_id = $lesson->id;
                $resource->resourse_type = 'lesson_video';
                $resource->video_source_type = $request->video_source_type;
                $resource->file_name = $name;
                $resource->path = $request->file('video_resource')->storeAs('course/resources', now()->getTimestamp() . uniqid() . '.' . $ext, 'public');
                $resource->video_link_path = null;
                $resource->mime_type = $request->file('video_resource')->getClientMimeType();
                $resource->save();
            }

            if ($request->hasFile('upload-2') && $request->file('upload-2')->isValid()) {
                $name2 = $request->file('upload-2')->getClientOriginalName();
                $ext2 = $request->file('upload-2')->getClientOriginalExtension();
                if ($lesson->video_resource) {
                    $resource2 = $lesson->lesson_resource;
                } else {
                    $resource2 = new CourseResource();
                }
                $resource2->course_id = $lesson->course_id;
                $resource2->lesson_id = $lesson->id;
                $resource2->resourse_type = 'lesson_resource';
                $resource2->file_name = $name2;
                $resource2->path = $request->file('upload-2')->storeAs('course/resources', now()->getTimestamp() . uniqid() . '.' . $ext2, 'public');
                $resource2->mime_type = $request->file('upload-2')->getClientMimeType();
                $resource2->save();
            }

                        
            if ($request->video_source_type == 'youtube' || $request->video_source_type == 'vimeo') {
                if ($lesson->video_resource) {
                    $resource3 = $lesson->video_resource;
                } else {
                    $resource3 = new CourseResource();
                }
                $resource3->course_id = $lesson->course_id;
                $resource3->lesson_id = $lesson->id;
                $resource3->resourse_type = 'lesson_video';
                $resource3->video_source_type = $request->video_source_type;
                $resource3->file_name = null;
                $resource3->path = null;
                $resource3->mime_type = null;
                if ($request->video_source_type == 'youtube'){
                    $newUrl = $this->convertYoutubeUrl($request->video_link_path);
                    $resource3->video_link_path = $newUrl;
                } elseif ($request->video_source_type == 'vimeo') {
                    $newUrl = $this->convertVimeoUrl($request->video_link_path);
                    $resource3->video_link_path = $newUrl;
                }
                $resource3->save();
            }
            
            if ($request->video_source_type == 'video_mp4_url') {
                if ($lesson->video_resource) {
                    $resource4 = $lesson->video_resource;
                } else {
                    $resource4 = new CourseResource();
                }
                $resource4->course_id = $lesson->course_id;
                $resource4->lesson_id = $lesson->id;
                $resource4->resourse_type = 'lesson_video';
                $resource4->file_name = null;
                $resource4->path = null;
                $resource4->mime_type = null;
                $resource4->video_source_type = $request->video_source_type;
                $resource4->video_link_path = $request->video_link_path;
                $resource4->save();
            }
            
            DB::commit();
            Toastr::success('Lecture added successfully');
            return back();
        } catch (Exception $ex) {
            return back()->withErrors($ex->getMessage());
        }

        Toastr::success('Lecture updated successfully');
        return back();
    }

    public function destroy(Lesson $lesson)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $lesson->delete();
        Toastr::success('Lecture deleted successfully');
        return back();
    }

    
    private function convertYoutubeUrl($url) {
        // Check if the URL contains "youtube.com"
        if (strpos($url, 'youtube.com') !== false) {
            // Extract video ID from the URL
            $query = parse_url($url, PHP_URL_QUERY);
            parse_str($query, $params);
            $videoId = $params['v'] ?? '';
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://www.youtube.com/embed/$videoId";
            }
        } 
        // Check if the URL contains "youtu.be"
        elseif (strpos($url, 'youtu.be') !== false) {
            // Extract video ID from the URL
            $path = parse_url($url, PHP_URL_PATH);
            $videoId = trim($path, '/');
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://www.youtube.com/embed/$videoId";
            }
        }
    
        // Return original URL if it doesn't match the expected formats
        return $url;
    }

    private function convertVimeoUrl($url) {
        // Check if the URL already contains the correct format
        if (strpos($url, 'player.vimeo.com/video/') !== false) {
            return $url;
        }
    
        // Check if the URL contains "vimeo.com"
        if (strpos($url, 'vimeo.com') !== false) {
            // Extract video ID from the URL
            $path = parse_url($url, PHP_URL_PATH);
            $videoId = trim($path, '/');
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://player.vimeo.com/video/$videoId";
            }
        }
    
        // Return original URL if it doesn't match the expected format
        return $url;
    }
    
}
