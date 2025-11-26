<?php

namespace App\Http\Controllers\PaymentGateways;

use App\Http\Controllers\Controller;
use App\Helpers\MyApp;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Redirect;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;

class PaypalController extends Controller
{
    public function pay(Request $request, $enrollment_id)
    {
        $transaction_reference = Str::random(6) . '-' . rand(1, 1000);
        $enrollment = Enrollment::where('id', $enrollment_id)->first();
        $config = MyApp::getConfig('paypal', true);
        $client_id = $config->config_value['paypal_client_id'];
        $client_secret = $config->config_value['paypal_client_secret'];
        if ($config->config_value['payment_type'] == 'sandbox') {
            $environment = new SandboxEnvironment($client_id, $client_secret);
        } else {
            $environment = new ProductionEnvironment($client_id, $client_secret);
        }
        $client_environment = new PayPalHttpClient($environment);


        $paypal_request = new OrdersCreateRequest();
        $paypal_request->prefer('return=representation');
        $paypal_request->body = [
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "reference_id" => $transaction_reference,
                "amount" => [
                    "value" =>
                    $enrollment->amount * 100,
                    "currency_code" => MyApp::getCurrency(),
                ]
            ]],
            "application_context" => [
                "return_url" => (string)route('paypal.success', ['enrollment_id' => $enrollment_id, 'transaction_ref' => $transaction_reference]) . "?callback=" . $request->callback,
                "cancel_url" => route('paypal.fail')
            ]
        ];

        try {
            $response = $client_environment->execute($paypal_request);
            return Redirect::to($response->result->links[1]->href);
        } catch (\Exception $ex) {
            return response()->json(['error' => $ex]);
        }
    }

    public function success(Request $request, $enrollment_id, $transaction_ref)
    {
        PaymentTransaction::createTransaction($enrollment_id, 'paypal', $transaction_ref);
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
