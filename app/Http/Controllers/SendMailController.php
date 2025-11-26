<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsMail;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Mail;

class SendMailController extends Controller
{
    public function sendContactUsMail(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'topic' => 'required',
            'message' => 'required'
        ]);
        try {
            // send mail
            $mailData = [
                'name' => $request->name,
                'title' => $request->topic,
                'body' => $request->message,
            ];

            Mail::to($request->email)->send(new ContactUsMail($mailData));

            if (Mail::failures()) {
                throw new \Exception('Failed to send email. Please try again.');
            }
            Toastr::success('Email sent successfully.');
            return redirect()->back()->with('success', 'Email sent successfully.');
        } catch (\Exception $e) {
            Toastr::error($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
