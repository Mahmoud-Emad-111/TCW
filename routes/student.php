<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\ProgrammeController; // أضف هذا
use App\Http\Controllers\Student\TaskController; // أضف هذا
use App\Http\Controllers\Student\MasterMindController;
use App\Http\Controllers\Student\ConversationController; // أضف هذا
use App\Http\Controllers\Student\EventController; // أضف هذا
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\TcwMediaController;
use App\Http\Controllers\Student\PaymentController;

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
|
| Here is where you can register student routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" and "auth" middleware group.
|
*/

// All routes in this file will automatically have the '{language}' prefix
// and the 'auth' and 'setLanguage' middleware applied by the RouteServiceProvider.
// They will also have the 'student.' name prefix and '/student' URL prefix.

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/my-programmes', [ProgrammeController::class, 'index'])->name('programmes.index'); // <-- أضف هذا السطر
Route::get('/my-programmes/{course}', [ProgrammeController::class, 'show'])->name('programmes.show'); 
Route::get('/my-programmes/{course}/view', [ProgrammeController::class, 'viewMore'])->name('programmes.viewMore');

Route::get('/my-tasks', [TaskController::class, 'index'])->name('tasks.index');

Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');


Route::group(['prefix' => 'master-mind', 'as' => 'master-mind.'], function () {
    Route::get('/', [MasterMindController::class, 'index'])->name('index');
    Route::get('/{masterMind}', [MasterMindController::class, 'show'])->name('show');
});

Route::group(['prefix' => 'messages', 'as' => 'messages.'], function () {
    Route::get('/', [ConversationController::class, 'index'])->name('index');
    Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
    Route::post('/{conversation}/reply', [ConversationController::class, 'storeMessage'])->name('storeMessage');
});
Route::get('/events', [EventController::class, 'index'])->name('events.index'); // <-- أضف هذا السطر
Route::get('/get-notifications', [NotificationController::class, 'getNotifications'])->name('notifications.get');
Route::group(['prefix' => 'tcw-media', 'as' => 'tcw-media.'], function () {
    Route::get('/', [TcwMediaController::class, 'index'])->name('index');
    Route::get('/create', [TcwMediaController::class, 'create'])->name('create');
    Route::post('/', [TcwMediaController::class, 'store'])->name('store');
    // Add routes for likes/comments if students can interact
    Route::post('/reels/{reel}/toggle-like', [TcwMediaController::class, 'toggleLike'])->name('reels.toggleLike');
    Route::get('/reels/{reel}/comments', [TcwMediaController::class, 'getComments'])->name('reels.getComments');
    Route::post('/reels/{reel}/comments', [TcwMediaController::class, 'addComment'])->name('reels.addComment');
});


// You can add other student-specific routes here in the future
// For example:
// Route::get('/my-courses', [MyCoursesController::class, 'index'])->name('my-courses');
// Route::get('/profile', [StudentProfileController::class, 'index'])->name('profile'); 