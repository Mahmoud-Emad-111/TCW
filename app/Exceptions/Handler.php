<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request; // <-- أضف هذا السطر
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException; // <-- أضف هذا السطر
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->renderable(function (Throwable $e, Request $request) {
            // تحقق مما إذا كان الطلب موجهاً إلى API
            if ($request->is('api/*')) {
                
                // خطأ: المسار غير موجود (404 Not Found)
                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'The requested resource was not found.'
                    ], 404);
                }

                // يمكنك إضافة معالجة مخصصة لأنواع أخرى من الأخطاء هنا
                // مثال: خطأ في المصادقة (AuthenticationException)
                // if ($e instanceof \Illuminate\Auth\AuthenticationException) { ... }

                // لأي خطأ آخر (مثل 500 Internal Server Error)
                $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
                $message = $e->getMessage();

                // في بيئة الإنتاج، لا تعرض تفاصيل الخطأ للمستخدم
                if (app()->environment('production')) {
                    $message = 'An internal server error occurred.';
                }

                return response()->json([
                    'status' => 'error',
                    'message' => $message,
                    // يمكنك إضافة تفاصيل إضافية في بيئة التطوير فقط
                    'debug' => app()->isLocal() ? [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        // 'trace' => $e->getTrace() // Trace يمكن أن يكون طويلاً جداً
                    ] : null,
                ], $statusCode > 0 ? $statusCode : 500);
            }
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}