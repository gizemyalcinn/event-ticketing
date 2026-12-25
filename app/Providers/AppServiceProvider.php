<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pagination links use Bootstrap 5 markup.
        Paginator::useBootstrapFive();

        $this->configureRateLimits();
        $this->auditSignIns();

        // API docs (/docs/api, generated from the code by Scramble): public, since they are part
        // of the portfolio, and every route needs a Bearer token unless marked @unauthenticated.
        Gate::define('viewApiDocs', fn (?User $user = null) => true);
        Scramble::configure()->withDocumentTransformers(
            fn (OpenApi $openApi) => $openApi->secure(SecurityScheme::http('bearer'))
        );
    }

    /** Laravel announces every sign-in attempt; keep a record (see AuditLog). */
    private function auditSignIns(): void
    {
        Event::listen(fn (Login $e) => AuditLog::record('login', $e->user, userId: $e->user->getAuthIdentifier()));
        Event::listen(function (Logout $e) {
            if ($e->user) {
                AuditLog::record('logout', $e->user, userId: $e->user->getAuthIdentifier());
            }
        });
        // The subject is the account that was tried, or nothing when there is no such account.
        // The typed address is not kept: people paste passwords into the wrong field.
        Event::listen(fn (Failed $e) => AuditLog::record('login.failed', $e->user, ['via' => 'web']));
    }

    private function configureRateLimits(): void
    {
        // Password guessing, on the site and the API together: per account, so changing address
        // does not buy more tries, and per address, so trying many accounts does not either.
        RateLimiter::for('login', function (Request $request) {
            $email = is_string($request->input('email')) ? mb_strtolower(trim($request->input('email'))) : '';

            return [
                Limit::perMinute(5)->by('email:'.$email),
                Limit::perMinute(20)->by('ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('password-check', fn (Request $request) => Limit::perMinute(5)->by('user:'.$request->user()?->id));
        RateLimiter::for('demo-login', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('public-api', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));

        // Everything a signed-in person changes; reading pages is not counted.
        RateLimiter::for('changes', fn (Request $request) => $request->isMethodSafe()
            ? Limit::none()
            : Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));
    }
}
