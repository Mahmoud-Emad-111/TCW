<?php

use App\Http\Controllers\Instructor\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Instructor\FileManagerController;
use App\Http\Controllers\Instructor\QuizController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\EnrollController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\DashboardController;
use App\Http\Controllers\Instructor\AssignmentController;
use App\Http\Controllers\Instructor\ConversationController;
use App\Http\Controllers\Instructor\InstructorController;
use App\Http\Controllers\Instructor\WithdrawRequestController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Instructor\MeetingController;
use App\Http\Controllers\Instructor\StudentController;
use App\Http\Controllers\OpenAiController;
use App\Http\Controllers\Instructor\TcwMediaController;
use App\Http\Controllers\Instructor\MasterMindController;


Route::group(['prefix' => '{language}','middleware' => ['auth:instructor', 'setLanguage']], function () {
    Route::group(['prefix' => 'instructor', 'as' => 'instructor.'], function () {
        Route::post('filemanager/upload/{courseResource?}', [FileManagerController::class, 'store'])->name('file-manager.upload')->withoutMiddleware(VerifyCsrfToken::class);
        Route::post('filemanager/store-link/{courseResource?}', [FileManagerController::class, 'store_link'])->name('file-manager.store_link')->withoutMiddleware(VerifyCsrfToken::class);
        Route::get('filemanager/download/{path}', [FileManagerController::class, 'download'])->name('file-manager.download')->withoutMiddleware(VerifyCsrfToken::class);

            Route::post('update-fcm-token', [ConversationController::class, 'updateFirebaseToken'])->name('update-fcm-token');
            Route::get('check-new-message', [ConversationController::class, 'checkNewMessage'])->name('check-new-message');
            Route::resource('conversation', ConversationController::class);

            Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
                Route::get('/', [DashboardController::class, 'index'])->name('index');
            });


    Route::group(['prefix' => 'tcw-media'], function () {
        // =======================================================
        // ==============  تم تغيير اسم المسار هنا  ==============
        // =======================================================
        Route::get('/', [TcwMediaController::class, 'index'])->name('tcw-media.index'); // <-- اسم فريد ومباشر
        Route::get('/create', [TcwMediaController::class, 'create'])->name('tcw-media.create');
        Route::post('/', [TcwMediaController::class, 'store'])->name('tcw-media.store');
          Route::post('reels/{reel}/toggle-like', [TcwMediaController::class, 'toggleLike'])->name('reels.toggleLike');
    Route::get('reels/{reel}/comments', [TcwMediaController::class, 'getComments'])->name('reels.getComments');
    Route::post('reels/{reel}/comments', [TcwMediaController::class, 'addComment'])->name('reels.addComment');
    });
    
      Route::get('conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('conversations/{conversation}/messages', [ConversationController::class, 'storeMessage'])->name('conversations.storeMessage');
    
    
    Route::group(['prefix' => 'master-mind', 'as' => 'master-mind.'], function () {
    Route::get('/', [MasterMindController::class, 'index'])->name('index');
    Route::get('/{masterMind}', [MasterMindController::class, 'show'])->name('show');
    Route::post('/{masterMind}/messages', [MasterMindController::class, 'storeMessage'])->name('storeMessage');
});
    
            Route::get('/account-info/{tab?}', [InstructorController::class, 'instructorDetails'])->name('instructor_details');

            Route::group(['prefix' => 'course', 'as' => 'course.', 'middleware' => 'can:manage course'], function () {
                Route::get('remove-course', [CourseController::class, 'deleteCourse'])->name('remove_course');
  Route::get('list', [CourseController::class, 'index'])->name('course_list');
    Route::get('{course}/show', [CourseController::class, 'show'])->name('course_show');
                Route::get('get-sub-categories/{category_id}', [CategoryController::class, 'getSubCategories'])->name('get-sub-categories');


                Route::get('create-step-1/{course?}', [CourseController::class, 'create'])->name('add_course');
                Route::post('create-step-1/{course?}', [CourseController::class, 'submit_step_one']);
                Route::get('create-step-2/{course}', [CourseController::class, 'create_step_two'])->name('add_course.two');
                Route::post('create-step-2/{course}', [CourseController::class, 'submit_step_two']);
                Route::get('create-step-3/{course}', [CourseController::class, 'create_step_three'])->name('add_course.three');
                Route::post('create-step-3/{course}', [CourseController::class, 'submit_step_three']);
                Route::get('create-step-4/{course}', [CourseController::class, 'create_step_four'])->name('add_course.four');
                Route::get('create-step-5/{course}', [CourseController::class, 'create_step_five'])->name('add_course.five');
                Route::post('create-step-5/{course}', [CourseController::class, 'submit_step_five']);
                Route::get('create-step-6/{course}', [CourseController::class, 'create_step_six'])->name('add_course.six');
                Route::post('create-step-6/{course}', [CourseController::class, 'submit_step_six']);
                Route::get('update/{data}/{course}', [CourseController::class, 'updateCourseSettings'])->name('course-settings');

                //Assignment
                Route::get('assignment/{assignment}/update-status', [AssignmentController::class, 'updateStatus'])->name('assignment.update_status');
                Route::get('assignment/{assignment}/details', [AssignmentController::class, 'details'])->name('assignment.details');
                Route::get('assignment/{assignment}/{student_id}/{status}', [AssignmentController::class, 'updateSubmissionStatus'])->name('assignment.update-submission-status');
                Route::resource('assignment', AssignmentController::class);

                //Quiz
                Route::get('quiz/{quiz}/update-status', [QuizController::class, 'updateStatus'])->name('quiz.update_status');
                Route::get('quiz/{quiz}/details', [QuizController::class, 'details'])->name('quiz.details');
                Route::resource('quiz', QuizController::class);

                //Meeting
                Route::get('meeting', [MeetingController::class, 'index'])->name('meeting');
                Route::get('show-meeting', [MeetingController::class, 'showMeeting'])->name('show_meeting');

                // update meeting status
                Route::post('update-meeting-{id}', [MeetingController::class, 'update'])->name('meeting.update_meeting');

                //Lesson
                Route::resource('lesson', LessonController::class);

                Route::post('section/store/{course}', [CourseController::class, 'storeSection'])->name('store-section');
                Route::post('lecture/store/{course}/{section}', [LessonController::class, 'store'])->name('store-lecture');
                Route::post('assignment/store/{course}/{section}', [AssignmentController::class, 'store'])->name('store-assignment');
                Route::post('quiz/store/{course}/{section}', [QuizController::class, 'store'])->name('store-quiz');
                Route::post('quiz-question/store/{quiz}', [QuizController::class, 'storeQuestion'])->name('store-quiz-question');
                Route::delete('quiz-question/{quizQuestion}', [QuizController::class, 'destroyQuestion'])->name('delete-quiz-question');
            });

            Route::group(['prefix' => 'enroll', 'as' => 'enroll.', 'middleware' => 'can:manage enrollments'], function () {
                Route::get('enroll-list', [EnrollController::class, 'index'])->name('enroll_list');
                Route::get('enroll-details/{enrollment}', [EnrollController::class, 'details'])->name('enroll_details');
            });


            Route::group(['prefix' => 'student', 'as' => 'student.'], function () {
    Route::get('student-list', [StudentController::class, 'index'])->name('student_list');
                // Route::get('add-new-student', [StudentController::class, 'details'])->name('add_new_student');
                // Route::post('store', [StudentController::class, 'store'])->name('store')->withoutMiddleware(VerifyCsrfToken::class);
                // Route::get('student-details', [StudentController::class, 'details'])->name('student_details');
                // Route::delete('destroy', [StudentController::class, 'destory'])->name('destroy');
            });

            // Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
            //     Route::get('transaction', [ReportController::class, 'index'])->name('transaction');
            //     Route::get('business', [ReportController::class, 'earningReport'])->name('business');
            //     Route::get('enrolment', [ReportController::class, 'enrolmentReport'])->name('enrolment');
            //     Route::get('instructor', [ReportController::class, 'instructorReport'])->name('instructor');
            //     Route::get('analytics', [ReportController::class, 'withdrawMethods'])->name('analytics');
            // });

            Route::get('withdraw-requests', [WithdrawRequestController::class, 'index'])->name('withdraw_requests');
            Route::post('withdraw-requests', [WithdrawRequestController::class, 'store']);

            Route::get('profile-setup', [ProfileController::class, 'index'])->name('profile_setup');
            Route::put('update_profile', [ProfileController::class, 'updateProfile'])->name('update_profile')->withoutMiddleware(VerifyCsrfToken::class);
            Route::put('profile-setup', [ProfileController::class, 'updatePassword'])->name('profile_update_password');
            //ai assistant
            Route::post('generated-ai-content', [OpenAiController::class, 'generateContent'])->name('ai.content');
            Route::get('ai-assistant', [OpenAiController::class, 'index'])->name('ai.assistant');
    });
});
