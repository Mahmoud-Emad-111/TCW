<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\EnrollmentTransaction;
use App\Models\Instructor;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\returnSelf;

class DashboardController extends Controller
{

    /**
     * Display dashbnoard demo one of the resource.
     *
     * @return \Illuminate\View\View
     */
  public function index()
    {
        $user = Auth::user();

        // Redirect instructors to their own dashboard
        if ($user->type === 'instructor') {
            return redirect()->route('instructor.dashboard.index', app()->getLocale());
        }
        
        // If user is admin or employee, show the admin dashboard
        if (in_array($user->type, ['admin', 'employee'])) {
            $title = "Admin Dashboard";
            $description = "Welcome to the admin dashboard.";
            
            // Call the single, unified data generation function
            $data = $this->generateAdminData();

            return view('admin.pages.dashboard.dashboard', compact('title', 'description', 'data'));
        }

        // If user type is not recognized, deny access
        abort(403, 'Unauthorized action.');
    }

    /**
     * دالة مخصصة لحساب جميع بيانات لوحة تحكم المدير.
     */
     private function generateAdminData()
    {
        $data = [];

        // 1. Data for Overview Cards
        $data['stats'] = [
            'earnings'         => EnrollmentTransaction::where('status', 'success')->sum('admin_commission'),
            'pending_payments' => Enrollment::where('payment_status', 'unpaid')->sum('amount'),
            'students'         => User::where('type', 'student')->count(),
            'mentors'          => Instructor::count(),
        ];

        // 2. Data for "Monthly Revenue Overview" Chart
        $data['earning']['monthly_graph'] = $this->getMonthlyAdminEarningData();
        
        // 3. Data for "Transaction History" Table
        $data['recent_transactions'] = $this->getRecentTransactions();
        
        return $data;
    }

    /**
     * دالة لجلب بيانات أرباح المدير الشهرية للرسم البياني.
     */
    private function getMonthlyAdminEarningData()
    {
        $earnings = EnrollmentTransaction::where('status', 'success')
            ->whereYear('created_at', now()->year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(admin_commission) as total') // Assuming admin_commission is the revenue
            )
            ->groupBy('month')
            ->pluck('total', 'month')->all();
            
        $labels = [];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('M');
            $data[] = $earnings[$i] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }



    /**
     * دالة جديدة لجلب آخر المعاملات لعرضها في جدول الداشبورد.
     */

    
    private function generateData()
    {
        $data = [];
        $running_month_course_count = Course::whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_enrollment_count = Enrollment::whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_student_count = User::where('type', 'student')->whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_earning = EnrollmentTransaction::whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->sum(DB::raw('admin_commission - admin_expense'));

        $date = now()->subMonth();
        $last_month_course_count = Course::whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_enrollment_count = Enrollment::whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_student_count = User::where('type', 'student')->whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_earning = EnrollmentTransaction::whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->sum(DB::raw('admin_commission - admin_expense'));
        $data['instructor']['total'] = Instructor::count(); 

        $data['course']['total'] = Course::count();
        $data['course']['groth_rate'] = $last_month_course_count ? (($running_month_course_count - $last_month_course_count) / $last_month_course_count * 100) : 0;

        $data['enrollment']['total'] = Enrollment::count();
        $data['enrollment']['groth_rate'] = $last_month_enrollment_count ? (($running_month_enrollment_count - $last_month_enrollment_count) / $last_month_enrollment_count * 100) : 0;

        $data['student']['total'] = User::where('type', 'student')->count();
        $data['student']['groth_rate'] = $last_month_student_count ? (($running_month_student_count - $last_month_student_count) / $last_month_student_count * 100) : 0;

        $data['earning']['total'] = EnrollmentTransaction::sum(DB::raw('admin_commission - admin_expense'));;
        $data['earning']['groth_rate'] = $last_month_earning ? (($running_month_earning - $last_month_earning) / $last_month_earning * 100) : 0;
        $data['earning']['monthly_graph'] = $this->monthlyEarningData();
        $data['enrollment']['monthly_graph'] = $this->monthlyEnrollmentData();
        $data['top_five_course'] = $this->topFiveCourse();
        $data['top_five_instructor'] = $this->topFiveInstructor();
        $data['enrollmet_graph'] = $this->enrollmetGraph();
        $data['recent_transactions'] = $this->getRecentTransactions();

        return $data;
    }

    private function monthlyEnrollmentData()
{
    $startOfYear = now()->startOfYear();
    $enrollments = Enrollment::whereIn('status', ['enrolled', 'completed'])
        ->whereYear('created_at', now()->format('Y'))
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as value')
        )
        ->groupBy('month')
        ->pluck('value', 'month')->toArray();
        
    $labels = [];
    $data = [];
    for ($i = 1; $i <= 12; $i++) {
        $labels[] = Carbon::create()->month($i)->format('M');
        $data[] = $enrollments[$i] ?? 0;
    }
    return ['labels' => $labels, 'data' => $data];
}

    private function monthlyEarningData()
{
    $startOfYear = now()->startOfYear();
    $earnings = EnrollmentTransaction::where('status', 'success')
        ->whereYear('updated_at', now()->format('Y'))
        ->select(
            DB::raw('MONTH(updated_at) as month'),
            DB::raw('SUM(admin_commission) as value')
        )
        ->groupBy('month')
        ->pluck('value', 'month')->toArray();

    $labels = [];
    $data = [];
    for ($i = 1; $i <= 12; $i++) {
        $labels[] = Carbon::create()->month($i)->format('M');
        $data[] = $earnings[$i] ?? 0;
    }
    return ['labels' => $labels, 'data' => $data];
}

    private function topFiveCourse()
    {
        return Course::withCount('current_enrollment_details as enrollment_count')->withSum('enrollmentTransaction as total_earning', 'admin_commission')->latest('enrollment_count')->limit(5)->get()->toArray();
    }

    private function topFiveInstructor()
    {
        return Instructor::withCount('courses as course_count')->withSum('enrollmentTransaction as total_earning', 'admin_commission')->latest()->limit(5)->get();
    }

    private function enrollmetGraph()
    {
        $today = Enrollment::whereDate('created_at', now()->format('Y-m-d'))
            ->select(
                'status',
                DB::raw('COUNT(*) as enrollment_count')
            )
            ->groupBy('status')
            ->pluck('enrollment_count', 'status')->toArray();

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $week = Enrollment::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->select(
                'status',
                DB::raw('COUNT(*) as enrollment_count')
            )
            ->groupBy('status')
            ->pluck('enrollment_count', 'status')->toArray();

        $month = Enrollment::whereYear('created_at', now()->format('Y'))->whereMonth('created_at', now()->format('m'))
            ->select(
                'status',
                DB::raw('COUNT(*) as enrollment_count')
            )
            ->groupBy('status')
            ->pluck('enrollment_count', 'status')->toArray();

        return ['today' => $this->formatEnrollmentGraphData($today), 'week' => $this->formatEnrollmentGraphData($week), 'month' => $this->formatEnrollmentGraphData($month)];
    }

    private function formatEnrollmentGraphData($data)
    {
        $total = array_sum($data);
        if ($total == 0) return [0, 0, 0];
        $pending = isset($data['pending']) ? $data['pending'] / $total * 100 : 0;
        $enrolled = isset($data['enrolled']) ? $data['enrolled'] / $total * 100 : 0;
        $completed = isset($data['completed']) ? $data['completed'] / $total * 100 : 0;
        return [$pending, $enrolled, $completed];
    }
    
    // ... داخل كلاس DashboardController
private function getRecentTransactions($limit = 5)
{
    return EnrollmentTransaction::with(['student', 'instructor', 'course'])
        ->where('status', 'success')
        ->latest()
        ->limit($limit)   // بشكل افتراضي 5 لكن ممكن تغيّره وقت الاستدعاء
        ->get();
}



public function getStudentChartData(Request $request)
    {
        $period = $request->query('period', 'day'); // Default to 'day' for "This Month" view

        $query = Enrollment::where('payment_status', 'paid');
        $labels = [];
        $data = [];

        if ($period === 'day') { // This Month, grouped by day
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now();
            $query->whereBetween('created_at', [$startDate, $endDate]);
            
            $enrollments = $query->select(DB::raw('DAY(created_at) as label'), DB::raw('COUNT(*) as count'))
                                 ->groupBy('label')->pluck('count', 'label')->all();
            
            for ($i = 1; $i <= $endDate->day; $i++) {
                $labels[] = $i;
                $data[] = $enrollments[$i] ?? 0;
            }
        } 
        elseif ($period === 'month') { // This Year, grouped by month
            $query->whereYear('created_at', now()->year);
            $enrollments = $query->select(DB::raw('MONTH(created_at) as label'), DB::raw('COUNT(*) as count'))
                                 ->groupBy('label')->pluck('count', 'label')->all();
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $data[] = $enrollments[$i] ?? 0;
            }
        }
        
        return response()->json(['labels' => $labels, 'data' => $data]);
    }
}
