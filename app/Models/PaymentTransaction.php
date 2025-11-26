<?php

namespace App\Models;

use App\Helpers\MyApp;
use App\Services\FirebaseNotificationService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        "enrollment_id",
        "amount",
        "payment_method",
        "payment_status",
        "transaction_id",
        "ref"
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public static function createTransaction($enrollment_id, $payment_method, $trx, $amount = false)
    {
        if (!$amount) {
            $amount = Enrollment::find($enrollment_id)?->amount ?? 0;
        }
        try {
            DB::beginTransaction();
            PaymentTransaction::create([
                "enrollment_id" => $enrollment_id,
                "amount" => $amount,
                "payment_method" => $payment_method,
                "payment_status" => 'paid',
                "transaction_id" => $trx,
            ]);
            Enrollment::where('id', $enrollment_id)->update([
                "payment_method" => $payment_method,
                "payment_status" => 'paid',
                "status" => "enrolled"
            ]);
            $enrollment = Enrollment::with('student')->find($enrollment_id);
            EnrollmentTransaction::where('enrollment_id', $enrollment_id)->update(['status' => 'success']);
            Cart::where('student_id', $enrollment->user_id)->delete();
            foreach (EnrollmentTransaction::where('enrollment_id', $enrollment_id)->with('instructor.contact_person.wallet')->get() as $et) {
                if ($wallet = $et->instructor?->contact_person?->wallet) {
                    $wallet->balance = $wallet->balance + ($et->instructor_commission - $et->instructor_expense);
                    $wallet->save();
                } elseif ($et->instructor) {
                    $wallet = new Wallet();
                    $wallet->user_id = $et->instructor->user_id;
                    $wallet->balance = ($et->instructor_commission - $et->instructor_expense);
                    $wallet->save();
                }
            }
            if (($msg = MyApp::getConfig('notification')) && $msg->status && $enrollment->student?->device_token) {
                (new FirebaseNotificationService())->sendToDevice(
                    $enrollment->student->device_token,
                    trans('notification-title'),
                    $msg->config_value,
                    ["enrollment_id" => $enrollment->id]
                );
            }
            DB::commit();
        } catch (Exception $ex) {
            DB::rollback();
            info($ex->getMessage());
        }
    }
}
