<?php
namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    public function index(Request $request) {
        $complaints = $request->user()->complaints()->select('id', 'complaint_id', 'title', 'status', 'created_at')->latest()->paginate(15);
        return response()->json($complaints);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'details' => 'required|string|max:5000',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', // 5MB max
        ]);

        try {
            DB::beginTransaction();
            $complaint = $request->user()->complaints()->create($data);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('complaints', 'public');
                    $complaint->attachments()->create([
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }
            DB::commit();
            return response()->json($complaint, 201);
        } catch (\Exception $e) {
    DB::rollBack();
    
    // ======== التعديل هنا (للتشخيص فقط) ========
    return response()->json([
        'message' => 'Failed to create complaint.',
        'error' => $e->getMessage(), // <-- أضف رسالة الخطأ الفعلية
        'trace' => $e->getTraceAsString() // <-- (اختياري) أضف تتبع الخطأ
    ], 500);
    // ===========================================
}
    }

    public function show(Request $request, Complaint $complaint) {
        if ($request->user()->id !== $complaint->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $complaint->load('replies.user:id,name,type', 'attachments'); // تحميل الردود مع نوع المستخدم
        return response()->json($complaint);
    }
}