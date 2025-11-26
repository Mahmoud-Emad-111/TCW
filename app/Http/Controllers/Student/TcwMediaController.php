<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TcwMediaController extends Controller
{
    public function index()
    {
        $student_id = Auth::id();

        // Get reels created by the logged-in student
        $reels = Reel::where('user_id', $student_id)
            ->with('user:id,name,image')
            ->latest()
            ->paginate(12);
            
        return view('student.pages.tcw_media.index', compact('reels'));
    }

    public function create()
    {
        return view('student.pages.tcw_media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-matroska|max:51200',
            'caption' => 'nullable|string|max:2200',
        ]);

        $videoPath = $request->file('video')->store('reels/videos', 'public');

        Reel::create([
            'user_id' => Auth::id(),
            'video_path' => $videoPath,
            'caption' => $request->caption,
            'is_active' => false, // Reels from students should be pending approval by admin
        ]);

        return redirect()->route('student.tcw-media.index', app()->getLocale())->with('success', 'Reel submitted for review successfully!');
    }

    public function toggleLike(Reel $reel)
    {
        // Students can only like active reels
        if (!$reel->is_active) {
            return response()->json(['success' => false, 'message' => 'Cannot interact with this reel.'], 403);
        }

        $user_id = auth()->id();
        $like = $reel->likes()->where('user_id', $user_id)->first();

        if ($like) {
            $like->delete();
            $is_liked = false;
        } else {
            $reel->likes()->create(['user_id' => $user_id]);
            $is_liked = true;
        }

        $reel->update(['likes_count' => $reel->likes()->count()]);

        return response()->json([
            'success' => true,
            'likes_count' => $reel->likes_count,
            'is_liked' => $is_liked
        ]);
    }

    public function getComments(Reel $reel)
    {
        $comments = $reel->comments()->with('user:id,name,image')->latest()->get();
        
        return response()->json([
            'success' => true,
            // We need a partial view for student comments
            'html' => view('student.components.tcw_media._reel_comments', compact('comments', 'reel'))->render()
        ]);
    }

    public function addComment(Request $request, Reel $reel)
    {
        if (!$reel->is_active) {
            return response()->json(['success' => false, 'message' => 'Cannot interact with this reel.'], 403);
        }

        $request->validate(['content' => 'required|string|max:1000']);

        $reel->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        $reel->update(['comments_count' => $reel->comments()->count()]);
        
        $comments = $reel->comments()->with('user:id,name,image')->latest()->get();

        return response()->json([
            'success' => true,
            'html' => view('student.components.tcw_media._reel_comments', compact('comments', 'reel'))->render(),
            'comments_count' => $reel->comments_count
        ]);
    }
}