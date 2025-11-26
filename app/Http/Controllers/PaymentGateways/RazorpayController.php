<?php

namespace App\Http\Controllers\PaymentGateways;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\MyApp;
use Illuminate\Support\Str;
use App\Models\Enrollment;
use App\Models\PaymentTransaction;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{
    public function pay(Request $request, $enrollment_id)
    {
        $transaction_reference = Str::random(6) . '-' . rand(1, 1000);
        $enrollment = Enrollment::where('id', $enrollment_id)->first();
        $config = MyApp::getConfig('razorpay', true);

        $razorpay_key = $config->config_value['razorpay_key'];
        $razorpay_secret = $config->config_value['razorpay_secret'];
        $redirectUrl = (string) route('razorpay.callback', ['enrollment_id' => $enrollment_id, 'transaction_ref' => $transaction_reference]) . "?callback=" . $request->callback;

        $api = new Api($razorpay_key, $razorpay_secret);

        $orderData = [
            'receipt'         => $transaction_reference,
            'amount'          => $enrollment->amount * 100, // 39900 rupees in paise
            'currency'        =>  MyApp::getCurrency()
        ];
        $razorpayOrder = $api->order->create($orderData);
        return view('admin.components.configuration.payment.razorpay', compact('enrollment', 'razorpayOrder', 'razorpay_key', 'redirectUrl'));
    }

    public function callback(Request $request, $enrollment_id, $transaction_ref)
    {
        $config = MyApp::getConfig('razorpay', true);

        $razorpay_key = $config->config_value['razorpay_key'];
        $razorpay_secret = $config->config_value['razorpay_secret'];
        $input = $request->all();

        $api = new Api($razorpay_key, $razorpay_secret);
        //Fetch payment information by razorpay_payment_id
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
        if ($payment->notes['user_id']) {
            $user = User::find((int) $payment->notes['user_id']);
            Auth::login($user);
        }
        if (count($input)  && !empty($input['razorpay_payment_id'])) {
            $payment_detalis = null;
            if ($payment['status'] != 'captured') {
                try {
                    //   Signature verification
                    $attributes = array(
                        'razorpay_order_id' => $input['razorpay_order_id'],
                        'razorpay_payment_id' => $input['razorpay_payment_id'],
                        'razorpay_signature' => $input['razorpay_signature']
                    );
                    $api->utility->verifyPaymentSignature($attributes);
                    //End of  Verify Payment Signature
                    $payment = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount' => $payment['amount']));


                    PaymentTransaction::createTransaction($enrollment_id, 'razorpay', $transaction_ref);
                    if ($request->callback != null) {
                        return redirect($request->callback . '#/order-completed?status=success');
                    }
                    return response()->json([
                        'status' => 'success',
                        'data' => $payment
                    ]);

                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'success',
                        'data' => $e->getMessage()
                    ]);;
                }
            }         

        }
    }
}