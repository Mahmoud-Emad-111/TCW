<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReelHistoryController extends Controller
{
    /**
     * عرض سجل مشاهدة الـ Reels للطالب الحالي، مصنفة حسب التاريخ.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $history = $user->reelViewHistory()
            ->with(['reel' => function ($query) {
                // تحميل الريل مع بيانات المستخدم الذي نشره
                $query->with('user:id,name,image')->select('id', 'user_id', 'video_path', 'caption');
            }])
            ->select('id', 'reel_id', 'updated_at') // حدد الأعمدة المطلوبة
            ->latest('updated_at') // الترتيب حسب آخر مشاهدة
            ->paginate($request->query('limit', 20));

        // إعادة هيكلة البيانات لتصنيفها حسب الأيام
        $groupedHistory = $history->getCollection()->groupBy(function ($item) {
            // التصنيف بناءً على التاريخ (مثال: '2023-10-27')
            return $item->updated_at->toDateString();
        });

        // تحويل المجموعة إلى مصفوفة بالصيغة المطلوبة
        $formattedHistory = [];
        foreach ($groupedHistory as $date => $items) {
            $formattedHistory[] = [
                'date' => $date,
                'reels' => $items->pluck('reel')->filter() // .filter() لإزالة أي قيم null
            ];
        }

        // إرجاع الرد مع الحفاظ على معلومات الـ pagination
        return response()->json([
            'current_page' => $history->currentPage(),
            'data' => $formattedHistory,
            'first_page_url' => $history->url(1),
            'from' => $history->firstItem(),
            'last_page' => $history->lastPage(),
            'last_page_url' => $history->url($history->lastPage()),
            'next_page_url' => $history->nextPageUrl(),
            'path' => $history->path(),
            'per_page' => $history->perPage(),
            'prev_page_url' => $history->previousPageUrl(),
            'to' => $history->lastItem(),
            'total' => $history->total(),
        ]);
    }
}