<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PointEarningRule;


class PointsController extends Controller
{
    /**
     * عرض سجل معاملات النقاط للطالب الحالي
     */
    public function history(Request $request)
    {
        $transactions = $request->user()
            ->pointTransactions()
            ->paginate($request->query('limit', 15));

        return response()->json($transactions);
    }
    public function rules()
{
    $rules = \App\Models\PointEarningRule::where('is_active', true)->get();
    return response()->json(['data' => $rules]);
}

}