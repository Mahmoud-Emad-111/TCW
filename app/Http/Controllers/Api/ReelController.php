<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use App\Models\ReelComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\ReelViewHistory;

class ReelController extends Controller
{
    public function __construct()
    {
        // جميع العمليات تتطلب مصادقة ما عدا عرض الريلز
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * عرض جميع الريلز (Feed)
     */
    public function index(Request $request)
    {
        $reels = Reel::where('is_active', true)
            ->with('user:id,name,image') // جلب بيانات المستخدم الأساسية
            ->latest()
            ->paginate($request->query('limit', 15));

        return response()->json($reels);
    }

    /**
     * إنشاء ريل جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-matroska|max:51200', // 50MB max
            'caption' => 'nullable|string|max:2200',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $videoPath = $request->file('video')->store('reels/videos', 'public');

        $reel = Reel::create([
            'user_id' => auth()->id(),
            'video_path' => $videoPath,
            'caption' => $request->caption,
        ]);

        return response()->json($reel->load('user:id,name,image'), 201);
    }

    /**
     * عرض ريل محدد
     */
    public function show(Request $request, Reel $reel) // <-- أضف Request
    {
        // زيادة عداد المشاهدات العام
        $reel->increment('views_count');

        // ======== الجزء الجديد: تسجيل المشاهدة في السجل ========
        // تحقق مما إذا كان هناك مستخدم مسجل دخوله
        if ($request->user('sanctum')) {
            $user = $request->user('sanctum');

            // استخدم updateOrCreate لتجنب تكرار السجلات
            // إذا شاهد المستخدم الريل من قبل، سيتم تحديث updated_at فقط
            // إذا كانت هذه أول مشاهدة، سيتم إنشاء سجل جديد
            ReelViewHistory::updateOrCreate(
                ['user_id' => $user->id, 'reel_id' => $reel->id],
                [] // لا نحتاج إلى تحديث أي حقول أخرى، Laravel سيحدث updated_at تلقائيًا
            );
        }
        // ====================================================

        return $reel->load('user:id,name,image');
    }

    /**
     * تحديث وصف الريل
     */
    public function update(Request $request, Reel $reel)
    {
        // التأكد من أن المستخدم الحالي هو صاحب الريل
        if ($reel->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'caption' => 'nullable|string|max:2200',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reel->update(['caption' => $request->caption]);

        return response()->json($reel);
    }

    /**
     * حذف ريل
     */
    public function destroy(Reel $reel)
    {
        if ($reel->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // حذف ملف الفيديو من الـ storage
        Storage::disk('public')->delete($reel->video_path);

        $reel->delete();

        return response()->json(['message' => 'Reel deleted successfully'], 200);
    }

    /**
     * عمل لايك أو إلغاء اللايك
     */
   public function toggleLike(Reel $reel)
    {
        $like = $reel->likes()->where('user_id', auth()->id())->first();

        $isLikedAfterToggle = !$like; 

        if ($like) {
            $like->delete();
            $message = 'Reel unliked';
        } else {
            $reel->likes()->create(['user_id' => auth()->id()]);
            $message = 'Reel liked';
        }
        
        // ================== الجزء الذي تم تصحيحه ==================

        // 1. نقوم بحساب العدد الجديد والصحيح بعد عملية الإعجاب/الإلغاء
        $newLikesCount = $reel->likes()->count();

        // 2. نقوم بتحديث العمود في قاعدة البيانات باستخدام العدد الجديد
        //    يمكن استخدام save() هنا لأنه يضمن تحديث الكائن في الذاكرة أيضاً
        $reel->likes_count = $newLikesCount;
        $reel->save();

        // 3. نقوم بإرجاع العدد الجديد مباشرة في الرد
        return response()->json([
            'message' => $message,
            'likes_count' => $newLikesCount, // <-- استخدام المتغير الجديد مباشرة
            'is_liked' => $isLikedAfterToggle
        ]);
        // ========================================================
    }
    
    /**
     * إضافة تعليق
     */
    public function addComment(Request $request, Reel $reel)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comment = $reel->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);
        
        // تحديث عدد التعليقات
        $reel->update(['comments_count' => $reel->comments()->count()]);

        return response()->json($comment->load('user:id,name,image'), 201);
    }
    
    /**
     * عرض تعليقات ريل معين
     */
// ... في ReelController.php

public function getComments(Request $request, Reel $reel) // <-- أضف Request
{
    $user = $request->user();

    $comments = $reel->comments()
        ->whereNull('parent_id')
        ->with([
            'user:id,name,image',
            'replies',
            // تحميل الإعجابات الخاصة بالمستخدم الحالي فقط
            'likes' => fn($query) => $query->where('user_id', $user->id)
        ])
        ->withCount('likes') // <-- حساب إجمالي عدد الإعجابات
        ->latest()
        ->paginate(20);

    // إضافة is_liked و likes_count للردود أيضًا
    $comments->getCollection()->each(function ($comment) use ($user) {
        $comment->is_liked = $comment->likes->isNotEmpty();
        unset($comment->likes); // إزالة العلاقة لجعل الرد أنظف

        // قم بنفس الشيء للردود
        foreach ($comment->replies as $reply) {
            // ستحتاج إلى تحميل الإعجابات والعدد لكل رد بشكل منفصل
            $reply->loadCount('likes');
            $reply->is_liked = $reply->likes()->where('user_id', $user->id)->exists();
        }
    });

    return response()->json($comments);
}


public function addReply(Request $request, ReelComment $comment)
{
    // 1. التحقق من أن التعليق الذي نرد عليه هو تعليق رئيسي
    if ($comment->parent_id !== null) {
        return response()->json(['message' => 'You can only reply to main comments.'], 400);
    }

    // 2. التحقق من صحة البيانات
    $data = $request->validate([
        'content' => 'required|string|max:1000',
    ]);

    // 3. إنشاء الرد
    $reply = $comment->replies()->create([
        'user_id' => $request->user()->id,
        'reel_id' => $comment->reel_id, // تأكد من ربط الرد بالريل نفسه أيضًا
        'content' => $data['content'],
    ]);

    // 4. (اختياري) تحديث عداد التعليقات في الريل
    $comment->reel->increment('comments_count');

    return response()->json($reply->load('user:id,name,image'), 201);
}

public function toggleCommentLike(Request $request, ReelComment $comment)
{
    $user = $request->user();

    // ابحث عن إعجاب سابق
    $like = $comment->likes()->where('user_id', $user->id)->first();

    if ($like) {
        // إذا كان موجودًا، احذفه
        $like->delete();
        $isLiked = false;
        $message = 'Comment unliked.';
    } else {
        // إذا لم يكن موجودًا، أنشئه
        $comment->likes()->create(['user_id' => $user->id]);
        $isLiked = true;
        $message = 'Comment liked.';
    }

    return response()->json([
        'message' => $message,
        'is_liked' => $isLiked,
        'likes_count' => $comment->likes()->count(), // إرجاع العدد المحدث
    ]);
}

}