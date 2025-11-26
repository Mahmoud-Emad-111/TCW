<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterMindGroup; // ستحتاج لإنشاء هذا الموديل
use App\Models\User; // أو الموديل الخاص بالطلاب
use Illuminate\Http\Request;

class MasterMindController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterMindGroup::with('admin', 'members');

        if ($request->has('status') && in_array($request->status, ['active', 'closed'])) {
            $query->where('status', $request->status);
        }

        $groups = $query->latest()->paginate(10);

        // =======================================================
        // =============  تم حذف شرط is_active من هنا  ============
        // =======================================================
        
        // جلب جميع المستخدمين الذين لديهم علاقة instructor (المدربين)
        $admins = User::whereHas('instructor')->get();

        // جلب جميع المستخدمين (الطلاب)
        // يمكنك إضافة شرط آخر هنا إذا أردت استبعاد المدربين من قائمة الأعضاء
        // مثال: $members = User::whereDoesntHave('instructor')->get();
        $members = User::get(); 

        return view('admin.pages.master_mind.index', compact('groups', 'admins', 'members'));
    }
public function show(MasterMindGroup $masterMind)
{
    // تحميل المجموعة الحالية مع علاقاتها المطلوبة (بما في ذلك الرسائل)
    $group = $masterMind->load('admin', 'members', 'messages.user');

    $allGroups = MasterMindGroup::with('admin')
        ->where('id', '!=', $group->id)
        ->latest()->get();

    return view('admin.pages.master_mind.show', compact('group', 'allGroups'));
}

// أضف هذه الدالة الجديدة
public function storeMessage(Request $request, MasterMindGroup $masterMind)
{
    $request->validate(['content' => 'required|string']);

    // التحقق من صلاحية الإرسال (نفس منطق الـ Blade)
    $canSendMessage = $masterMind->chat_mode == 'all_members' 
        || auth()->id() == $masterMind->admin_id 
        || (auth()->check() && auth()->user()->type === 'admin');

    if (!$canSendMessage) {
        return back()->with('error', 'You do not have permission to send messages in this group.');
    }

    $masterMind->messages()->create([
        'user_id' => auth()->id(),
        'content' => $request->content,
    ]);

    return back();
}
public function toggleChatMode(Request $request, MasterMindGroup $masterMind)
{
    $request->validate(['chat_mode' => 'required|in:admins_only,all_members']);

    $masterMind->update(['chat_mode' => $request->chat_mode]);

    return response()->json(['success' => true, 'message' => 'Chat mode updated.']);
}

     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            
            // =======================================================
            // ==============  تم تصحيح قاعدة التحقق هنا  ==============
            // =======================================================
            // We check for the existence of the ID in the 'users' table now.
            'admin_id' => 'required|exists:users,id',
            
            'members' => 'required|array',
            'members.*' => 'exists:users,id',
        ]);

        $group = MasterMindGroup::create([
            'title' => $request->title,
            'admin_id' => $request->admin_id,
        ]);

        $group->members()->sync($request->members);

        // هذا المسار صحيح بناءً على أنك تستخدم ملف routes/admin.php
        return redirect()->route('master-mind.list', app()->getLocale())->with('success', 'Group created successfully.');
    }

// In MasterMindController.php

public function edit(MasterMindGroup $masterMind)
{
    // Eager load the members relationship to get their IDs
    $masterMind->load('members:id');

    return response()->json(['group' => $masterMind]);
}
public function update(Request $request, MasterMindGroup $masterMindGroup)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'admin_id' => 'required|exists:users,id', // <-- طبق نفس التعديل هنا
        'members' => 'required|array',
        'members.*' => 'exists:users,id',
    ]);

    $masterMindGroup->update([
        'title' => $request->title,
        'admin_id' => $request->admin_id,
    ]);

    $masterMindGroup->members()->sync($request->members);

    return redirect()->route('master-mind.list', app()->getLocale())->with('success', 'Group updated successfully.');
}

    public function destroy(MasterMindGroup $masterMindGroup)
    {
        $masterMindGroup->delete();
        return back()->with('success', 'Group deleted successfully.');
    }
}