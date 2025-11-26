<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentTransaction;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
{
    // تحديد التاب النشط، الافتراضي هو 'students'
    $tab = $request->query('tab', 'students');

    // 1. Data for Summary Cards (تبقى كما هي)
    $stats = [
        'completed_payments' => EnrollmentTransaction::whereIn('status', ['success', 'paid'])->sum('amount'),
        'pending_payments' => EnrollmentTransaction::where('status', 'pending')->sum('amount'),
        'students' => User::whereDoesntHave('instructor')->count(),
        'mentors' => \App\Models\Instructor::count(),
    ];

    // 2. بناء الاستعلام الأساسي للمعاملات
    $query = EnrollmentTransaction::with(['student', 'course', 'enrollment', 'instructor.user']);

    // 3. فلترة البيانات بناءً على التاب النشط
    if ($tab === 'mentors') {
        // جلب المعاملات الخاصة بالمدربين فقط
        $query->whereNotNull('instructor_id');
    } else {
        // جلب المعاملات الخاصة بالطلاب (هذا هو الافتراضي)
        $query->whereNotNull('user_id');
    }

    $transactions = $query->latest()->paginate(10)->withQueryString();

    // 4. Data for the "New Transaction" form (تبقى كما هي)
    $users = User::whereDoesntHave('instructor')->get();
    $courses = Course::all();

    // تمرير المتغير $tab إلى الـ View
    return view('admin.pages.payments.index', compact('stats', 'transactions', 'users', 'courses', 'tab'));
}

    public function store(Request $request)
    {
        // ملاحظة: هذه دالة مبسطة لإنشاء معاملة يدوية.
        // قد تحتاج لتعديلها لتناسب منطق العمل المعقد لديك (مثل إنشاء enrollment أولاً).
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_status' => 'required|in:paid,pending,canceled', // Using simplified statuses from Figma
        ]);

        // This is a simplified creation logic
        EnrollmentTransaction::create([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'amount' => $request->amount,
            'status' => $request->payment_status,
            // You may need to fetch/create these IDs based on your logic
            'enrollment_id' => 0, // Placeholder
            'instructor_id' => Course::find($request->course_id)->instructor_id, // Example
        ]);

        return back()->with('success', 'Transaction created successfully.');
    }
    public function update(Request $request, EnrollmentTransaction $payment)
{
    // Add validation similar to store()
    $payment->update([
        'user_id' => $request->user_id,
        'course_id' => $request->course_id,
        'amount' => $request->amount,
        'status' => $request->payment_status,
    ]);

    if($payment->enrollment) {
        $payment->enrollment->update(['payment_method' => $request->payment_method]);
    }
    
    return back()->with('success', 'Transaction updated successfully.');
}

public function destroy(EnrollmentTransaction $payment)
{
    $payment->delete();
    return back()->with('success', 'Transaction deleted successfully.');
}
}