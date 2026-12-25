<?php

use App\Models\AuditLog;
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

// Who did what: the newest audit records, optionally of one action (e.g. --action=login.failed).
Artisan::command('audit:show {--action=} {--limit=20}', function () {
    $rows = AuditLog::with('user')
        ->when($this->option('action'), fn ($q, $action) => $q->where('action', $action))
        ->latest('id')
        ->limit(max(1, (int) $this->option('limit')))
        ->get()
        ->map(fn (AuditLog $log) => [
            $log->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i:s'),
            $log->action,
            $log->user ? '#'.$log->user_id.' '.$log->user->shownName() : '-',
            $log->subject_type ? $log->subject_type.' #'.$log->subject_id : '-',
            $log->details ? json_encode($log->details, JSON_UNESCAPED_UNICODE) : '',
        ]);

    $this->table(['When', 'Action', 'Who', 'What', 'Details'], $rows);
})->purpose('Show the newest audit records');

Artisan::command('audit:prune', function () {
    $count = AuditLog::query()->where('created_at', '<', now()->subDays(AuditLog::KEEP_DAYS))->delete();
    $this->info($count.' old audit record(s) removed.');
})->purpose('Remove audit records older than '.AuditLog::KEEP_DAYS.' days');

Schedule::command('audit:prune')->daily();

// Live demo start-up: fill an empty database with the demo data once; later restarts keep it.
Artisan::command('demo:seed-if-empty', function () {
    if (User::query()->exists()) {
        $this->info('Database already has data; not seeding.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed the demo data when the database is empty');
