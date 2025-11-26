<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Resources\MeetingResource;
use App\Http\Resources\CommentResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // <-- تأكد من إضافة هذا

class MeetingController extends Controller
{
    /**
     * Store a newly created meeting in storage. (For Instructors)
     */
    public function store(Request $request)
    {
        // يمكنك إضافة Policy هنا للتأكد أن المستخدم هو معلم
        // $this->authorize('create', Meeting::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
                        'title_en' => 'nullable|string|max:255', // <-- أضف هذا
            'description_en' => 'nullable|string', // <-- أضف هذا
            'course_id' => 'required|exists:courses,id',
            'lab_number' => 'nullable|string|max:50',
            'scheduled_at' => 'required|date|after:now',
            'meeting_link' => 'nullable|url|max:500',
            'thumb' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
            $thumbPath = null;
    if ($request->hasFile('thumb')) {
        // استخدم 'public' disk لتخزين الملف في storage/app/public
        $thumbPath = $request->file('thumb')->store('meetings/thumbnails', 'public');
    }

        $meeting = Meeting::create([
            'user_id' => Auth::id(), // ID المعلم
            'course_id' => $validated['course_id'],
            'lab_number' => $validated['lab_number'] ?? null,
            'title' => $validated['title'],
             'meeting_link' => $validated['meeting_link'] ?? null,
            'scheduled_at' => $validated['scheduled_at'],
            'thumb' => $thumbPath, 
        ]);

        return new MeetingResource($meeting);
    }

    /**
     * Display meetings for the courses the student is enrolled in.
     */
   public function index(Request $request)
    {
        $user = $request->user();
        
        // --- التحقق من وجود view_type ---
        if ($request->has('view_type')) {
            // إذا كان الطلب يحتوي على view_type، قم بتنفيذ منطق التقويم الجديد
            return $this->handleCalendarView($request, $user);
        } else {
            // إذا لم يكن هناك view_type، قم بتنفيذ المنطق القديم (قائمة بسيطة)
            return $this->handleListView($request, $user);
        }
    }

    /**
     * دالة لمعالجة عرض القائمة البسيطة.
     */
    private function handleListView(Request $request, $user)
{
    
            $lang = $request->header('Accept-Language', 'ar');


    // --- 1. جلب قائمة بالكورسات المشترك بها الطالب (سنحتاجها للتحقق) ---
    $enrolledCourseIds = DB::table('enrollment_details')
        ->join('enrollments', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
        ->where('enrollment_details.user_id', $user->id)
        ->whereIn('enrollments.status', ['enrolled', 'completed'])
        ->pluck('enrollment_details.course_id');

    // --- 2. جلب جميع الاجتماعات (بدون فلترة حسب الاشتراك) ---
    $meetings = Meeting::with('creator:id,name,image', 'course:id,title')
 ->when($request->input('search'), function ($query, $search) use ($lang) { // <-- تمرير اللغة
                return $query->where(function ($q) use ($search, $lang) {
                    // البحث في العنوان الأصلي والمترجم
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('title_en', 'like', '%' . $search . '%');
                    // ... (باقي شروط البحث) ...
                });
            })
        ->latest('scheduled_at')
        ->paginate(15);

    // --- 3. المرور على كل اجتماع وتحديد حالة الاشتراك ---
    $meetings->getCollection()->each(function ($meeting) use ($enrolledCourseIds) {
        $meeting->is_subscribed = $enrolledCourseIds->contains($meeting->course_id);
    });

    return MeetingResource::collection($meetings);
}
    
    /**
     * دالة لمعالجة عرض التقويم.
     */
    private function handleCalendarView(Request $request, $user)
    {
        // --- 1. التحقق من صحة البارامترات ---
        $request->validate([
            'view_type' => 'required|in:week,month',
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $viewType = $request->input('view_type');
        $targetDate = Carbon::parse($request->input('date', 'today'));

        // --- 2. جلب معرفات الكورسات ---
        $enrolledCourseIds = DB::table('enrollment_details')
            ->join('enrollments', 'enrollment_details.enrollment_id', '=', 'enrollments.id')
            ->where('enrollment_details.user_id', $user->id)
            ->whereIn('enrollments.status', ['enrolled', 'completed'])
            ->pluck('enrollment_details.course_id');

        // --- 3. تحديد نطاق التواريخ ---
        if ($viewType === 'week') {
            $startDate = $targetDate->copy()->startOfWeek(Carbon::SUNDAY);
            $endDate = $targetDate->copy()->endOfWeek(Carbon::SATURDAY);
        } else { // month
            $startDate = $targetDate->copy()->startOfMonth();
            $endDate = $targetDate->copy()->endOfMonth();
        }

        // --- 4. جلب الاجتماعات ---
        $meetings = Meeting::whereIn('course_id', $enrolledCourseIds)
            ->whereBetween('scheduled_at', [$startDate, $endDate])
                    ->when($request->input('search'), function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('lab_number', 'like', '%' . $search . '%')
                  ->orWhereHas('course', function ($courseQuery) use ($search) {
                      $courseQuery->where('title', 'like', '%' . $search . '%');
                  });
            });
        })

        ->with('creator:id,name,image', 'course:id,title') 
            ->orderBy('scheduled_at')
            ->get();
            
 $meetings->each(function ($meeting) use ($enrolledCourseIds) {
        $meeting->is_subscribed = $enrolledCourseIds->contains($meeting->course_id);
    });
    
        // --- 5. بناء الرد ---
        if ($viewType === 'week') {
            return $this->buildWeekView($startDate, $meetings);
        } else { // month
            return $this->buildMonthView($startDate, $meetings);
        }
    }

   private function buildWeekView(Carbon $startDate, $meetings)
    {
        // 1. إنشاء بيانات الأسبوع (الأيام والأرقام)
        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $weekDates[] = [
                'day_name' => $date->format('D'), // Sun, Mon, etc.
                'day_number' => $date->day,
                'full_date' => $date->toDateString(),
            ];
        }

        // 2. تعريف الفترات الزمنية لليوم (Timeline Slots)
        // يمكنك تخصيص هذه الأوقات كما تريد
        $timelineSlots = [
            '08:00 am', '09:45 am', '10:50 am', '02:40 pm', '04:00 pm', '06:00 pm'
        ];

        // 3. تجميع الاجتماعات حسب اليوم
        $groupedMeetingsByDate = $meetings->groupBy(function ($meeting) {
            return $meeting->scheduled_at->toDateString();
        });

        // 4. بناء هيكل الرد النهائي
        $schedule = [];
        // المرور على كل فترة زمنية في الـ timeline
        foreach ($timelineSlots as $slotTime) {
            $slotCarbon = Carbon::parse($slotTime);
            $meetingsInSlot = [];

            // المرور على الاجتماعات التي جلبناها
            foreach ($meetings as $meeting) {
                $meetingTime = $meeting->scheduled_at;

                // هل وقت الاجتماع يقع في هذه الفترة الزمنية؟
                // سنعتبر أن الفترة تمتد حتى الفترة التالية
                $nextSlotIndex = array_search($slotTime, $timelineSlots) + 1;
                $nextSlotTime = isset($timelineSlots[$nextSlotIndex]) ? Carbon::parse($timelineSlots[$nextSlotIndex]) : null;
                
                // إذا كان وقت الاجتماع أكبر من أو يساوي وقت الفترة الحالية
                // وإذا كان هناك فترة تالية، يجب أن يكون أصغر منها
                if ($meetingTime->gte($slotCarbon) && ($nextSlotTime === null || $meetingTime->lt($nextSlotTime))) {
                    $meetingsInSlot[] = (new MeetingResource($meeting))->additional([
    
                        // يمكنك إضافة بيانات أخرى هنا مثل لون البطاقة
                        'color' => $this->getRandomColor($meeting->course_id),
                    ]);
                }
            }

            // إضافة الفترة إلى الجدول الزمني النهائي
            $schedule[] = [
                'timeline_time' => $slotCarbon->format('h:i a'),
                'meetings' => $meetingsInSlot,
            ];
        }

        return response()->json([
            'view_type' => 'week',
            'week_dates' => $weekDates,
            'schedule' => $schedule,
        ]);
    }

    
 private function getRandomColor($seed)
    {
        // مجموعة ألوان زاهية ومشرقة
        $colors = [
            '#4DD0E1', // Teal
            '#FFD54F', // Amber
            '#FF8A65', // Deep Orange
            '#7986CB', // Indigo
            '#BA68C8', // Purple
            '#9575CD', // Deep Purple
            '#F06292', // Pink
        ];
        
        // استخدام معامل الباقي (%) لضمان أننا دائمًا نختار لونًا من المصفوفة
        // إذا كان seed هو null، نختار لونًا افتراضيًا
        $index = $seed ? $seed % count($colors) : 0;
        
        return $colors[$index];
    }
    
     private function buildMonthView(Carbon $startDate, $meetings)
    {
        // تجميع الاجتماعات حسب اليوم
        $meetingsByDay = $meetings->groupBy(function ($meeting) {
            return $meeting->scheduled_at->day;
        });

        // إنشاء مصفوفة تحتوي على الأيام التي بها اجتماعات
        $daysWithMeetings = $meetingsByDay->keys()->toArray();

        // جلب الاجتماعات لليوم المحدد (أو أول يوم به اجتماع)
        $selectedDate = Carbon::parse(request('date', 'today'));
        $meetingsForSelectedDay = $meetings->filter(function ($meeting) use ($selectedDate) {
            return $meeting->scheduled_at->isSameDay($selectedDate);
        });

        return response()->json([
            'view_type' => 'month',
            'month_name' => $startDate->format('F'), // e.g., October
            'year' => $startDate->year,
            'days_with_meetings' => $daysWithMeetings,
        'schedule_for_selected_day' => MeetingResource::collection($meetingsForSelectedDay->values()),

        ]);
    }
    


 // في MeetingController.php

public function show(Meeting $meeting): MeetingResource
    {
     $user = Auth::user();

    // --- 1. التحقق من حالة المستخدم (بدون منع الوصول) ---
    $isInstructor = ($meeting->user_id === $user->id);
    
    $isEnrolledStudent = $user->enrollments()
        ->whereHas('details', fn ($query) => $query->where('course_id', $meeting->course_id))
        ->whereIn('status', ['enrolled', 'completed'])
        ->exists();
    
        // --- 2. تحميل جميع العلاقات المطلوبة بكفاءة (Eager Loading) ---
        $meeting->load([
            'comments.user:id,name,image',
            'liveQuestions.answers.user:id,name,image',
            // تحميل خيارات الاستطلاع وتصويتات كل خيار مع بيانات المستخدم الذي صوّت
            'pollQuestions.options.votes.user:id,name,image',
        ]);
        
        // --- 3. حساب البيانات الإضافية ---
        
        // أ. حساب نسبة تقدم الطالب في الكورس
        $courseProgress = 0;
        if ($isEnrolledStudent) {
            // لا حاجة لعمل استعلام جديد، يمكننا استخدام العلاقة المحملة
            $course = Course::with('lessons:id,course_id')->find($meeting->course_id);
            if ($course) {
                $totalLessons = $course->lessons->count();
                if ($totalLessons > 0) {
                    $completedLessons = DB::table('lesson_student')
                        ->where('user_id', $user->id)
                        ->whereIn('lesson_id', $course->lessons->pluck('id'))
                        ->where('is_completed', 1)
                        ->count();
                    $courseProgress = round(($completedLessons / $totalLessons) * 100);
                }
            }
        }
        
        // ب. إضافة عدد الأصوات وحالة التصويت لكل خيار في الاستطلاعات
        foreach ($meeting->pollQuestions as $poll) {
            foreach ($poll->options as $option) {
                $option->votes_count = $option->votes->count();
                // هل المستخدم الحالي (الذي يطلب الـ API) صوّت لهذا الخيار؟
                $option->is_voted_by_user = $option->votes->contains('user_id', $user->id);
            }
        }

        // ج. حساب عدد الطلاب المسجلين (يمكن تحسينه إذا لزم الأمر)
        $meeting->enrolled_students_count = Course::find($meeting->course_id)->users()->count();
        
        // --- 4. إرفاق البيانات الإضافية المحسوبة إلى كائن الاجتماع ---
        // سيتم تمريرها إلى MeetingResource
    $meeting->course_progress_percentage = $courseProgress;
        $meeting->is_user_enrolled = $isEnrolledStudent; 
    

        
        // --- 5. إرجاع الرد باستخدام الـ API Resource ---
        return new MeetingResource($meeting);
    }

public function storeComment(Request $request, Meeting $meeting)
{
    $user = Auth::user();

    $isInstructor = ($meeting->user_id === $user->id);

    // ======== التعديل هنا ========
    $isEnrolledStudent = $user->enrollments()
        ->whereIn('status', ['enrolled', 'completed'])
        ->whereHas('details', function ($query) use ($meeting) {
            $query->where('course_id', $meeting->course_id);
        })->exists();
    // ============================

    if (!$isInstructor && !$isEnrolledStudent) {
        // تم تغييرها لتكون متوافقة مع API
        return response()->json(['message' => 'You cannot comment on this meeting.'], 403);
    }

    $validated = $request->validate([
        'body' => 'required|string',
    ]);

    $comment = $meeting->comments()->create([
        'user_id' => $user->id,
        'body' => $validated['body'],
    ]);

    return new CommentResource($comment->load('user:id,name'));
}

}