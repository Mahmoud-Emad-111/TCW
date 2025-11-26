<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterMindGroup;
use Illuminate\Http\Request;

class MasterMindController extends Controller
{
    /**
     * عرض جميع المجموعات (مقسمة إلى "مجموعاتي" و "استكشاف")
     */
    public function index(Request $request)
{
    $user = $request->user();

    // الخطوة 1: جلب جميع المجموعات النشطة ...
    $allActiveGroups = MasterMindGroup::where('status', 'active')
        ->with(['admin:id,name', 'members' => function ($query) {
            $query->select('users.id', 'name', 'image')->limit(4);
        }])
        ->withCount('members')
        ->get();
        
    // الخطوة 2: جلب معرفات المجموعات التي ينتمي إليها المستخدم
    $myGroupIds = $user->masterMindGroups()->pluck('master_mind_groups.id');

    // ======== خطوة التشخيص ========
    // استخدم dd() لإيقاف التنفيذ وعرض محتوى المتغير.
    // dd($myGroupIds); 
    // ============================

    // الخطوة 3: تقسيم المجموعات ...
    $groups = $allActiveGroups->partition(function ($group) use ($myGroupIds) {
        return $myGroupIds->contains($group->id);
    });

    return response()->json([
        'my_groups' => $groups[0]->values(),
        'explore_groups' => $groups[1]->values(),
        
        // ======== إضافة بيانات التشخيص للرد ========
        'debug_my_group_ids' => $myGroupIds, // <-- أضف هذا
        'debug_all_group_ids' => $allActiveGroups->pluck('id') // <-- أضف هذا
        // ===========================================
    ]);
}

    /**
     * انضمام المستخدم إلى مجموعة
     */
public function joinGroup(Request $request, MasterMindGroup $group)
{
    $user = $request->user();

    // التحقق مما إذا كان المستخدم عضوًا بالفعل لتجنب الأخطاء
    if (!$user->masterMindGroups()->where('group_id', $group->id)->exists()) {
        // استخدام attach لإضافة سجل جديد فقط في الجدول الوسيط
        $user->masterMindGroups()->attach($group->id);
    }

    return response()->json(['message' => 'Successfully joined the group.']);
}

    /**
     * عرض تفاصيل مجموعة (صفحة الدردشة)
     */
    public function show(Request $request, MasterMindGroup $group)
    {
        // التحقق من أن المستخدم عضو في المجموعة
        if (!$request->user()->masterMindGroups()->where('group_id', $group->id)->exists()) {
            return response()->json(['message' => 'You are not a member of this group.'], 403);
        }

        // تحميل الرسائل مع بيانات مرسل كل رسالة
        $messages = $group->messages()->with('user:id,name,image')->paginate(30);

        return response()->json([
            'group_details' => $group->load('admin:id,name'),
            'messages' => $messages,
        ]);
    }

    /**
     * إرسال رسالة في مجموعة
     */
    public function sendMessage(Request $request, MasterMindGroup $group)
    {
        // التحقق من أن المستخدم عضو في المجموعة
        if (!$request->user()->masterMindGroups()->where('group_id', $group->id)->exists()) {
            return response()->json(['message' => 'You are not a member of this group.'], 403);
        }

        $data = $request->validate([
            // يجب أن يكون هناك محتوى نصي أو مرفق واحد على الأقل
            'content' => 'required_without:attachment|nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx,zip,mp4,mov|max:20480', // 20MB max
        ]);
            $filePath = null;
        $fileType = null;


        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filePath = $file->store('master_mind/attachments', 'public');
            $fileType = $file->getMimeType();
        }

        // إنشاء الرسالة
        $message = $group->messages()->create([
            'user_id' => $request->user()->id,
            'content' => $data['content'] ?? null,
            'file_path' => $filePath,
            'file_type' => $fileType,
        ]);
        
        // إرسال إشعار فوري (Push Notification) هنا باستخدام Pusher أو Laravel Echo
        // event(new NewMasterMindMessage($message->load('user:id,name,image')));

        return response()->json($message->load('user:id,name,image'), 201);
    }
}