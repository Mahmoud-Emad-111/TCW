<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssignmentResource;
use App\Models\Assignment;
use App\Models\AssignmentUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /**
     * عرض قائمة بمهام الطالب مفصولة إلى مهام مطلوبة ومكتملة.
     * Corresponds to the "Task" screen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. جلب جميع المهام المرتبطة بالكورسات التي التحق بها الطالب
        $baseQuery = Assignment::whereHas('course.enrollment_details', fn ($q) => $q->where('user_id', $user->id))
            ->with(['creator:id,name', 'submission']); // تحميل علاقة التقديم مسبقًا

        // 2. فلترة حسب البحث إذا كان موجودًا
        if ($request->filled('search')) {
            $baseQuery->where('title', 'like', '%' . $request->input('search') . '%');
        }

        $allAssignments = $baseQuery->latest()->get();

        // 3. فصل المهام إلى مكتملة وغير مكتملة باستخدام Collection methods
        [$completedTasks, $tasksToDo] = $allAssignments->partition(function ($assignment) {
            return $assignment->submission !== null;
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'tasks_to_do' => AssignmentResource::collection($tasksToDo),
                'completed_tasks' => AssignmentResource::collection($completedTasks),
            ]
        ]);
    }

    /**
     * عرض تفاصيل مهمة محددة.
     * Corresponds to the "Task Details" screen.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, Assignment $assignment)
    {
        // التحقق من أن الطالب له الحق في رؤية هذا الواجب
        $isEnrolled = $request->user()->enrollments()->whereHas('details.course', fn($q) => $q->where('id', $assignment->course_id))->exists();
        if (!$isEnrolled) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // تحميل العلاقات اللازمة للعرض التفصيلي
        $assignment->load(['creator:id,name', 'submission']);

        return response()->json([
            'status' => 'success',
            'data' => new AssignmentResource($assignment)
        ]);
    }

    /**
     * تقديم أو تحديث إجابة الطالب لمهمة معينة.
     * Corresponds to submitting the "Task Answer".
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Assignment $assignment)
    {
        // التحقق من الصلاحية
        $isEnrolled = $request->user()->enrollments()->whereHas('details.course', fn($q) => $q->where('id', $assignment->course_id))->exists();
        if (!$isEnrolled) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'answer_text' => 'nullable|string|max:5000',
            'submission_file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,png|max:10240', // 10MB
        ]);

        if (empty($data['answer_text']) && !$request->hasFile('submission_file')) {
            return response()->json(['errors' => ['answer_text' => ['You must provide an answer or a file.']]], 422);
        }

        $user = $request->user();
        $filePath = null;

        $submission = AssignmentUser::firstOrNew(
            ['user_id' => $user->id, 'assignment_id' => $assignment->id]
        );

        if ($request->hasFile('submission_file')) {
            // حذف الملف القديم إذا كان موجودًا
            if ($submission->submission_file && Storage::disk('public')->exists($submission->submission_file)) {
                Storage::disk('public')->delete($submission->submission_file);
            }
            $filePath = $request->file('submission_file')->store('assignments/submissions', 'public');
        }

        $submission->answer_text = $data['answer_text'] ?? $submission->answer_text;
        $submission->submission_file = $filePath ?? $submission->submission_file;
        $submission->status = 'completed'; // يمكن تغييرها لاحقًا لتكون 'pending_review'
        $submission->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Task submitted successfully.',
            'data' => $submission->load('assignment'),
        ]);
    }
    
    /**
     * دالة store غير مستخدمة من قبل الطالب، يمكن تركها فارغة أو إزالتها.
     */
    public function store(Request $request)
    {
        return response()->json(['message' => 'Not applicable for students.'], 405);
    }

    /**
     * دالة destroy غير مستخدمة من قبل الطالب، يمكن تركها فارغة أو إزالتها.
     */
    public function destroy(Assignment $assignment)
    {
        return response()->json(['message' => 'Not applicable for students.'], 405);
    }
}