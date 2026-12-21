<?php

use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Unpaid orders past their 15-minute hold become "cancelled". Their tickets are already free
// (see Order::scopeHoldingStock); this keeps the statuses honest. Run by `php artisan schedule:work`.
Artisan::command('orders:expire', function (OrderService $orders) {
    $this->info($orders->expireStale().' expired order(s) cancelled.');
})->purpose('Cancel unpaid orders past their hold');

Schedule::command('orders:expire')->everyMinute();

// Live demo start-up: fill an empty database with the demo data once; later restarts keep it.
Artisan::command('demo:seed-if-empty', function () {
    if (User::query()->exists()) {
        $this->info('Database already has data; not seeding.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed the demo data when the database is empty');
