<?php

namespace App\http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\AssignmentUser; // <-- إضافة مهمة

class AssignmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // ====================================================================
        // القسم الأول: تحديد البيانات بناءً على العلاقات المحملة
        // ====================================================================

        // تحقق مما إذا كانت إجابة الطالب (submission) قد تم تحميلها
        $isSubmissionLoaded = $this->relationLoaded('submission');
        $submission = $isSubmissionLoaded ? $this->submission : null;

        // تحديد حالة المهمة
        $status = $submission ? 'Completed' : 'Pending';

        // ====================================================================
        // القسم الثاني: بناء مصفوفة الرد
        // ====================================================================

        return [
            'id' => $this->id,
            'title' => $this->title, // تم تغيير اسم الحقل في قاعدة البيانات
            'description' => $this->description,
            'status' => $status,

            // --- بيانات منشئ الواجب (المعلم) ---
            'created_by' => optional($this->creator)->name ?? 'N/A',
            'created_at_formatted' => $this->created_at->format('D, j M Y'),

            // --- بيانات الموعد النهائي ---
            'deadline_at' => $this->deadline_at,
            'deadline_at_formatted' => $this->deadline_at ? $this->deadline_at->format('l, j F Y') : null, // l = اسم اليوم كامل

            // --- متطلبات الواجب ---
            'requirements' => $this->requirements, // يتم تحويله لمصفوفة تلقائيًا من الموديل

            // --- ملف الواجب الأصلي (إذا وجد) ---
            'assignment_resource_url' => optional($this->assignment_resource)->url,

            // --- بيانات الإجابة المقدمة (Submission) ---
            // ستظهر هذه البيانات فقط عند طلب تفاصيل المهمة (show) أو إذا كانت مكتملة
            'submission' => $this->when($submission, function () use ($submission) {
                return [
                    'answer_text' => $submission->answer_text,
                    'submission_file_url' => $submission->submission_file_url, // يستخدم Accessor من موديل AssignmentUser
                    'status' => $submission->status,
                    'marks' => $submission->marks,
                    'submitted_at' => $submission->updated_at->format('M d, Y'),
                ];
            }),

            // لإضافة رابط الملف مباشرة في قائمة المهام المكتملة (كما في التصميم)
            $this->mergeWhen($request->routeIs('assignments.index') && $submission, [
                'submission_file_url' => optional($submission)->submission_file_url,
            ]),
        ];
    }
}