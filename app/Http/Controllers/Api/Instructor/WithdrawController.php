<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\WithdrawMethodListResource;
use App\Http\Resources\Instructor\WithdrawListResource;
use App\Models\InstructorWithdrawData;
use App\Models\Wallet;
use App\Models\WithdrawMethod;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;


class WithdrawController extends Controller
{
    public function withdraw_list(Request $request)
    {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $withdraw_requests = WithdrawRequest::where('requested_by', auth()->id())
            ->paginate($limit, ['*'], '', $offset);

        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total ' => $withdraw_requests->total(),
                'last_page' => $withdraw_requests->lastPage(),
                'data ' => WithdrawListResource::collection($withdraw_requests)
            ]
        ]);
    }
    public function withdraw_method_list(Request $request)
    {

        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $withdraw_requests = WithdrawMethod::orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status' => 'success',
            'data' => [
                'limit' => $limit,
                'offset' => $offset,
                'total ' => $withdraw_requests->total(),
                'data ' => WithdrawMethodListResource::collection($withdraw_requests)
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'withdraw_method' => 'required',
            'amount' => 'numeric|min:.01'
        ]);

        $wallet = Wallet::where('user_id', auth()->id())->first();

        if (!$wallet || $wallet->balance < $request->amount) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Insuficient balance'
            ]);
        }

        $withdraw_data = InstructorWithdrawData::where('user_id', auth()->id())->where('withdraw_method_id', $request->withdraw_method)->latest()->first();
        if (!$withdraw_data) {
            return response()->json([
                'status' => 'fail',
                'message' => 'You have to select withdraw method first'
            ]);
        }
        try {
            DB::beginTransaction();
            $WithdrawRequest = WithdrawRequest::create([
                'amount' => $request->amount,
                'status' => "pending",
                'withdraw_method_id' => $request->withdraw_method,
                'data' => $withdraw_data->data,
                'requested_by' => auth()->id(),
                'trx_id' => Str::uuid(),
            ]);
            // $WithdrawRequest->trx_id = Str::uuid();
            // $WithdrawRequest->save();

            $wallet->balance = $wallet->balance - $request->amount;
            $wallet->pending_withdraw = $wallet->pending_withdraw + $request->amount;
            $wallet->save();
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => "Withdraw request placed successfully!",
                'data' => $WithdrawRequest
            ]);
        } catch (Exception $ex) {
            DB::rollback();
            return response()->json([
                'status' => 'fail',
                'message' => $ex->getMessage()
            ]);
        }
    }
}
