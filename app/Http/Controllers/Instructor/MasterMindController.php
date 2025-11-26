<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\MasterMindGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasterMindController extends Controller
{
   public function index()
{
    $instructorUserId = Auth::id();

    // جلب كل المجموعات التي يشارك فيها المدرب
    $allGroups = MasterMindGroup::where('admin_id', $instructorUserId)
        ->orWhereHas('members', function ($query) use ($instructorUserId) {
            $query->where('user_id', $instructorUserId);
        })
        ->with(['admin', 'members', 'messages' => function($q){ $q->latest()->first(); }])
        ->latest('updated_at') // Sort by latest activity
        ->get();
    
    // المجموعة النشطة هي أول مجموعة في القائمة
    $group = $allGroups->first();
    
    // إذا كانت هناك مجموعة نشطة، قم بتحميل رسائلها بالكامل
    if ($group) {
        $group->load('messages.user');
    }

    return view('instructor.pages.master_mind.index', compact('group', 'allGroups'));
}

    public function show(MasterMindGroup $masterMind)
    {
        $instructorUserId = Auth::id();

        // Security Check: Ensure the instructor is part of this group
        if ($masterMind->admin_id != $instructorUserId && !$masterMind->members->contains('id', $instructorUserId)) {
            abort(403, 'Unauthorized action.');
        }

        // Get all other groups the instructor is part of for the sidebar
        $allGroups = MasterMindGroup::where(function ($query) use ($instructorUserId) {
                $query->where('admin_id', $instructorUserId)
                    ->orWhereHas('members', function ($subQuery) use ($instructorUserId) {
                        $subQuery->where('user_id', $instructorUserId);
                    });
            })
            ->where('id', '!=', $masterMind->id)
            ->with(['admin', 'members', 'messages' => fn($q) => $q->latest()->first()])
            ->latest('updated_at')
            ->get();
        
        // Eager load the messages for the current active group
        $masterMind->load('messages.user');

        return view('instructor.pages.master_mind.show', [
            'group' => $masterMind,
            'allGroups' => $allGroups
        ]);
    }

    public function storeMessage(Request $request, MasterMindGroup $masterMind)
    {
        $request->validate(['content' => 'required|string']);

        $user = Auth::user();

        // التحقق من صلاحية الإرسال
        $canSendMessage = $masterMind->chat_mode == 'all_members' 
            || $user->id == $masterMind->admin_id;

        if (!$canSendMessage) {
            return back()->with('error', 'You do not have permission to send messages in this group.');
        }

        $masterMind->messages()->create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        return back();
    }
}