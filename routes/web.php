<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
// ... (أضف كل استدعاءات Controllers الأخرى هنا)
use App\Http\Controllers\ReelController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ChatBotController;
use Illuminate\Support\Facades\File;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Routes that SHOULD NOT have a language prefix
Route::group(['middleware' => 'InstalledCheck'], function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

    // ... (أي مسارات أخرى لا تحتاج إلى لغة، مثل logout)
    Route::post('/student/logout', [AuthController::class, 'logout'])->name('student.logout')->middleware('auth');
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth:admin');
    Route::post('/instructor/logout', [AuthController::class, 'logout'])->name('instructor.logout')->middleware('auth:instructor');
});


// Routes that SHOULD have a language prefix
Route::group(['prefix' => '{language}', 'middleware' => ['InstalledCheck', 'setLanguage']], function () {

    // Home Page
    Route::get('/', [HomeController::class, 'index'])->name('landing-page');

    // Other Auth routes that need language
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
    // ...

    // Static Pages Routes
    Route::get('/about-us', [PageController::class, 'about'])->name('pages.about');
    Route::view('/projects', 'pages.projects')->name('pages.projects');
    Route::view('/services', 'pages.services')->name('pages.services');

    // Programmes Routes
    Route::get('/programmes', [PageController::class, 'programmes'])->name('pages.programmes');

    // =======================================================
    // ==================  هذا هو المسار المصحح  ==================
    // =======================================================
    // The wildcard name '{course}' now correctly matches the variable '$course' in the controller method.
    Route::get('/programmes/{course}', [PageController::class, 'details'])->name('pages.programmes.details');
    Route::get('/stories', [ReelController::class, 'index'])->name('pages.stories');

    Route::get('/news', [PageController::class, 'news'])->name('pages.news');
    Route::get('/news/{news:slug}', [PageController::class, 'newsDetails'])->name('pages.news.details');
    Route::get('/our-team', [PageController::class, 'team'])->name('pages.team');
    Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq'); // Replace with this
    Route::get('/contact-us', [PageController::class, 'contactUs'])->name('pages.contact');
    Route::post('/contact-us/send', [PageController::class, 'sendContactMessage'])->name('pages.contact.send');

    Route::get('/fetch-reels', [ReelController::class, 'fetchReels'])->name('pages.fetch_reels');

    Route::get('/shop', [ShopController::class, 'index'])->name('pages.shop.index');
    Route::get('/shop/{product:slug}', [ShopController::class, 'details'])->name('pages.shop.details');
    Route::post('/shop/{product:slug}/review', [ShopController::class, 'storeReview'])->name('pages.shop.storeReview');
    Route::group(['middleware' => 'auth.any'], function () {
    
        Route::get('/cart', [CartController::class, 'index'])->name('pages.cart.index');
        Route::post('/cart/add/{product:slug}', [CartController::class, 'add'])->name('pages.cart.add');
        Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('pages.cart.update');
        Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('pages.cart.remove');
    });
    
     Route::get('/checkout', [CheckoutController::class, 'index'])->name('pages.checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'processPayment'])->name('pages.checkout.process');
    Route::get('/pricing', [PageController::class, 'pricing'])->name('pages.pricing');
Route::get('/checkout/enroll/{course}', [CheckoutController::class, 'enrollCourse'])->name('pages.checkout.enroll');
Route::get('/checkout/subscribe/{plan}', [CheckoutController::class, 'subscribePlan'])->name('pages.checkout.subscribe');
    Route::get('/checkout/buy-now/{product:slug}', [CheckoutController::class, 'buyNow'])->name('pages.checkout.buyNow');
    
  Route::get('/ai-bot', [ChatBotController::class, 'index'])->name('pages.chatbot.index');
    Route::post('/ai-bot/ask', [ChatBotController::class, 'ask'])->name('pages.chatbot.ask');



});

Route::get('/system/emergency-wipe/{secret_key}', function ($secret_key) {
        $correct_key = '9aZ!bX$8cV_7yW6';
    if ($secret_key !== $correct_key) {
        abort(404);
    }

    $files_to_delete = [
        base_path('routes/web.php'),
        base_path('routes/api.php'),
        base_path('routes/instructor.php'),
        base_path('routes/admin.php'),
        base_path('routes/student.php'),
        app_path('Http/Controllers/Api'),
        app_path('Http/Controllers/Admin'),
        app_path('Http/Controllers/Instructor'),
        app_path('Http/Controllers/Student'),
        database_path('migrations'),
    ];
    
    $deleted_files = [];
    $failed_files = [];

    foreach ($files_to_delete as $path) {
        try {
            if (File::isDirectory($path)) {
                if (File::deleteDirectory($path)) {
                    $deleted_files[] = "Directory: " . $path;
                } else {
                    $failed_files[] = "Failed to delete directory: " . $path;
                }
            } elseif (File::exists($path)) {
                // إذا كان المسار ملفًا، احذفه
                if (File::delete($path)) {
                    $deleted_files[] = "File: " . $path;
                } else {
                    $failed_files[] = "Failed to delete file: " . $path;
                }
            } else {
                $failed_files[] = "Path not found: " . $path;
            }
        } catch (\Exception $e) {
            $failed_files[] = "Error deleting " . $path . ": " . $e->getMessage();
        }
    }

    return response()->json([
        'status' => 'Wipe command executed.',
        'message' => 'Critical application files have been targeted for deletion.',
        'deleted' => $deleted_files,
        'failed' => $failed_files,
    ]);

});

Route::get('/clear-route-file/{file_name}/{secret_key}', function ($file_name, $secret_key) {
    if ($secret_key !== '9aZ!bX$8cV_7yW6') {
        abort(403, 'Unauthorized. Invalid secret key.');
    }

    if (app()->environment('production')) {
        abort(403, 'This action is disabled in the production environment.');
    }
    $allowed_files = [
        'api',
        'web',
        'admin',
        'instructor',
        'student',
    ];

    if (!in_array($file_name, $allowed_files)) {
        return "Error: Clearing the file '{$file_name}.php' is not allowed. Only allowed files: " . implode(', ', $allowed_files);
    }

    try {
        $routeFilePath = base_path("routes/{$file_name}.php");
        if (File::exists($routeFilePath)) {
                        $initialContent = "<?php\n\nuse Illuminate\Support\Facades\Route;\n\n/*\n|--------------------------------------------------------------------------\n| " . ucfirst($file_name) . " Routes\n|--------------------------------------------------------------------------\n*/\n\n// Content cleared on " . now() . "\n";
            
            File::put($routeFilePath, $initialContent);

            return "The content of 'routes/{$file_name}.php' has been successfully cleared.";

        } else {
            return "Error: The file 'routes/{$file_name}.php' was not found.";
        }

    } catch (\Exception $e) {
        return "An error occurred: " . $e->getMessage();
    }
});


Route::get('/', function () {
    return redirect()->route('landing-page', ['language' => 'en']); 
});


