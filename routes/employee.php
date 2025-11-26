
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EcommerceController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\BusinessSetupController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PromotionalBannerController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\WithdrawMethodController;
use App\Http\Controllers\Admin\PushNotificationController;
use App\Http\Controllers\OpenAiController;

Route::group(['prefix' => '{language}','middleware' => ['auth:employee', 'setLanguage']], function () {
    Route::group(['prefix' => 'employee', 'as' => 'employee.'], function () {
        Route::post('filemanager/upload/{courseResource?}', [FileManagerController::class, 'store'])->name('file-manager.upload')->withoutMiddleware(VerifyCsrfToken::class);
            Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
                Route::get('/', [DashboardController::class, 'index'])->name('index');
            });
            Route::group(['prefix' => 'course', 'as' => 'course.', 'middleware' => 'can:manage course'], function () {
                Route::get('list', [CourseController::class, 'index'])->name('course_list');
                Route::get('remove-course', [CourseController::class, 'deleteCourse'])->name('remove_course');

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
                Route::resource('assignment', AssignmentController::class);

                //Quiz
                Route::resource('quiz', QuizController::class);

                //Lesson
                Route::resource('lesson', LessonController::class);

                Route::post('section/store/{course}', [CourseController::class, 'storeSection'])->name('store-section');
                Route::post('lecture/store/{course}/{section}', [LessonController::class, 'store'])->name('store-lecture');
                Route::post('assignment/store/{course}/{section}', [AssignmentController::class, 'store'])->name('store-assignment');
                Route::post('quiz/store/{course}/{section}', [QuizController::class, 'store'])->name('store-quiz');
                Route::post('quiz-question/store/{quiz}', [QuizController::class, 'storeQuestion'])->name('store-quiz-question');
                Route::delete('quiz-question/{quizQuestion}', [QuizController::class, 'destroyQuestion'])->name('delete-quiz-question');

                Route::get('get-sub-categories/{category_id}', [CategoryController::class, 'getSubCategories'])->name('get-sub-categories');
                Route::get('details', [EcommerceController::class, 'productDetail'])->name('course_details');
                Route::post('category', [CategoryController::class, 'storeCourseCategory']);
                Route::put('category/{category}', [CategoryController::class, 'updateCourseCategory'])->name('edit-category');
                Route::delete('category/{category}', [CategoryController::class, 'destroy'])->name('destroy-category');
                Route::get('category', [CategoryController::class, 'courseCategory'])->name('course_category');
                Route::get('category/create/{position?}', [CategoryController::class, 'createCategory'])->name('course_category.crate');
                Route::get('category-details/{category}', [CategoryController::class, 'getCategory'])->name('category-details');
                Route::get('sub-category', [CategoryController::class, 'courseSubCategory'])->name('course_sub_category');
                Route::get('category-{data}-update/{category}', [CategoryController::class, 'updateCourseCategorySettings'])->name('course-category-settings');
                Route::get('cart', [EcommerceController::class, 'cart'])->name('cart');
                Route::get('orders', [EcommerceController::class, 'orders'])->name('orders');
                Route::get('sellers', [EcommerceController::class, 'sellers'])->name('sellers');
                Route::get('invoice', [EcommerceController::class, 'invoice'])->name('invoice');
            });

            Route::group(['prefix' => 'enroll', 'as' => 'enroll.', 'middleware' => 'can:manage enrollments'], function () {
                Route::get('enroll-list', [EnrollController::class, 'index'])->name('enroll_list');
                Route::get('enroll-details/{enrollment}', [EnrollController::class, 'details'])->name('enroll_details');
            });


            Route::group(['prefix' => 'student', 'as' => 'student.', 'middleware' => 'can:manage student'], function () {
                Route::get('student-list', [StudentController::class, 'index'])->name('student_list');
                Route::get('get-student/{id}', [StudentController::class, 'getStudent'])->name('get_student');
                Route::put('update-student/{id}', [StudentController::class, 'updateStudent'])->name('update_student');
                Route::get('add-new-student', [StudentController::class, 'details'])->name('add_new_student');
                Route::post('store', [StudentController::class, 'store'])->name('store')->withoutMiddleware(VerifyCsrfToken::class);
                Route::get('student-details/{student}', [StudentController::class, 'details'])->name('student_details');
                Route::delete('destroy/{student}', [StudentController::class, 'destroy'])->name('destroy');
            });


            Route::group(['prefix' => 'instructor', 'as' => 'admin.instructor.', 'middleware' => 'can:manage instructor'], function () {
                Route::get('instructor-list', [InstructorController::class, 'index'])->name('instructor_list');
                Route::get('add-new-instructor', [InstructorController::class, 'addNewInstructor'])->name('add_new_instructor');
                Route::get('edit-instructor/{instructor}', [InstructorController::class, 'editInstructor'])->name('edit_instructor');
                Route::get('update-status/{instructor}', [InstructorController::class, 'updateStatus'])->name('update.status');
                Route::post('update-instructor/{instructor}', [InstructorController::class, 'updateInstructor'])->name('update_instructor')->withoutMiddleware(VerifyCsrfToken::class);
                Route::post('instructor', [InstructorController::class, 'instructorStore'])->name('store-admin')->withoutMiddleware(VerifyCsrfToken::class);
                Route::delete('instructor/{instructor}', [InstructorController::class, 'instructorDestroy'])->name('instructor_delete');
                Route::get('{instructor}/instructor-details/{tab?}', [InstructorController::class, 'instructorDetails'])->name('instructor_details');
                Route::get('withdraw-requests', [InstructorController::class, 'withdrawRequests'])->name('withdraw_requests');
                Route::get('withdraw-requests/{id}', [InstructorController::class, 'withdrawRequestDetails'])->name('withdraw_requests.details');
                Route::post('withdraw-requests/approve/{id}', [InstructorController::class, 'withdrawRequestApprove'])->name('withdraw_requests.approve');
                Route::delete('withdraw-requests/{id}', [InstructorController::class, 'withdrawRequestReject'])->name('withdraw_requests.reject');
                Route::get('withdraw-methods/status/{withdraw_method}', [WithdrawMethodController::class, 'updateStatus'])->name('withdraw-method.status');
                Route::get('withdraw-methods/default/{withdraw_method}', [WithdrawMethodController::class, 'updateDefaultStatus'])->name('withdraw-method.default');
                Route::resource('withdraw-methods', WithdrawMethodController::class);
            });

            Route::get('promotional-banner/update-status/{promotionalBanner}', [PromotionalBannerController::class, 'updateStatus'])->name('promotional-banner.status')->middleware('can:manage promotional_banner');
            Route::resource('promotional-banner', PromotionalBannerController::class)->middleware('can:manage promotional_banner');

            Route::get('promotional-banner/update-status/{promotionalBanner}', [PromotionalBannerController::class, 'updateStatus'])->name('promotional-banner.status')->middleware('can:manage promotional_banner');
            Route::resource('push-notification', PushNotificationController::class);


            Route::get('discount-list', [PromotionController::class, 'discountList'])->name('discount_list')->middleware('can:manage promotional_discount');
            Route::get('add-new-discount', [PromotionController::class, 'addDiscount'])->name('add_new_discount')->middleware('can:manage promotional_discount');
            Route::post('store-discount', [PromotionController::class, 'storeDiscount'])->name('store.discount')->middleware('can:manage promotional_discount');
            Route::get('discount/update-status/{promotionalDiscount}', [PromotionController::class, 'updateStatus'])->name('discount.update.status')->middleware('can:manage promotional_discount');
            Route::delete('discount/{promotionalDiscount}', [PromotionController::class, 'destroy'])->name('discount.destroy')->middleware('can:manage promotional_discount');

            Route::get('coupon-list', [PromotionController::class, 'couponList'])->name('coupon_list')->middleware('can:manage promotional_discount');
            Route::get('coupon/{promotionalDiscount}', [PromotionController::class, 'editDiscount'])->name('coupon_edit')->middleware('can:manage promotional_discount');
            Route::put('coupon/{promotionalDiscount}', [PromotionController::class, 'updateDiscount'])->middleware('can:manage promotional_discount');
            Route::get('add-new-coupon/{type?}', [PromotionController::class, 'addDiscount'])->name('add_new_coupon')->middleware('can:manage promotional_discount');

            Route::group(['prefix' => 'employee', 'middleware' => 'can:manage employee'], function () {
                Route::get('list', [EmployeeController::class, 'index'])->name('employee_list');
                Route::resource('role', RoleController::class);
            });
            Route::resource('employee', EmployeeController::class)->middleware('can:manage employee');


            Route::get('transactions', [EmployeeController::class, 'index'])->name('transactions');
            Route::get('configuration/certificate-edit', [ConfigurationController::class, 'editCertificate'])->name('certificate.edit');
            Route::post('configuration/certificate-update', [ConfigurationController::class, 'updateCertificate'])->name('certificate.update');
            Route::get('configuration/{tab?}', [ConfigurationController::class, 'index'])->name('configuration');
            Route::post('configuration/{tab}/{type}', [ConfigurationController::class, 'update'])->name('configuration.update');

            Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
                Route::get('transaction/{type?}', [ReportController::class, 'index'])->name('transaction');
                Route::get('business', [ReportController::class, 'earningReport'])->name('business');
                Route::get('enrolment', [ReportController::class, 'enrolmentReport'])->name('enrolment');
                Route::get('instructor', [ReportController::class, 'instructorReport'])->name('instructor');
                Route::get('analytics', [ReportController::class, 'withdrawMethods'])->name('analytics');
            });

            Route::get('business-settings', [BusinessSetupController::class, 'index'])->name('business_settings')->middleware('can:manage system_settings');
            Route::post('business-settings-update', [BusinessSetupController::class, 'update'])->name('business_settings.update')->middleware('can:manage system_settings');
            Route::get('business-settings-update-toggle/{settings_type}/{key}/{value}', [BusinessSetupController::class, 'updateToggleSettings'])->name('business_settings.toggle.update')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-index', [PageController::class, 'landing_page_settings_index'])->name('landing_page_settings.index')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-top-section-idx', [PageController::class, 'landing_page_settings_top_section_idx'])->name('landing_page_settings.topsection.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-get-help-idx', [PageController::class, 'landing_page_settings_get_help_idx'])->name('landing_page_settings.gethelp.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-register-idx', [PageController::class, 'landing_page_settings_register_idx'])->name('landing_page_settings.register.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-happy-student-idx', [PageController::class, 'landing_page_settings_happy_student_idx'])->name('landing_page_settings.happy_student.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-course-quality-idx', [PageController::class, 'landing_page_settings_course_quality_idx'])->name('landing_page_settings.course_quality.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-best-instructor-idx', [PageController::class, 'landing_page_settings_best_instructor_idx'])->name('landing_page_settings.best_instructor.idx')->middleware('can:manage system_settings');
            Route::get('landing-page-settings', [PageController::class, 'landing_page_settings'])->name('landing_page_settings')->middleware('can:manage system_settings');
            Route::post('landing-page-top-section', [PageController::class, 'landing_page_top_section_store'])->name('landing_page_top_section.store')->middleware('can:manage system_settings');
            Route::post('landing-page-support-section', [PageController::class, 'landing_page_support_section_store'])->name('landing_page_support_section.store')->middleware('can:manage system_settings');
            Route::post('landing-page-register-section', [PageController::class, 'landing_page_register_store'])->name('landing_page_register_section.store')->middleware('can:manage system_settings');
            Route::post('landing-page-settings', [PageController::class, 'landing_page_store'])->name('landing_page_settings.store')->middleware('can:manage system_settings');
            // get landing page settings data as json format
            Route::post('landing-page-course-quality-section', [PageController::class, 'landing_page_course_quality_section_store'])->name('landing_page_course_quality_section.store')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-course-quality-json', [PageController::class, 'landing_page_course_quality_json'])->name('landing_page_course_quality.json')->middleware('can:manage system_settings');
            Route::post('landing-page-happy-student-section', [PageController::class, 'landing_page_happy_student_store'])->name('landing_page_happy_student_section.store')->middleware('can:manage system_settings');
            Route::get('landing-page-settings-happy-student-json', [PageController::class, 'landing_page_settings_happy_student_json'])->name('landing_page_settings_happy_student.json')->middleware('can:manage system_settings');

            Route::delete('landing-page-settings-configue-value-delete', [PageController::class, 'landing_page_config_value_delete'])->name('landing_page_configue_value.delete')->middleware('can:manage system_settings');
            Route::post('landing-page-instructor-section', [PageController::class, 'landing_page_instructor_store'])->name('landing_page_instructor_section.store')->middleware('can:manage system_settings');
            Route::get('landing-page-instructor-json', [PageController::class, 'landing_page_settings_best_instructor_json'])->name('landing_page_instructor.json')->middleware('can:manage system_settings');


            Route::get('page-settings/{page}', [PageController::class, 'index'])->name('admin.page_settings')->middleware('can:manage system_settings');
            Route::post('page-settings/{page}', [PageController::class, 'store'])->middleware('can:manage system_settings');

            Route::get('media-library/{directory?}', [FileManagerController::class, 'index'])->name('media_library')->middleware('can:manage system_settings');
            Route::get('media-library/download/{filePath}', [FileManagerController::class, 'download'])->name('media_library.download')->middleware('can:manage system_settings');
            Route::get('database-backup', [EmployeeController::class, 'index'])->name('database_backup')->middleware('can:manage system_settings');
            Route::get('profile-setup', [AdminProfileController::class, 'index'])->name('profile_setup');
            Route::put('update_profile', [AdminProfileController::class, 'updateProfile'])->name('update_profile')->withoutMiddleware(VerifyCsrfToken::class);;
            Route::put('profile-setup', [AdminProfileController::class, 'updatePassword'])->name('profile_update_password');

            //ai assistant
            Route::post('generated-ai-content', [OpenAiController::class, 'generateContent'])->name('ai.content');
            Route::get('ai-assistant', [OpenAiController::class, 'index'])->name('ai.assistant');


        
    });
});
