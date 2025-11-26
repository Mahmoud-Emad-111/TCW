<?php

namespace App\Http\Controllers;

use App\Helpers\MyApp;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\PaymentTransaction;

class StripePaymentController extends Controller
{
    public function payment_process_3d(Request $request, $enrollment_id)
    {
        $tran = Str::random(6) . '-' . rand(1, 1000);
        $enrollment = Enrollment::where('id', $enrollment_id)->first();
        $config = MyApp::getConfig('stripe', true);
        Stripe::setApiKey($config->config_value['secret_key']);
        header('Content-Type: application/json');

        $checkout_session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => MyApp::getCurrency(),
                    'unit_amount' => $enrollment->amount * 100,
                    'product_data' => [
                        'name' => MyApp::getBuseinessName(),
                        'images' => [MyApp::getBuseinessLogo()],
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => (string)route('stripe.success', ['enrollment_id' => $enrollment_id, 'transaction_ref' => $tran]) . "?callback=" . $request->callback,
            'cancel_url' => url()->previous(),
        ]);

        return response()->json(['id' => $checkout_session->id]);
    }

    public function success(Request $request, $enrollment_id, $transaction_ref)
    {
        PaymentTransaction::createTransaction($enrollment_id, 'stripe', $transaction_ref);
        if ($request->callback != null) {
            return redirect($request->callback . '#/order-completed?status=success');
        }

        return response()->json([
            'status' => 'success',
            'data' => $transaction_ref
        ]);
    }

    public function fail(Request $request)
    {
        if ($request->callback != null) {
            return redirect($request->callback . '#/order-completed?status=success');
        }
        return \redirect()->route('payment-fail');
    }
}
