<?php

namespace App\Http\Controllers\Instructor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Meeting;
use Brian2694\Toastr\Facades\Toastr;

class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetings = Instructor::with('student')->where('user_id', auth('instructor')->id())
            ->get();
        // dd($meetings->toArray());
        return view('instructor.pages.meeting.list', compact('meetings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function showMeeting(Request $request)
    {
        $data = [];
        $meeting = Instructor::with('student')->where('user_id', auth('instructor')->id())
            ->get();

        $data['meeting'] = $meeting;
        $data['id'] = $request->id;
        $data['data_id'] = $request->data_id;
        return response()->json(['view' => view('instructor.components.instructor.form', compact('data'))->render()]);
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
    public function update(Request $request, string $id)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        // dd($request->all());
        $request->validate([
            'status' => 'required',
            'meeting_link' => 'required',
        ]);
        try {
            $meeting = Meeting::find($id);
            $meeting->status = $request->status;
            $meeting->meeting_link = $request->meeting_link;
            $meeting->save();
            Toastr::success('Meeting data updated successfully');
            return redirect()->back()->with('success', 'Meeting status updated successfully');
        } catch (\Exception $e) {
            // Handle the exception here
            Toastr::success('Something went wrong');
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateMeetingStatus(Request $request, $id)
    {
        try {
            $meeting = Meeting::find($id);
            $meeting->status = $request->status;
            $meeting->save();
            return redirect()->back()->with('success', 'Meeting status updated successfully');
        } catch (\Exception $e) {
            // Handle the exception here
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
