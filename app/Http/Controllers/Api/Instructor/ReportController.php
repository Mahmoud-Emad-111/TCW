<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Resources\Instructor\Report\DiscountReportResource;
use App\Http\Resources\Instructor\Report\EarningReportResource;
use App\Http\Resources\Instructor\Report\EnrollmentReportResource;
use App\Http\Resources\Instructor\Report\TransactionReportResource;
use App\Models\Enrollment;
use App\Models\EnrollmentDetails;
use App\Models\EnrollmentTransaction;
use App\Models\PaymentTransaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function earning_report(Request $request)
    {
        $instructor_id = auth()->user()->instructor->id;

        // monthly report
        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();
        $yearly_graph = [];
        $yearly_graph_data = EnrollmentTransaction::where('status', 'success')->where('instructor_id', $instructor_id)->whereBetween('updated_at', [$startOfYear, $endOfYear])
            ->select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('SUM(instructor_commission) as report_data')
            )
            ->groupBy('month')
            ->pluck('report_data', 'month')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addMonth()) {
            if (isset($yearly_graph_data[$startOfYear->format('n')])) {
                $yearly_graph[] = ["month" => $startOfYear->format('M'), "earning" => $yearly_graph_data[$startOfYear->format('n')]];
            } else {
                $yearly_graph[] = ["month" => $startOfYear->format('M'), "earning" => 0];
            }
        }
        // ksort($monthly_graph);
        // dd($yearly_graph);

        // Month wise report
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $monthly_graph = [];
        $monthly_graph_data = EnrollmentTransaction::where('status', 'success')->where('instructor_id', $instructor_id)->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->select(
                DB::raw('DAY(updated_at) as day'),
                DB::raw('SUM(instructor_commission) as report_data')
            )
            ->groupBy('day')
            ->pluck('report_data', 'day')->toArray();

        for ($startOfMonth; $startOfMonth->lte($endOfMonth); $startOfMonth->addDay()) {
            if (isset($monthly_graph_data[$startOfMonth->format('j')])) {
                $monthly_graph[] = ['day' => $startOfMonth->format('d'), 'earning' => $monthly_graph_data[$startOfMonth->format('j')]];
            } else {
                $monthly_graph[] = ['day' => $startOfMonth->format('d'), 'earning' => "0"];
            }
        }
        // ksort($yearly_graph);
        $instructor_id = auth()->user()->instructor?->id;
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $earnings = EnrollmentTransaction::with('enrollment')->where('instructor_id', $instructor_id)->where('status', 'success')
            ->paginate($limit, ['*'], '', $offset);

        $my_wallet = Wallet::where('user_id', auth()->id())->first();
        $total_discount = EnrollmentDetails::where('instructor_id', $instructor_id)->sum(DB::raw('discount + coupon_discount'));
        $total_earning = seller_total_earning(auth()->id());
        return response()->json([
            'status' => 'success',
            'data' => [
                'monthly_graph' => $monthly_graph,
                'yearly_graph' => $yearly_graph,
                'total_balance' => $my_wallet?->balance ?? 0,
                'total_earning' => $total_earning,
                'total_discount' => $total_discount,
                'net_profit' =>  $total_earning - $total_discount,
                'earning_lists' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'total' => $earnings->total(),
                    'last_page' => $earnings->lastPage(),
                    'data' => EarningReportResource::collection($earnings)
                ]
            ]
        ]);
    }
    public function transaction_report()
    {
        $transactions = PaymentTransaction::with('enrollment')->paginate(25);
        // $transactions = EnrollmentTransaction::with('instructor')->where('instructor_id', auth()->id())->paginate(25);
        return TransactionReportResource::collection($transactions);
    }
    public function enrollment_report(Request $request)
    {
        // monthly enrollment report
        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();

        $monthly_enrollment = Enrollment::leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
            ->where('enrollment_details.instructor_id', auth()->user()->instructor->id)->whereIn('status', ['enrolled', 'completed'])->whereBetween('enrollments.created_at', [$startOfYear, $endOfYear])
            ->select(DB::raw('MONTH(enrollments.created_at) as month'), DB::raw('SUM(amount) as total_amount'))
            ->groupBy('month')
            ->pluck('total_amount', 'month')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addMonth()) {
            if (!isset($monthly_enrollment[$startOfYear->format('M')])) {
                $monthly_enrollment[$startOfYear->format('M')] = "0";
            }
        }
        // ksort($monthly_enrollment);
        // end of monthly enrollment report

        // Yearly enrollment report
        $startOfYear = $startOfYear->addYear(-12)->startOfYear();
        $endOfYear = now()->endOfYear();

        $yearly_enrollment = Enrollment::leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
            ->where('enrollment_details.instructor_id', auth()->user()->instructor->id)->whereIn('status', ['enrolled', 'completed'])->whereBetween('enrollments.created_at', [$startOfYear, $endOfYear])
            ->select(DB::raw('YEAR(enrollments.created_at) as year'), DB::raw('SUM(amount) as total_amount'))
            ->groupBy('year')
            ->pluck('total_amount', 'year')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addYear()) {
            if (!isset($yearly_enrollment[$startOfYear->format('Y')])) {
                $yearly_enrollment[$startOfYear->format('Y')] = "0";
            }
        }
        ksort($yearly_enrollment);
        // end of Yearly enrollment report

        $instructor_id = auth()->user()->instructor?->id;
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $total_enrollment = EnrollmentDetails::where('instructor_id', $instructor_id)->count();
        $total_enrollment_amount = EnrollmentDetails::where('instructor_id', $instructor_id)->sum('price');
        $enrollments = EnrollmentTransaction::with(['instructor', 'student'])->where('instructor_id', $instructor_id)
            ->where('status', 'success')->paginate($limit, ['*'], '', $offset);
        $my_wallet = Wallet::where('user_id', auth()->id())->first();

        return response()->json([
            'status' => 'success',
            'data' => [
                'monthly_enrollment' => $monthly_enrollment,
                'yearly_enrollment' => $yearly_enrollment,
                'total_enrollment' => $total_enrollment,
                'total_enrollment_amount' => $total_enrollment_amount,
                'due_amount' => $my_wallet->pending_withdraw,
                'settled_amount' => $my_wallet->total_withdrawn,
                'enrollment_lists' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'total' => $enrollments->total(),
                    'data' => EnrollmentReportResource::collection($enrollments)
                ]
            ]
        ]);
    }
    public function discount_report(Request $request)
    {
        $instructor_id = auth()->user()->instructor->id;

        // Yearly report
        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();
        $yearly_graph = [];
        $yearly_graph_data = EnrollmentTransaction::leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollment_transactions.enrollment_id')
            ->where('enrollment_transactions.status', 'success')->where('enrollment_transactions.instructor_id', $instructor_id)->whereBetween('enrollment_transactions.updated_at', [$startOfYear, $endOfYear])
            ->select(
                DB::raw('MONTH(enrollment_transactions.updated_at) as month'),
                DB::raw('SUM(enrollment_details.discount + enrollment_details.coupon_discount) as report_data')
            )
            ->groupBy('month')
            ->pluck('report_data', 'month')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addMonth()) {
            if (isset($yearly_graph_data[$startOfYear->format('n')])) {
                $yearly_graph[] = ["month" => $startOfYear->format('M'), "earning" => $yearly_graph_data[$startOfYear->format('n')]];
            } else {
                $yearly_graph[] = ["month" => $startOfYear->format('M'), "earning" => 0];
            }
        }
        // ksort($monthly_graph);

        // Month wise report
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $monthly_graph = [];
        $monthly_graph_data = EnrollmentTransaction::leftJoin('enrollment_details', 'enrollment_details.enrollment_id', '=', 'enrollment_transactions.enrollment_id')
            ->where('enrollment_transactions.status', 'success')->where('enrollment_transactions.instructor_id', $instructor_id)->whereBetween('enrollment_transactions.updated_at', [$startOfMonth, $endOfMonth])
            ->select(
                DB::raw('DAY(enrollment_transactions.updated_at) as day'),
                DB::raw('SUM(enrollment_details.discount + enrollment_details.coupon_discount) as report_data')
            )
            ->groupBy('day')
            ->pluck('report_data', 'day')->toArray();

        for ($startOfMonth; $startOfMonth->lte($endOfMonth); $startOfMonth->addDay()) {
            if (isset($monthly_graph_data[$startOfMonth->format('j')])) {
                $monthly_graph[] = ['day' => $startOfMonth->format('d'), 'earning' => $monthly_graph_data[$startOfMonth->format('j')]];
            } else {
                $monthly_graph[] = ['day' => $startOfMonth->format('d'), 'earning' => "0"];
            }
        }
        // monthy report end

        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $discount_lists = EnrollmentTransaction::with('enrollment')->where('instructor_id', $instructor_id)
            ->where('status', 'success')->paginate($limit, ['*'], '', $offset);
        $total_coupon_discount = EnrollmentDetails::where('instructor_id', $instructor_id)->sum('coupon_discount');
        $normal_Service_discount = EnrollmentDetails::where('instructor_id', $instructor_id)->sum('discount');
        return response()->json([
            'status' => 'success',
            'data' => [
                "yearly_graph" => $yearly_graph,
                "monthly_graph" => $monthly_graph,
                'total_expenses' => $total_coupon_discount + $normal_Service_discount,
                'total_coupon_discount' => $total_coupon_discount,
                'normal_Service_discount' => $normal_Service_discount,
                'discountlists' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'total' => $discount_lists->total(),
                    'last_page' => $discount_lists->lastPage(),
                    'data' => DiscountReportResource::collection($discount_lists)
                ]
            ]
        ]);
    }
}
