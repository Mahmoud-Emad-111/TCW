<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TcwMediaController extends Controller
{
    public function index()
    {
        $user_id = Auth::id(); // Get the logged-in instructor's user ID

        $reels = Reel::where('user_id', $user_id) // Filter by the instructor's ID
            ->with('user:id,name,image')
            ->latest()
            ->paginate(12);
            
        return view('instructor.pages.tcw_media.index', compact('reels'));
    }

    public function create()
    {
        return view('instructor.pages.tcw_media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-matroska|max:51200',
            'caption' => 'nullable|string|max:2200',
        ]);

        $videoPath = $request->file('video')->store('reels/videos', 'public');

        Reel::create([
            'user_id' => Auth::id(), // The reel is automatically assigned to the logged-in instructor
            'video_path' => $videoPath,
            'caption' => $request->caption,
            'is_active' => true, // Assuming reels from instructors are auto-approved
        ]);

        return redirect()->route('instructor.tcw-media.index', app()->getLocale())->with('success', 'Reel created successfully!');
    }
    
    
    public function toggleLike(Reel $reel)
    {
        $user_id = auth()->id();
        $like = $reel->likes()->where('user_id', $user_id)->first();

        if ($like) {
            $like->delete();
            $is_liked = false;
        } else {
            $reel->likes()->create(['user_id' => $user_id]);
            $is_liked = true;
        }

        // Update the likes_count on the reel model for consistency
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
        
        // Return the comments as a rendered HTML partial for easy injection
        return response()->json([
            'success' => true,
            'html' => view('partials._reel_comments', compact('comments', 'reel'))->render()
        ]);
    }

    public function addComment(Request $request, Reel $reel)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        $reel->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        // Update the comments_count on the reel model
        $reel->update(['comments_count' => $reel->comments()->count()]);

        // After adding, get the updated list of comments to send back
        $comments = $reel->comments()->with('user:id,name,image')->latest()->get();

        return response()->json([
            'success' => true,
            'html' => view('partials._reel_comments', compact('comments', 'reel'))->render(),
            'comments_count' => $reel->comments_count
        ]);
    }
    
}