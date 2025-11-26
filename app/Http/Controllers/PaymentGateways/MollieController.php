<?php

namespace App\Http\Controllers\PaymentGateways;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\MyApp;
use Illuminate\Support\Str;
use App\Models\Enrollment;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Redirect;
use Mollie\Laravel\Facades\Mollie;


class MollieController extends Controller
{
    public function pay(Request $request, $enrollment_id)
    {
        $transaction_reference = Str::random(6) . '-' . rand(1, 1000);
        $enrollment = Enrollment::where('id', $enrollment_id)->first();
        $config = MyApp::getConfig('mollie', true);
        $mollie_key = $config->config_value['mollie_key'];
        config(['mollie.key' => $mollie_key]);

        $payment = Mollie::api()->payments->create([
            "amount" => [
                "currency" => MyApp::getCurrency(),
                "value" => sprintf('%0.2f', $enrollment->amount) // You must send the correct number of decimals, thus we enforce the use of strings
            ],
            "description" => "Order $transaction_reference",
            "redirectUrl" => (string)route('mollie.success', ['enrollment_id' => $enrollment_id, 'transaction_ref' => $transaction_reference]) . "?callback=" . $request->callback,
            "webhookUrl" => url('https://test.getbuildfirst.com/webhook'),
            // "webhookUrl" => route('mollie.webhook'), //keep this comment out when system will be hosted on any live host
            "metadata" => [
                "order_id" => $transaction_reference,
            ],
        ]);
        // redirect customer to Mollie checkout page
        return redirect($payment->getCheckoutUrl(), 303);
    }

    public function success(Request $request, $enrollment_id, $transaction_ref)
    {
        PaymentTransaction::createTransaction($enrollment_id, 'mollie', $transaction_ref);
        if ($request->callback != null) {
            return redirect($request->callback . '#/order-completed?status=success');
        }

        return response()->json([
            'status' => 'success',
            'data' => $transaction_ref
        ]);
    }

    public function webhook(Request $request)
    {
        $paymentId = $request->input('id');
        $payment = Mollie::api()->payments->get($paymentId);

        if ($payment->isPaid()) {
            return response()->json([
                'status' => 'success',
                'data' => $payment
            ]);
        }
        return response()->json([
            'status' => 'fail',
            'data' => $payment
        ]);
    }
}
