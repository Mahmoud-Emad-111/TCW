<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class NormalizeAssetPaths
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        try {
            $contentType = $response->headers->get('Content-Type') ?? '';

            if (is_string($contentType) && str_contains($contentType, 'text/html')) {
                $content = $response->getContent();
                if (is_string($content) && ($content !== '')) {
                    $replacements = [
                        '/public/assets/' => '/assets/',
                        '/public/storage/' => '/storage/',
                        'public/assets/' => 'assets/',
                        'public/storage/' => 'storage/',
                    ];
                    $content = str_replace(array_keys($replacements), array_values($replacements), $content);
                    $response->setContent($content);
                }
            }
        } catch (\Throwable $e) {
            // Don't break the request if something goes wrong here.
        }

        return $response;
    }
}
