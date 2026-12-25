<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Force HTTPS di produksi
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Security headers pada setiap respons
        $this->app['events']->listen('kernel.handled', function ($request, Response $response) {
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            $response->headers->set('X-XSS-Protection', '1; mode=block');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

            // HSTS hanya di HTTPS produksi
            if ($this->app->environment('production') && $request->isSecure()) {
                $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            }

            // CSP dasar — perketat sesuai kebutuhan
            if (! $response->headers->has('Content-Security-Policy')) {
                $response->headers->set(
                    'Content-Security-Policy',
                    "default-src 'self'; ".
                    "script-src 'self' 'unsafe-inline'; ". // unsafe-inline diperlukan Vite saat dev
                    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; ".
                    "font-src 'self' https://fonts.gstatic.com; ".
                    "img-src 'self' data: https:; ".
                    "connect-src 'self'; ".
                    "frame-ancestors 'none';"
                );
            }
        });
    }
}
