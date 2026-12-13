<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AddonUser;
use App\Models\Application;
use App\Models\BlogPost;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\SupportToken;
use App\Models\UpdateRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $activePortfolios = Profile::where('status', 'live')->count();
        $pendingApplications = Application::where('status', 'submitted')->count();
        $pendingUpdateRequests = UpdateRequest::where('status', 'pending')->count();
        $revisionRequested = Application::where('status', 'revision_requested')->count();
        $ticketStatusCounts = SupportToken::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $openTickets = ($ticketStatusCounts['open'] ?? 0) + ($ticketStatusCounts['in_progress'] ?? 0);
        $resolvedTickets = ($ticketStatusCounts['resolved'] ?? 0) + ($ticketStatusCounts['closed'] ?? 0);

        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalApplications = Application::count();
        $totalAddonPurchases = AddonUser::count();
        $totalBlogPosts = BlogPost::count();

        $draftPortfolios = Profile::where('status', 'draft')->count();
        $suspendedPortfolios = Profile::where('status', 'suspended')->count();

        $recentApplications = Application::with(['user', 'profile'])
            ->latest()
            ->take(8)
            ->get();
        $recentPayments = Payment::with('user')
            ->latest()
            ->take(8)
            ->get();
        $recentTickets = SupportToken::with('user')
            ->latest()
            ->take(8)
            ->get();

        $months = collect();
        $now = now();
        for ($i = 11; $i >= 0; $i--) {
            $months->push($now->copy()->subMonths($i)->format('Y-m'));
        }

        $isSqlite = \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite';
        $paidAtMonthExpr = $isSqlite ? "strftime('%Y-%m', paid_at)" : "DATE_FORMAT(paid_at, '%Y-%m')";
        $createdAtMonthExpr = $isSqlite ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyRevenueRaw = Payment::where('status', 'completed')
            ->where('paid_at', '>=', $now->copy()->subMonths(11)->startOfMonth())
            ->selectRaw("{$paidAtMonthExpr} as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $monthlyRevenueData = $months->map(fn($m) => (int) ($monthlyRevenueRaw[$m] ?? 0));

        $monthlyUsersRaw = User::where('role', 'user')
            ->where('created_at', '>=', $now->copy()->subMonths(11)->startOfMonth())
            ->selectRaw("{$createdAtMonthExpr} as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $monthlyUsersData = $months->map(fn($m) => (int) ($monthlyUsersRaw[$m] ?? 0));

        $appStatusCounts = Application::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $paymentTypeCounts = Payment::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $labels = $months->map(fn($m) => \Carbon\Carbon::createFromFormat('Y-m', $m)->format('M Y'))->toArray();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activePortfolios',
            'pendingApplications',
            'pendingUpdateRequests',
            'revisionRequested',
            'openTickets',
            'monthlyRevenue',
            'totalRevenue',
            'totalApplications',
            'totalAddonPurchases',
            'totalBlogPosts',
            'draftPortfolios',
            'suspendedPortfolios',
            'resolvedTickets',
            'recentApplications',
            'recentPayments',
            'recentTickets',
            'monthlyRevenueData',
            'monthlyUsersData',
            'appStatusCounts',
            'paymentTypeCounts',
            'labels'
        ));
    }
}
