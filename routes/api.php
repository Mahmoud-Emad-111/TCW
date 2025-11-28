<?php

use App\Http\Controllers\Api\Auth\InstructorAuthController;
use App\Http\Controllers\Api\Auth\SocialAuthController;
use App\Http\Controllers\Api\Auth\StudentAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ConfigurationController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\Instructor\AssignmentController as InstructorAssignmentController;
use App\Http\Controllers\Api\Instructor\ConfigController;
use App\Http\Controllers\Api\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Api\Instructor\EnrollController as InstructorEnrollController;
use App\Http\Controllers\Api\Instructor\ProfileController;
use App\Http\Controllers\Api\Instructor\QuizController as InstructorQuizController;
use App\Http\Controllers\Api\Instructor\ReportController;
use App\Http\Controllers\Api\Instructor\StudentController;
use App\Http\Controllers\Api\Instructor\WithdrawController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\PromotionalBannerController;
use App\Http\Controllers\Api\Student\EnrollController;
use App\Http\Controllers\Api\PromotionalDiscountController;
use App\Http\Controllers\Api\Student\AssignmentController;
use App\Http\Controllers\Api\Student\CartController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\Instructor\WithdrawMethodDataController;
use App\Http\Controllers\Api\PushNotificationController;
use App\Http\Controllers\Api\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Api\Student\LessonController;
use App\Http\Controllers\Api\Student\QuizController;
use App\Http\Controllers\Api\Student\UserController;
use App\Http\Controllers\MeetingController;
use App\Models\Assignment;
use App\Http\Controllers\Api\ReelController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MeetingInteractionController;
use App\Http\Controllers\Api\User\ComplaintController;
use App\Http\Controllers\Api\Student\PointsController;
use App\Http\Controllers\Api\MasterMindController;
use App\Http\Controllers\Api\Auth\ReactivationController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('auth/account/reactivate', [ReactivationController::class, 'reactivate']);

Route::prefix('auth')->group(function () {
    Route::post('social-login', [SocialAuthController::class, 'login']);

    Route::prefix('student')->group(function () {
        Route::post('login', [StudentAuthController::class, 'login']);
        Route::post('register', [StudentAuthController::class, 'register']);
        Route::get('logout', [StudentAuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::post('forget-password', [StudentAuthController::class, 'forgetPassword']);
        Route::post('verify-token', [StudentAuthController::class, 'verifyToken']);
        Route::post('reset-password', [StudentAuthController::class, 'updatePassord']);
    });
    Route::prefix('instructor')->group(function () {
        Route::post('login', [InstructorAuthController::class, 'login']);
        Route::post('register', [InstructorAuthController::class, 'register']);
        Route::get('logout', [InstructorAuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::post('forget-password', [InstructorAuthController::class, 'forgetPassword']);
        Route::post('verify-token', [InstructorAuthController::class, 'verifyToken']);
        Route::post('reset-password', [InstructorAuthController::class, 'updatePassord']);
    });
});


// ==================Instructor routes are here=======================
Route::group(['prefix' => 'instructor', 'middleware' => 'auth:sanctum'], function () {

    Route::get('profile-info', [ProfileController::class, 'instructor_profile']);
    Route::put('profile-update/{id}', [ProfileController::class, 'update_profile']);
    Route::resource('assignment', InstructorAssignmentController::class);
    Route::post('assignment/status-change/{id}', [InstructorAssignmentController::class, 'status_change']);
    Route::resource('quiz', InstructorQuizController::class);
    Route::resource('student', StudentController::class);
    Route::get('withdraw-list', [WithdrawController::class, 'withdraw_list']);
    Route::get('withdraw-method-list', [WithdrawController::class, 'withdraw_method_list']);
    Route::post('withdraw-request', [WithdrawController::class, 'store']);
    Route::get('earning-report', [ReportController::class, 'earning_report']);
    Route::get('transaction-report', [ReportController::class, 'transaction_report']);
    Route::get('enrollment-report', [ReportController::class, 'enrollment_report']);
    Route::get('discount-report', [ReportController::class, 'discount_report']);
    Route::get('course-list', [InstructorCourseController::class, 'course_list']);
    Route::get('enrollment-list', [InstructorEnrollController::class, 'enrollment_list']);
    Route::get('enrollment-deltails/{id}', [InstructorEnrollController::class, 'enrollmenDetails']);
    Route::get('configurations', [ConfigController::class, 'configurations'])->withoutMiddleware('auth:sanctum');
    Route::get('business-summary', [ConfigController::class, 'business_summary']);

    //Conversation
    Route::resource('conversation', ConversationController::class);

    //Manage Withdraw Request Data
    Route::resource('withdraw-method-data', WithdrawMethodDataController::class);
});
// ================== End of Instructor routes =======================


Route::get('course-category', [CategoryController::class, 'index']);
Route::get('promotional-discount', [PromotionalDiscountController::class, 'index']);
Route::get('promotional-discount/validate-coupon', [PromotionalDiscountController::class, 'checkCouponValidity']);
Route::get('promotional-banner', [PromotionalBannerController::class, 'index']);
Route::get('cofigurations', [ConfigurationController::class, 'configurations']);
Route::get('cofigurations/pages', [ConfigurationController::class, 'pages']);

Route::group(['prefix' => 'course'], function () {
    Route::get('/', [CourseController::class, 'index']);
    Route::get('details/{course}', [CourseController::class, 'details']);
});

Route::get('instructor', [InstructorController::class, 'index']);
Route::get('instructor/{instructor}', [InstructorController::class, 'show']);
Route::get('push-notification', [PushNotificationController::class, 'getPushNotification']);


Route::get('course-category', [CategoryController::class, 'index']);
Route::get('promotional-discount', [PromotionalDiscountController::class, 'index']);
Route::get('promotional-discount/validate-coupon', [PromotionalDiscountController::class, 'checkCouponValidity']);
Route::get('promotional-banner', [PromotionalBannerController::class, 'index']);
Route::get('cofigurations', [ConfigurationController::class, 'configurations']);
Route::get('cofigurations/pages', [ConfigurationController::class, 'pages']);


Route::get('events', [App\Http\Controllers\Api\EventController::class, 'index']);
Route::get('events/{event}', [App\Http\Controllers\Api\EventController::class, 'details']);


Route::apiResource('reels', ReelController::class)->except(['update']);
Route::post('reels/{reel}', [ReelController::class, 'update']); // For form-data support

Route::middleware('auth:sanctum')->group(function () {
    Route::post('reels/{reel}/like', [ReelController::class, 'toggleLike']);
    Route::post('reels/{reel}/comments', [ReelController::class, 'addComment']);
    Route::get('reels/{reel}/comments', [ReelController::class, 'getComments']);
        Route::post('comments/{comment}/reply', [ReelController::class, 'addReply']);
            Route::post('comments/{comment}/like', [ReelController::class, 'toggleCommentLike']);


});
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::group(['prefix' => 'student'], function () {
        
        // ======== Reels History API Route ========
        Route::get('reels/history', [App\Http\Controllers\Api\Student\ReelHistoryController::class, 'index']);
        // =======================================

    });
});


Route::get('instructor', [InstructorController::class, 'index']);
Route::get('instructor/{instructor}', [InstructorController::class, 'show']);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::group(['prefix' => 'student'], function () {
        // Student Profile
        Route::get('profile', [UserController::class, 'index']);
        Route::post('activity/heartbeat', [App\Http\Controllers\Api\Student\ActivityController::class, 'heartbeat']);
        Route::post('firebase-token', [UserController::class, 'updateFirebaseToken']);
        Route::put('profile', [UserController::class, 'updateProfile']);
        Route::delete('profile', [UserController::class, 'destroyProfile']);
        Route::get('points/history', [PointsController::class, 'history']);
        Route::get('points/rules', [PointsController::class, 'rules']);

         Route::prefix('rewards')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\Student\RewardController::class, 'index']);
            Route::post('/redeem/{reward}', [App\Http\Controllers\Api\Student\RewardController::class, 'redeem']);
            Route::get('/my', [App\Http\Controllers\Api\Student\RewardController::class, 'myRewards']);
        });
        
                Route::post('profile/suspend', [UserController::class, 'suspendAccount']);


        //Cart
        Route::get('cart/apply-coupon', [CartController::class, 'applyCoupon']);
        Route::delete('cart/all', [CartController::class, 'destroyAll']);
        Route::resource('cart', CartController::class);

        //Lesson
        Route::get('lesson-resource/{course_id}', [LessonController::class, 'index']);

        //Assignment
        Route::resource('assignment', AssignmentController::class);

        //Quiz
        Route::resource('quiz', QuizController::class);
   
        //Enrollment
        Route::get('enrollment', [EnrollController::class, 'index']);
        Route::get('enrollment/{enrollment_id}', [EnrollController::class, 'details']);
        Route::post('enrollment', [EnrollController::class, 'store']);

        Route::group(['prefix' => 'course'], function () {
            Route::get('/', [StudentCourseController::class, 'index']);
            Route::get('class-room/{course}', [StudentCourseController::class, 'details']);
            Route::get('certificate/{course_id}', [StudentCourseController::class, 'downloadCertificate']);
            Route::post('last-viewed', [StudentCourseController::class, 'UpdateLastViewed']);
            Route::get('last-viewed', [StudentCourseController::class, 'getLastViewed']);
        });

        //Conversation
        Route::resource('conversation', ConversationController::class);
        // ======== Wishlist API Routes ========
        Route::prefix('wishlist')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\Student\WishlistController::class, 'index']);
            Route::post('/toggle/{course}', [App\Http\Controllers\Api\Student\WishlistController::class, 'toggle']);
            Route::get('/check/{course}', [App\Http\Controllers\Api\Student\WishlistController::class, 'check']);
        });
        // ===================================
    });
});

Route::middleware('auth:sanctum')->prefix('master-mind')->group(function () {
    Route::get('/groups', [MasterMindController::class, 'index']);
    Route::post('/groups/{group}/join', [MasterMindController::class, 'joinGroup']);
    Route::get('/groups/{group}', [MasterMindController::class, 'show']);
    Route::post('/groups/{group}/messages', [MasterMindController::class, 'sendMessage']);
});


Route::middleware('auth:sanctum')->group(function () {
    // Route for instructors to create a meeting
    Route::post('meetings', [MeetingController::class, 'store']); // Optional: Policy for authorization

    // Route for students to see their meetings
    Route::get('meetings', [MeetingController::class, 'index']);

    // Route to get a single meeting's details
    Route::get('meetings/{meeting}', [MeetingController::class, 'show']);

    // Route for students to comment on a meeting
    Route::post('meetings/{meeting}/comments', [MeetingController::class, 'storeComment']);
    
     Route::post('meetings/{meeting}/live-questions', [MeetingInteractionController::class, 'storeLiveQuestion']);
    Route::post('meetings/{meeting}/polls', [MeetingInteractionController::class, 'storePoll']);

    // Student routes
    Route::post('live-questions/{question}/answer', [MeetingInteractionController::class, 'submitAnswer']);
        Route::get('live-questions/{question}/answers', [MeetingInteractionController::class, 'getAnswers']);

    Route::post('polls/{poll}/vote', [MeetingInteractionController::class, 'submitVote']);
    
    
    
      Route::prefix('user/complaints')->group(function () {
        Route::get('/', [ComplaintController::class, 'index']);
        Route::post('/', [ComplaintController::class, 'store']);
        Route::get('/{complaint}', [ComplaintController::class, 'show']);
        // يمكنك إضافة route للرد من قبل المستخدم هنا إذا أردت
    });
    
    
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('push-notification/send', [PushNotificationController::class, 'send']);
