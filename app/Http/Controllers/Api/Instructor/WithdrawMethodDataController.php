<?php

namespace App\Http\Controllers\Api\Instructor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\InstructorWithdrawData;
use Illuminate\Support\Facades\Validator;

class WithdrawMethodDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "withdrawal_method_id" => 'required',
            "withdrawal_method_fields" => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $withdrawData = new InstructorWithdrawData();
        $withdrawData->user_id = auth()->id();
        $withdrawData->withdraw_method_id = $request->withdrawal_method_id;
        $withdrawData->data = $request->withdrawal_method_fields;
        $withdrawData->save();

        return response()->json([
            'status' => 'success',
            'data' => $withdrawData
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (!$withdrawData = InstructorWithdrawData::where("user_id", auth()->id())->where("withdraw_method_id", $id)->first()) {
            abort(404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $withdrawData
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            "withdrawal_method_fields" => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        if (!$withdrawData = InstructorWithdrawData::where("user_id", auth()->id())->where("withdraw_method_id", $id)->first()) {
            abort(404);
        }

        $withdrawData->data = base64_decode($request->withdrawal_method_fields);
        $withdrawData->save();

        return response()->json([
            'status' => 'success',
            'data' => $withdrawData
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
