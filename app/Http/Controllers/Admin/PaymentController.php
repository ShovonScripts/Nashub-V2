<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('user');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->latest()->get());
        }

        $payments = $query->latest()->paginate(20);
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'monthlyRevenue'));
    }

    protected function exportCsv($payments)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="payments-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Invoice', 'User', 'Email', 'Type', 'Amount', 'Status', 'Date']);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->invoice_number ?? 'N/A',
                    $payment->user->name ?? 'Unknown',
                    $payment->user->email ?? '',
                    $payment->type,
                    number_format($payment->amount / 100, 2),
                    $payment->status,
                    $payment->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show($id)
    {
        $payment = Payment::with('user')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

}
