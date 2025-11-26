<?php

namespace App\Http\Controllers\Instructor;

use Exception;
use App\Models\Wallet;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\WithdrawRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class WithdrawRequestController extends Controller
{
    public function index()
    {
        $title = "Ecommerce Products";
        $description = "Some description for the page";
        $withdraw_requests = WithdrawRequest::where('requested_by', auth()->id())->paginate(25);
        return view('instructor.pages.withdraw_request_list', compact('title', 'description', 'withdraw_requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'data' => 'array',
            'withdraw_method' => 'required',
            'amount' => 'numeric|min:.01'
        ]);

        $wallet = Wallet::where('user_id', auth()->id())->first();
        if (!$wallet || $wallet->balance < $request->amount) {
            return back()->withErrors('Insuficient balance');
        }

        try {
            DB::beginTransaction();
            WithdrawRequest::create([
                'amount' => $request->amount,
                'status' => "pending",
                'withdraw_method_id' => $request->withdraw_method,
                'data' => $request->data,
                'requested_by' => auth()->id(),
                'comments' => $request->comments,
                'trx_id' => Str::uuid()
            ]);

            $wallet->balance = $wallet->balance - $request->amount;
            $wallet->pending_withdraw = $wallet->pending_withdraw + $request->amount;
            $wallet->save();
            DB::commit();
            Toastr::success('Withdraw request placed successfully!');
            return back();
        } catch (Exception $ex) {
            DB::rollback();
            return back()->withErrors($ex->getMessage());
        }
    }
}
