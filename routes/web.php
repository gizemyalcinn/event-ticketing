<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Organizer\CheckInController;
use App\Http\Controllers\Organizer\EventController as OrganizerEventController;
use App\Http\Controllers\Organizer\TicketTypeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// The event list is the home page; /events shows the same list.
Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Legal pages and the files search engines read.
Route::view('/privacy', 'legal.privacy')->name('legal.privacy');
Route::view('/terms', 'legal.terms')->name('legal.terms');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

// Language switch: remembers the choice in the session and goes back.
Route::post('/locale', function (Request $request) {
    $data = $request->validate(['locale' => ['required', Rule::in(SetLocale::SUPPORTED)]]);
    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');

    Route::post('/demo-login/{role}', DemoLoginController::class)->middleware('throttle:demo-login')->name('demo.login');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Buying: login required. Placing an order is throttled so one account cannot hammer the stock lock.
Route::middleware('auth')->group(function () {
    Route::post('/events/{event}/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->middleware('throttle:changes')->name('orders.pay');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->middleware('throttle:changes')->name('orders.cancel');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::delete('/account', [AccountController::class, 'destroy'])->middleware('throttle:password-check')->name('account.destroy');
});

// Organizer panel. The role middleware keeps attendees out; the EventPolicy decides per event.
// scopeBindings(): a ticket type in the URL must belong to the event in the URL.
Route::middleware(['auth', 'role:organizer,admin', 'throttle:changes'])->prefix('organizer')->name('organizer.')->scopeBindings()->group(function () {
    Route::resource('events', OrganizerEventController::class)->except('show');
    Route::post('/events/{event}/publish', [OrganizerEventController::class, 'publish'])->name('events.publish');
    Route::post('/events/{event}/unpublish', [OrganizerEventController::class, 'unpublish'])->name('events.unpublish');
    Route::post('/events/{event}/cancel', [OrganizerEventController::class, 'cancel'])->name('events.cancel');

    Route::get('/events/{event}/check-in', [CheckInController::class, 'show'])->name('events.check-in');
    // A door scanner sends many requests a minute; the limit only stops runaway loops and code guessing.
    Route::post('/events/{event}/check-in', [CheckInController::class, 'store'])->withoutMiddleware('throttle:changes')->middleware('throttle:120,1')->name('events.check-in.store');

    Route::resource('events.ticket-types', TicketTypeController::class)->only(['store', 'update', 'destroy'])
        ->parameters(['ticket-types' => 'ticketType']);
});

// Admin panel: people and roles, sales report.
Route::middleware(['auth', 'role:admin', 'throttle:changes'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.roles');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// Unknown addresses: answered here, inside the web middleware, so the 404 page knows the
// visitor's language and whether they are signed in.
Route::fallback(fn () => abort(404));
