<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * عرض قائمة رغبات الطالب الحالي.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // جلب معرفات الكورسات من قائمة الرغبات
        $courseIds = $user->wishlistItems()->pluck('course_id');

        // جلب تفاصيل هذه الكورسات
        $courses = Course::whereIn('id', $courseIds)
            ->with(['instructor:id,name', 'seat']) // تحميل البيانات المرتبطة بكفاءة
            ->paginate($request->query('limit', 10));

        return CourseResource::collection($courses);
    }

    /**
     * إضافة أو إزالة كورس من قائمة الرغبات.
     */
    public function toggle(Request $request, Course $course)
    {
        $user = $request->user();
        
        // ابحث عن السجل في قائمة الرغبات
        $wishlistItem = Wishlist::where('user_id', $user->id)
                                ->where('course_id', $course->id)
                                ->first();
        
        $isWishlisted = false;
        
        if ($wishlistItem) {
            // الكورس موجود، قم بإزالته
            $wishlistItem->delete();
            $message = 'Course removed from wishlist.';
        } else {
            // الكورس غير موجود، قم بإضافته
            Wishlist::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
            ]);
            $message = 'Course added to wishlist.';
            $isWishlisted = true;
        }

        return response()->json([
            'message' => $message,
            'is_wishlisted' => $isWishlisted
        ]);
    }

    /**
     * التحقق مما إذا كان كورس معين موجود في قائمة الرغبات.
     * مفيد لصفحة تفاصيل الكورس لعرض أيقونة القلب (مملوءة أو فارغة).
     */
    public function check(Request $request, Course $course)
    {
        $user = $request->user();
        
        $isWishlisted = Wishlist::where('user_id', $user->id)
                                ->where('course_id', $course->id)
                                ->exists();

        return response()->json(['is_wishlisted' => $isWishlisted]);
    }
}