<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EventController;
use App\Http\Requests\Admin\ReportRequest;
use App\Services\SalesReport;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Admin: sales over a date range, as a page and as a CSV file. */
class ReportController extends Controller
{
    public function index(ReportRequest $request): View
    {
        $report = new SalesReport($request->fromDay(), $request->toDay());

        return view('admin.reports.index', [
            'report' => $report,
            'summary' => $report->summary(),
            'daily' => $report->daily(),
            'events' => $report->byEvent(),
            'organizers' => $report->byOrganizer(),
        ]);
    }

    /** Per-event rows. Amounts in lira with a dot decimal, so spreadsheets read them as numbers. */
    public function export(ReportRequest $request): StreamedResponse
    {
        $report = new SalesReport($request->fromDay(), $request->toDay());
        $name = 'sales-'.$report->from->format('Y-m-d').'-'.$report->to->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM: Excel then reads Turkish letters correctly
            fputcsv($out, ['event_id', 'event', 'starts_at', 'organizer', 'tickets', 'revenue_try']);

            foreach ($report->byEvent() as $row) {
                fputcsv($out, [
                    $row['id'],
                    $row['title'],
                    $row['starts_at']->timezone(EventController::DISPLAY_TZ)->format('Y-m-d H:i'),
                    $row['organizer'],
                    $row['tickets'],
                    number_format($row['revenue'] / 100, 2, '.', ''),
                ]);
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
