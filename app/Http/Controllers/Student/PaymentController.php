<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\EnrollmentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        
        $balance = $student->wallet->balance ?? 1502.00; // Example balance

        $transactions = EnrollmentTransaction::where('user_id', $student->id)
            ->with('course')
            ->latest()
            ->paginate(5);

        $subscriptions = Enrollment::where('user_id', $student->id)
            ->with('details.course.instructor.user')
            ->latest()
            ->get();
        
        return view('student.pages.payments.index', compact('balance', 'transactions', 'subscriptions'));
    }
}