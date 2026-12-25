<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Browser-side protection on every answer: what a page may load, who may frame it, and that
 * it is only ever opened over https. A second line of defence behind Blade's escaping.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            // The door scanner needs the camera; nothing here needs the rest.
            'Permissions-Policy' => 'camera=(self), microphone=(), geolocation=(), payment=()',
            'Content-Security-Policy' => $this->policy($request, $response),
        ];

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }

    private function policy(Request $request, Response $response): string
    {
        $always = "base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'";

        // The API docs viewer (Scramble) writes inline scripts and styles, but loads nothing from
        // other sites.
        if ($request->is('docs/*')) {
            return "default-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; ".$always;
        }

        // Local only: Laravel's debug error page and Vite's dev server.
        if ((config('app.debug') && $response->isServerError())
            || Vite::isRunningHot()) {
            return $always;
        }

        // No inline scripts or styles: even if someone's HTML slipped into a page, its script
        // would not run. data: images are Bootstrap's form icons; blob: is the QR scanner worker.
        return "default-src 'self'; img-src 'self' data:; font-src 'self' data:; worker-src 'self' blob:; ".$always;
    }
}
