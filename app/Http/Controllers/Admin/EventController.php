<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\User; // Or your Instructor model
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log; // <-- الخطوة الأولى: أضف هذا السطر
use Illuminate\Support\Facades\DB;   // <-- أضف هذا إذا لم يكن موجودًا
use Carbon\Carbon; // تأكد من وجود هذا

class EventController extends Controller
{
    public function index(Request $request)
{
    
     $featuredEvent = Meeting::where('status', 'upcoming')
            ->where('scheduled_at', '>=', Carbon::now()) // تأكد من أنه في المستقبل
            ->orderBy('scheduled_at', 'asc') // ترتيب حسب الأقرب موعدًا
            ->with('instructor') // تحميل بيانات المدرب إذا احتجتها
            ->first(); // جلب أول نتيجة فقط
            
              Meeting::where('status', 'upcoming')
            ->whereRaw("TIMESTAMP(scheduled_at, ends_at) < ?", [Carbon::now()])
            ->update(['status' => 'finished']);
    // Fetch counts for the filter tabs
    $statusCounts = Meeting::query()
        ->select('status', \DB::raw('count(*) as total'))
        ->groupBy('status')
        ->pluck('total', 'status');

    $allCount = $statusCounts->sum();
    $finishedCount = $statusCounts->get('finished', 0);
    $upcomingCount = $statusCounts->get('upcoming', 0);
    $canceledCount = $statusCounts->get('canceled', 0);
    
    // Filter the main query based on request
    $events = Meeting::with('instructor')
        ->when($request->status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->latest()
        ->paginate(8);

    $instructors = \App\Models\Instructor::all(); // Assuming this is your instructor model

    return view('admin.pages.events.list', compact(
                    'featuredEvent', // <-- تمت الإضافة

        'events', 
        'instructors', 
        'allCount', 
        'finishedCount', 
        'upcomingCount', 
        'canceledCount'
    ));
}

    public function store(Request $request)
    {

        try {
            // الخطوة الثانية: قم بلف كل شيء داخل try-catch block
            DB::beginTransaction();

            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'title_en' => 'nullable|string|max:255',
                'user_id' => 'required|exists:users,id',
                'course_id' => 'required|exists:courses,id',
                'lab_number' => 'nullable|string|max:50',
                'scheduled_at' => 'required|date',
                'starts_at' => 'required',
                'ends_at' => 'required',
                'meeting_link' => 'nullable|url',
                'thumb' => 'nullable|image|max:10000',
                'status' => 'required|string',
                'description' => 'nullable|string',
                'description_en' => 'nullable|string',
            ]);

            if ($request->hasFile('thumb')) {
                $validatedData['thumb'] = $request->file('thumb')->store('meetings/thumbnails', 'public');
            }

            Meeting::create($validatedData);

            DB::commit();

            Toastr::success('Event created successfully!');
            return redirect()->back();

        } catch (\Illuminate\Validation\ValidationException $e) {
            // إذا كان الخطأ بسبب التحقق من البيانات، أعد التوجيه مع عرض الأخطاء
            DB::rollBack();
            return redirect()->back()->withErrors($e->validator)->withInput();
        
        } catch (\Exception $e) {
            // الخطوة الثالثة: سجل أي خطأ آخر يحدث
            DB::rollBack();

            // تسجيل الخطأ بالتفصيل في ملفات الـ log
            Log::error('Event Creation Failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString() // اختياري ولكن مفيد جدًا
            ]);

            // عرض رسالة خطأ عامة للمستخدم
            Toastr::error('An error occurred while creating the event. Please check the logs.');
            return redirect()->back()->withInput();
        }
    }

    public function edit(Meeting $event)
    {
        return response()->json($event);
    }

    public function update(Request $request, Meeting $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
                        'title_en' => 'nullable|string|max:255',

            'user_id' => 'required|exists:users,id',
                        'course_id' => 'required|exists:courses,id',
            'lab_number' => 'nullable|string|max:50',

            'scheduled_at' => 'required|date',
            'starts_at' => 'required',
            'ends_at' => 'required',
            'meeting_link' => 'required|url',
                        'thumb' => 'nullable|image|max:2048',

            'status' => 'required|string',
            'description' => 'nullable|string',
                                    'description_en' => 'nullable|string',

        ]);

        if ($request->hasFile('thumb')) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($event->thumb && Storage::disk('public')->exists($event->thumb)) {
                Storage::disk('public')->delete($event->thumb);
            }
            $validatedData['thumb'] = $request->file('thumb')->store('meetings/thumbnails', 'public');
        }
        $event->update($request->all());
        
        Toastr::success('Event updated successfully!');
        return redirect()->back();
    }
    
    public function destroy(Meeting $event)
    {
        $event->delete();
        Toastr::success('Event deleted successfully!');
        return redirect()->back();
    }
}