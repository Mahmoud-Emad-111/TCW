<?php

namespace App\Http\Controllers\Admin;

use App\Models\Wallet;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\WithdrawRequest;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\EnrollmentTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index($type = 'withdraw')
    {
        if (!in_array($type, ['withdraw', 'payment'])) {
            abort(404);
        }
        if ($type == 'payment') {
            $transactions = PaymentTransaction::with('enrollment.student')->paginate(25);
        } else {
            $transactions = WithdrawRequest::with('requested_user.instructor')->where('status', 'completed')->paginate(25);
        }

        return view('admin.pages.report.report_transaction_list', compact('type', 'transactions'));
    }

    public function earningReport(Request $request)
    {
        $commission_earnings = EnrollmentTransaction::where('status', 'success')->sum('admin_commission');
        $total_expense = EnrollmentTransaction::where('status', 'success')->sum('admin_expense');

        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $daily_graph_data = EnrollmentTransaction::where('status', 'success')->whereBetween('updated_at', [$startOfDay, $endOfDay])
            ->select(
                DB::raw('HOUR(updated_at) DIV 2 as hour'),
                DB::raw('CONCAT(SUM(admin_expense),",",SUM(admin_commission)) as report_data')
            )
            ->groupBy('hour')
            ->pluck('report_data', 'hour')->toArray();

        $daily_graph = [];
        for ($startOfDay; $startOfDay->lte($endOfDay); $startOfDay->addHours(2)) {
            $startHour = $startOfDay->format('G');
            $endHour = $startHour + 2;
            if (isset($daily_graph_data[$startHour / 2])) {
                $daily_graph["{$startHour}-{$endHour}"] = explode(",", $daily_graph_data[$startHour / 2]);
            } else {
                $daily_graph["{$startHour}-{$endHour}"] = ["0", "0"];
            }
        }

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weekly_graph = EnrollmentTransaction::where('status', 'success')->whereBetween('updated_at', [$startOfWeek, $endOfWeek])
            ->select(
                DB::raw('DATE(updated_at) as date'),
                DB::raw('CONCAT(SUM(admin_expense),",",SUM(admin_commission)) as report_data')
            )
            ->groupBy('date')
            ->pluck('report_data', 'date')->toArray();
        for ($startOfWeek; $startOfWeek->lte($endOfWeek); $startOfWeek->addDay()) {
            if (isset($weekly_graph[$startOfWeek->format('Y-m-d')])) {
                $weekly_graph[$startOfWeek->format('Y-m-d')] = explode(",", $weekly_graph[$startOfWeek->format('Y-m-d')]);
            } else {
                $weekly_graph[$startOfWeek->format('Y-m-d')] = ["0", "0"];
            }
        }
        ksort(($weekly_graph));

        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();

        $monthly_graph = EnrollmentTransaction::where('status', 'success')->whereBetween('updated_at', [$startOfYear, $endOfYear])
            ->select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('CONCAT(SUM(admin_expense),",",SUM(admin_commission)) as report_data')
            )
            ->groupBy('month')
            ->pluck('report_data', 'month')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addMonth()) {
            if (isset($monthly_graph[$startOfYear->format('n')])) {
                $monthly_graph[$startOfYear->format('n')] = explode(",", $monthly_graph[$startOfYear->format('n')]);
            } else {
                $monthly_graph[$startOfYear->format('n')] = ["0", "0"];
            }
        }
        ksort($monthly_graph);

        $enrollmentFilter = $request->input('enrollment_filter');

        $enrollmentsQuery = EnrollmentTransaction::select(
            "enrollment_id",
            DB::raw('SUM(amount) as enrollment_amount'),
            DB::raw('SUM(admin_commission) as total_admin_commission'),
            DB::raw('SUM(admin_expense) as total_admin_expense')
        )
            ->groupBy('enrollment_id')
            ->where('status', 'success');
    
        if ($enrollmentFilter) {
            $enrollmentsQuery->where('enrollment_id', $enrollmentFilter);
        }
    
        $enrollments = $enrollmentsQuery->paginate(25);
        return view('admin.pages.report.earning_list', compact('commission_earnings', 'total_expense', 'enrollments', 'daily_graph', 'weekly_graph', 'monthly_graph'));
    }

    public function enrolmentReport(Request $request)
    {
        $total_enrollment_amount = Enrollment::sum('amount');
        $total_enrollment_count = Enrollment::count();
        $sattled_amount = Wallet::whereHas('user', function ($q) {
            $q->where('type', 'instructor');
        })->sum('total_withdrawn');

        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        $daily_sell_data = Enrollment::whereIn('status', ['enrolled', 'completed'])->whereBetween('created_at', [$startOfDay, $endOfDay])
            ->select(
                DB::raw('HOUR(created_at) DIV 2 as hour'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('hour')
            ->pluck('total_amount', 'hour')->toArray();
        $daily_sell = [];
        for ($startOfDay; $startOfDay->lte($endOfDay); $startOfDay->addHours(2)) {
            $startHour = $startOfDay->format('G');
            $endHour = $startHour + 2;
            if (isset($daily_sell_data[$startHour / 2])) {
                $daily_sell["{$startHour}-{$endHour}"] = $daily_sell_data[$startHour / 2];
            } else {
                $daily_sell["{$startHour}-{$endHour}"] = "0";
            }
        }


        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weekly_sell = Enrollment::whereIn('status', ['enrolled', 'completed'])->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(amount) as total_amount'))
            ->groupBy('date')
            ->pluck('total_amount', 'date')->toArray();
        for ($startOfWeek; $startOfWeek->lte($endOfWeek); $startOfWeek->addDay()) {
            if (!isset($weekly_sell[$startOfWeek->format('Y-m-d')])) {
                $weekly_sell[$startOfWeek->format('Y-m-d')] = "0";
            }
        }
        ksort(($weekly_sell));

        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();

        $monthly_sell = Enrollment::whereIn('status', ['enrolled', 'completed'])->whereBetween('created_at', [$startOfYear, $endOfYear])
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(amount) as total_amount'))
            ->groupBy('month')
            ->pluck('total_amount', 'month')->toArray();

        for ($startOfYear; $startOfYear->lte($endOfYear); $startOfYear->addMonth()) {
            if (!isset($monthly_sell[$startOfYear->format('n')])) {
                $monthly_sell[$startOfYear->format('n')] = "0";
            }
        }
        ksort($monthly_sell);

        $enrollmentFilter = $request->input('enrollment_filter');
        $enrollments = EnrollmentTransaction::with(['student', 'instructor', 'course'])->where('status', 'success')->when(
            $enrollmentFilter,
            function ($query) use ($enrollmentFilter) {
                $query->where('enrollment_id', $enrollmentFilter);
            }
        )->paginate(25);
        return view('admin.pages.report.enrolment_list', compact('enrollments', 'total_enrollment_amount', 'sattled_amount', 'total_enrollment_count', 'daily_sell', 'weekly_sell', 'monthly_sell'));
    }


    public function instructorReport(Request $request)
    {
        $search_text = $request->search_text;
        $instructors = Instructor::withCount(['courses', 'enrollment_details as enrollment_count'])->with('contact_person.wallet')->
        when($search_text, function ($query, $search) {
            return  $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        })->paginate(25);
        return view('admin.pages.report.instructor_list', compact( 'instructors'));
    }
}
