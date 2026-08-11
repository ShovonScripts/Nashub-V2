<?php

namespace App\Http\Controllers\Admin;

use App\Events\ApplicationApproved;
use App\Events\ApplicationRejected;
use App\Events\PortfolioPublished;
use App\Events\RevisionRequested;
use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{

    public function index(Request $request)
    {
        $query = Application::with(['user', 'profile']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('profile', fn ($p) => $p->where('full_name', 'like', "%{$search}%"));
            });
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->latest()->get());
        }

        $applications = $query->latest()->paginate(20);
        return view('admin.applications.index', compact('applications'));
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
            'action' => 'required|in:approve,publish,reject',
        ]);

        $ids = json_decode($request->ids, true);

        if ($request->action === 'reject') {
            Application::whereIn('id', $ids)->update(['status' => 'rejected', 'reviewed_at' => now()]);
        } elseif ($request->action === 'approve') {
            Application::whereIn('id', $ids)->update(['status' => 'approved', 'reviewed_at' => now()]);
        } elseif ($request->action === 'publish') {
            $apps = Application::whereIn('id', $ids)->get();
            foreach ($apps as $app) {
                $app->update(['status' => 'published', 'reviewed_at' => now()]);
                if ($app->profile) {
                    $app->profile->update(['status' => 'live']);
                }
            }
        }

        return redirect()->route('admin.applications.index')->with('success', 'Bulk action completed.');
    }

    protected function exportCsv($applications)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="applications-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($applications) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['User', 'Profile', 'Status', 'Submitted']);

            foreach ($applications as $a) {
                fputcsv($file, [
                    $a->user->name ?? '',
                    $a->profile->full_name ?? '',
                    $a->status,
                    $a->submitted_at?->format('Y-m-d') ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show($id)
    {
        $application = Application::with(['user', 'profile.sections', 'profile.media'])->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    public function approve($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status === 'approved') {
            return back()->with('info', 'Application is already approved.');
        }

        $application->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'admin_notes' => request('admin_notes'),
            'build_status' => 'building',
            'build_started_at' => now(),
        ]);

        $application->profile->update(['status' => 'approved']);

        event(new ApplicationApproved($application));

        return back()->with('success', 'Application approved. Build the portfolio and then publish it.');
    }

    public function publish($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status === 'published') {
            return back()->with('info', 'Application is already published.');
        }

        if ($application->status !== 'approved') {
            return back()->with('error', 'Only approved applications can be published.');
        }

        $application->update([
            'status' => 'published',
            'reviewed_at' => now(),
            'build_status' => 'built',
            'build_completed_at' => now(),
        ]);

        $application->profile->update(['status' => 'live']);

        event(new PortfolioPublished($application));

        return back()->with('success', 'Portfolio published and is now live!');
    }

    public function reject($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status === 'rejected') {
            return back()->with('info', 'Application is already rejected.');
        }

        $application->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'admin_notes' => request('admin_notes'),
        ]);

        $application->profile->update(['status' => 'draft']);

        event(new ApplicationRejected($application));

        return back()->with('success', 'Application rejected.');
    }

    public function requestRevision($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status === 'revision_requested') {
            return back()->with('info', 'Revision has already been requested.');
        }

        $application->update([
            'status' => 'revision_requested',
            'reviewed_at' => now(),
            'admin_notes' => request('admin_notes'),
        ]);

        $application->profile->update(['status' => 'draft']);

        event(new RevisionRequested($application));

        return back()->with('success', 'Revision requested.');
    }
}
