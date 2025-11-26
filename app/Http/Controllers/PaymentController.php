<?php

namespace App\Http\Controllers;

use App\Helpers\MyApp;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{

    public function index(Request $request, $payment_gateway, $enrollment_id)
    {
        $enrollment = Enrollment::findOrFail($enrollment_id);
        if (!$payment_config = MyApp::getConfig($payment_gateway, true)) abort(404);
        return view("payment_pages.{$payment_gateway}", compact('payment_config', 'enrollment'));
    }
}
