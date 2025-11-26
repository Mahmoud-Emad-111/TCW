<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment; // افترض أن حالة المعاملة في جدول enrollment
use App\Models\EnrollmentTransaction;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class TransactionController extends Controller
{
    /**
     * جلب بيانات معاملة محددة للتعديل عليها.
     */
    public function edit($id)
    {
        // استخدام with لجلب البيانات المرتبطة بكفاءة
        $transaction = EnrollmentTransaction::with(['student', 'course', 'enrollment'])->find($id);

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found.'], 404);
        }

        // بناء مصفوفة JSON منظمة لإرسالها للـ frontend
        $data = [
            'id' => $transaction->id,
            'user_name' => optional($transaction->student)->name ?? 'N/A',
            'course_title' => optional($transaction->course)->title ?? 'N/A',
            'amount' => $transaction->amount,
            'status' => optional($transaction->enrollment)->status ?? 'pending',
        ];

        return response()->json($data);
    }

    /**
     * تحديث بيانات المعاملة.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,canceled',
        ]);

        $transaction = EnrollmentTransaction::find($id);
        if (!$transaction) {
            Toastr::error('Transaction not found!');
            return redirect()->back();
        }

        // تحديث المبلغ في جدول المعاملات
        $transaction->update(['amount' => $request->amount]);

        // تحديث الحالة في جدول التسجيل المرتبط
        if ($transaction->enrollment) {
            $transaction->enrollment->update(['status' => $request->status]);
        }

        Toastr::success('Transaction updated successfully!');
        return redirect()->back();
    }
    public function destroy($id)
{
    try {
        $transaction = EnrollmentTransaction::findOrFail($id);

        // يمكنك إضافة منطق إضافي هنا، مثل حذف التسجيل المرتبط أيضًا
        // if ($transaction->enrollment) {
        //     $transaction->enrollment->delete();
        // }
        
        $transaction->delete();

        Toastr::success('Transaction deleted successfully!');
        return redirect()->back();

    } catch (\Exception $e) {
        \Log::error('Transaction deletion failed: ' . $e->getMessage());
        Toastr::error('An error occurred while deleting the transaction.');
        return redirect()->back();
    }
}

}