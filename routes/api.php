<?php

use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

/*
| JSON API under /api, authenticated with Sanctum Bearer tokens (POST /api/tokens).
| The same services as the website do the work, so the rules (stock locks, holds,
| policies) are identical; only the format differs. Documentation: /docs/api.
*/

Route::name('api.')->group(function () {
    Route::post('/tokens', [TokenController::class, 'store'])->middleware('throttle:login')->name('tokens.store');

    Route::get('/events', [EventController::class, 'index'])->middleware('throttle:public-api')->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->middleware('throttle:public-api')->name('events.show');

    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::delete('/tokens/current', [TokenController::class, 'destroy'])->name('tokens.destroy');

        Route::post('/events/{event}/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

        Route::post('/events/{event}/check-in', [CheckInController::class, 'store'])
            ->middleware(['role:organizer,admin', 'throttle:120,1'])
            ->withoutMiddleware('throttle:60,1')
            ->name('check-in.store');
    });
});
