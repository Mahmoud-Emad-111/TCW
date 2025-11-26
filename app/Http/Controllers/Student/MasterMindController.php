<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MasterMindGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasterMindController extends Controller
{
    public function index()
    {
        $studentUserId = Auth::id();

        // جلب كل المجموعات التي يكون فيها الطالب عضوًا
        $allGroups = MasterMindGroup::whereHas('members', function ($query) use ($studentUserId) {
                $query->where('user_id', $studentUserId);
            })
            ->with(['admin', 'members', 'messages' => fn($q) => $q->latest()->first()])
            ->latest('updated_at')
            ->get();
        
        $group = $allGroups->first();
        
        if ($group) {
            $group->load('messages.user');
        }

        return view('student.pages.master_mind.index', compact('group', 'allGroups'));
    }

    public function show(MasterMindGroup $masterMind)
    {
        $studentUserId = Auth::id();

        // Security Check: Ensure the student is a member of this group
        if (!$masterMind->members->contains('id', $studentUserId)) {
            abort(403, 'Unauthorized action.');
        }

        // Get all other groups the student is part of for the sidebar
        $allGroups = MasterMindGroup::whereHas('members', function ($query) use ($studentUserId) {
                $query->where('user_id', $studentUserId);
            })
            ->where('id', '!=', $masterMind->id)
            ->with(['admin', 'members', 'messages' => fn($q) => $q->latest()->first()])
            ->latest('updated_at')
            ->get();
        
        $masterMind->load('messages.user');

        return view('student.pages.master_mind.show', [
            'group' => $masterMind,
            'allGroups' => $allGroups
        ]);
    }
}