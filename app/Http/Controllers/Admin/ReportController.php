<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\SupportToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->get('from')
            ? Carbon::parse($request->get('from'))
            : now()->subMonth();

        $end = $request->get('to')
            ? Carbon::parse($request->get('to'))->endOfDay()
            : now()->endOfDay();

        $period = $start->copy()->startOfDay();

        $newUsers = User::whereBetween('created_at', [$period, $end])->count();
        $newProfiles = Profile::whereBetween('created_at', [$period, $end])->count();
        $newApplications = Application::whereBetween('created_at', [$period, $end])->count();
        $newPayments = Payment::whereBetween('created_at', [$period, $end])->count();
        $revenueInCents = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$period, $end])
            ->sum('amount');

        $newTickets = SupportToken::whereBetween('created_at', [$period, $end])->count();

        $topUsers = User::withCount('payments')
            ->orderByDesc('payments_count')
            ->take(10)
            ->get(['id', 'name', 'email']);

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($period, $end);
        }

        return view('admin.reports.index', compact(
            'start', 'end', 'newUsers', 'newProfiles', 'newApplications',
            'newPayments', 'revenueInCents', 'newTickets', 'topUsers'
        ));
    }

    protected function exportCsv(Carbon $start, Carbon $end)
    {
        $payments = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->with('user')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="report-' . $start->format('Y-m-d') . '-to-' . $end->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'User', 'Email', 'Type', 'Amount', 'Status']);

            foreach ($payments as $p) {
                fputcsv($file, [
                    $p->created_at->format('Y-m-d H:i'),
                    $p->user->name ?? '',
                    $p->user->email ?? '',
                    $p->type,
                    $p->getFormattedAmount(),
                    $p->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
