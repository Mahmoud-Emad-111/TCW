<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\EnrollmentDetails;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\EnrollmentTransaction;
use Illuminate\Support\Carbon;
use App\Models\PushNotification;


class DashboardController extends Controller
{

    /**
     * Display dashbnoard demo one of the resource.
     *
     * @return \Illuminate\View\View
     */
     public function index()
    {
        $title = "Dashboard";
        $description = "Welcome to your dashboard.";
        
        $instructor = auth()->user()->instructor;
        if (!$instructor) {
            abort(404); // Good practice to have this check
        }

        // 1. Get REAL notifications for the instructor
        // This will fetch notifications targeted to 'instructors'
        $notifications = PushNotification::where('receiver_type', 'instructors')
            ->latest()
            ->take(4) // Get the latest 4 notifications for the dashboard
            ->get();

        // 2. Data for "New Enrolled Students" Chart (This is already correct)
        $studentChartData = $this->getStudentChartData('this_month', $instructor->id);

        // 3. Get REAL transaction history for this instructor
        $transactions = EnrollmentTransaction::where('instructor_id', $instructor->id)
            ->with('student', 'course') // Eager load relationships
            ->latest()
            ->take(5) // Get latest 5 transactions for the dashboard
            ->get();
            
              $eventDates = [
        Carbon::now()->startOfMonth()->addDays(0)->format('Y-m-d'), // 1st
        Carbon::now()->startOfMonth()->addDays(1)->format('Y-m-d'), // 2nd
        Carbon::now()->startOfMonth()->addDays(14)->format('Y-m-d'), // 15th
    ];
    

        return view('instructor.pages.dashboard.dashboard', compact(
            'title', 
            'description', 
            'notifications', 
            'studentChartData', 
            'transactions',
            'eventDates'
        ));
    }

      private function getStudentChartData($period = 'this_month', $instructorId)
    {
        $endDate = Carbon::now();
        $labels = [];
        $data = [];

        if ($period == 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
            $daysInMonth = $endDate->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $labels[] = $i;
                $data[$i] = 0;
            }
        }

        $enrollments = EnrollmentTransaction::where('instructor_id', $instructorId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DAY(created_at) as day, COUNT(DISTINCT user_id) as count')
            ->groupBy('day')
            ->pluck('count', 'day');

        foreach ($enrollments as $day => $count) {
            if (isset($data[$day])) {
                $data[$day] = $count;
            }
        }
        
        return ['labels' => $labels, 'data' => array_values($data)];
    }
    private function generateData($instructor)
    {
        $data = [];
        $running_month_course_count = Course::whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_enrollment_count = EnrollmentDetails::where('instructor_id', $instructor->id)->whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_student_count = Student::whereHas('enrollment_details', fn ($q) => $q->where('instructor_id', $instructor->id))->whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->count();
        $running_month_earning = EnrollmentTransaction::where('instructor_id', $instructor->id)->whereMonth('created_at', now()->format('m'))->whereYear('created_at', now()->format('Y'))->sum(DB::raw('instructor_commission - instructor_expense'));

        $date = now()->subMonth();
        $last_month_course_count = Course::whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_enrollment_count = EnrollmentDetails::where('instructor_id', $instructor->id)->whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_student_count = Student::whereHas('enrollment_details', fn ($q) => $q->where('instructor_id', $instructor->id))->whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->count();
        $last_month_earning = EnrollmentTransaction::where('instructor_id', $instructor->id)->whereMonth('created_at', $date->format('m'))->whereYear('created_at', $date->format('Y'))->sum(DB::raw('instructor_commission - instructor_expense'));

        $data['course']['total'] = Course::where('instructor_id', $instructor->id)->count();
        $data['course']['groth_rate'] = $last_month_course_count ? (($running_month_course_count - $last_month_course_count) / $last_month_course_count * 100) : 0;

        $data['enrollment']['total'] = EnrollmentDetails::where('instructor_id', $instructor->id)->count();
        $data['enrollment']['groth_rate'] = $last_month_enrollment_count ? (($running_month_enrollment_count - $last_month_enrollment_count) / $last_month_enrollment_count * 100) : 0;

        $data['student']['total'] = Student::whereHas('enrollment_details', fn ($q) => $q->where('instructor_id', $instructor->id))->count();
        $data['student']['groth_rate'] = $last_month_student_count ? (($running_month_student_count - $last_month_student_count) / $last_month_student_count * 100) : 0;

        $data['earning']['total'] = EnrollmentTransaction::where('instructor_id', $instructor->id)->sum(DB::raw('instructor_commission - instructor_expense'));;
        $data['earning']['groth_rate'] = $last_month_earning ? (($running_month_earning - $last_month_earning) / $last_month_earning * 100) : 0;
        $data['earning']['monthly_graph'] = $this->monthlyEarningData($instructor);
        $data['enrollment']['monthly_graph'] = $this->monthlyEnrollmentData($instructor);
        // $data['top_five_course'] = $this->topFiveCourse();
        // $data['top_five_instructor'] = $this->topFiveInstructor();
        $data['enrollmet_graph'] = $this->enrollmetGraph($instructor);
        return $data;
    }

    private function monthlyEnrollmentData($instructor)
    {
        $startOfYear = now()->startOfYear();
        $monthly_graph = EnrollmentDetails::where('instructor_id', $instructor->id)->whereHas('enrollment', fn ($q) => $q->where('payment_status', 'paid'))->whereYear('updated_at', now()->format('Y'))
            ->select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('SUM(price) as report_data')
            )
            ->groupBy('month')
            ->pluck('report_data', 'month')->toArray();

        for ($startOfYear; $startOfYear->format('Y') < now()->addYear()->format('Y'); $startOfYear->addMonth()) {
            if (!isset($monthly_graph[$startOfYear->format('n')])) {
                $monthly_graph[$startOfYear->format('n')] = "0";
            }
        }
        ksort($monthly_graph);
        return $monthly_graph;
    }

    private function monthlyEarningData($instructor)
    {
        $startOfYear = now()->startOfYear();
        $monthly_graph = EnrollmentTransaction::where('instructor_id', $instructor->id)->where('status', 'success')->whereYear('updated_at', now()->format('Y'))
            ->select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('SUM(instructor_commission) as report_data')
            )
            ->groupBy('month')
            ->pluck('report_data', 'month')->toArray();

        for ($startOfYear; $startOfYear->format('Y') < now()->addYear()->format('Y'); $startOfYear->addMonth()) {
            if (!isset($monthly_graph[$startOfYear->format('n')])) {
                $monthly_graph[$startOfYear->format('n')] = "0";
            }
        }
        ksort($monthly_graph);
        return $monthly_graph;
    }

    private function enrollmetGraph($instructor)
    {
        $today = Enrollment::whereHas('details', fn ($q) => $q->where('instructor_id', $instructor->id))->whereDate('created_at', now()->format('Y-m-d'))
            ->select(
                'status',
                DB::raw('COUNT(*) as enrollment_count')
            )
            ->groupBy('status')
            ->pluck('enrollment_count', 'status')->toArray();

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $week = Enrollment::whereHas('details', fn ($q) => $q->where('instructor_id', $instructor->id))->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->select(
                'status',
                DB::raw('COUNT(*) as enrollment_count')
            )
            ->groupBy('status')
            ->pluck('enrollment_count', 'status')->toArray();

        $month = Enrollment::whereHas('details', fn ($q) => $q->where('instructor_id', $instructor->id))->whereYear('created_at', now()->format('Y'))->whereMonth('created_at', now()->format('m'))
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
}
