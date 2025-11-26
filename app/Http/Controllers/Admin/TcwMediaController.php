<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use FFMpeg\FFMpeg; // استدعاء المكتبة
use FFMpeg\Coordinate\TimeCode; 

class TcwMediaController extends Controller
{
    // عرض صفحة قائمة الـ Reels
    public function index()
    {
        $reels = Reel::with('user:id,name,image')->latest()->paginate(12);
        return view('admin.pages.tcw_media.index', compact('reels'));

    }

    // عرض صفحة إنشاء Reel جديد
    public function create()
    {
        // تصحيح مسار الـ view
        return view('admin.pages.tcw_media.create');
    }

    // تخزين الـ Reel الجديد
     public function store(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-matroska|max:51200', // 50MB
            'caption' => 'nullable|string|max:2200',
        ]);

        $videoPath = $request->file('video')->store('reels/videos', 'public');

        Reel::create([
            'user_id' => Auth::id(),
            'video_path' => $videoPath,
            'thumbnail_path' => null, // <-- نتأكد من أنه فارغ دائمًا
            'caption' => $request->caption,
            'is_active' => true,
        ]);


        // تصحيح اسم المسار المستخدم في redirect
        return redirect()->route('tcw-media.index', app()->getLocale())->with('success', 'Reel created successfully!');
    }

    // نشر الـ Reel (جعله نشطًا)
    public function publish(Reel $reel)
    {
        $reel->update(['is_active' => true]);
        return back()->with('success', 'Reel has been published.');
    }

    // رفض الـ Reel (جعله غير نشط)
    public function reject(Reel $reel)
    {
        $reel->update(['is_active' => false]);
        return back()->with('success', 'Reel has been rejected.');
    }
}