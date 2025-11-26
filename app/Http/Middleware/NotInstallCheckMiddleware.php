<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class NotInstallCheckMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            return response()->view('install.index');
        }

        if (Schema::hasTable('configurations') && Schema::hasTable('users') && isInstalled()) {
            if (request()->ajax()) {
                return response()->json([
                    'error' => __('looks_like_you_have_already_installed_this_application_if_you_face_any_difficulty_please_contact_to_the_script_author'),
                ]);
            } else {
                return to_route('login');
            }
        }
        return $next($request);
    }
}

// if (!Schema::hasTable('configurations') || !Schema::hasTable('users') || !isInstalled()) {
//     return to_route('install.initialize');
// }