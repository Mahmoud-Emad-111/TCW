<?php

namespace App\Http\Controllers\PaymentGateways;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use App\Helpers\MyApp;
use Illuminate\Support\Str;
use App\Models\Enrollment;
use App\Models\PaymentTransaction;

class FlutterwaveController extends Controller
{

    public function pay(Request $request, $enrollment_id)
    {
        $transaction_reference = Str::random(6) . '-' . rand(1, 1000);
        $enrollment = Enrollment::where('id', $enrollment_id)->first();
        $config = MyApp::getConfig('flutterwave', true);
        config(['flutterwave.publicKey' => $config->config_value['flutterwave_public_key']]);
        config(['flutterwave.secretKey' => $config->config_value['flutterwave_secret_key']]);
        config(['flutterwave.secretHash' => $config->config_value['flutterwave_encryption_key']]);
        //This generates a payment reference
        $reference = Flutterwave::generateReference();

        $user = $enrollment->student;
        // Enter the details of the payment
        $data = [
            'payment_options' => 'card,banktransfer',
            'amount' => $enrollment->amount,
            'email' => $user->email,
            'tx_ref' => $reference,
            'currency' => $config->config_value['flutterwave_currency'],
            'redirect_url' =>
            (string)route('flutterwave.callback', ['enrollment_id' => $enrollment_id, 'transaction_ref' => $transaction_reference]) . "?callback=" . $request->callback,
            'customer' => [
                'email' => $user->email,
                "phone_number" => $user->phone,
                "name" => $user->name
            ],
        ];

        $payment = Flutterwave::initializePayment($data);


        if ($payment['status'] !== 'success') {
            // notify something went wrong
            return;
        }

        return redirect($payment['data']['link']);
    }

    public function callback(Request $request, $enrollment_id, $transaction_ref)
    {
        $status = request()->status;

        //if payment is successful
        if ($status ==  'successful') {

            $transactionID = Flutterwave::getTransactionIDFromCallback();
            $data = Flutterwave::verifyTransaction($transactionID);

            PaymentTransaction::createTransaction($enrollment_id, 'flutterwave', $transaction_ref);
            if ($request->callback != null) {
                return redirect($request->callback . '#/order-completed?status=success');
            }
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        } elseif ($status ==  'cancelled') {
            return response()->json([
                'status' => 'fail',
                'message' => 'cancelled'
            ]);
        } else {
            return response()->json([
                'status' => 'fail',
                'message' => 'transaction has failed'
            ]);
        }
    }
}
