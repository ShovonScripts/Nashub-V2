<?php

namespace App\Http\Controllers\Admin;

use App\Events\UpdateRequestCompleted;
use App\Events\UpdateRequestInProgress;
use App\Events\UpdateRequestRejected;
use App\Http\Controllers\Controller;
use App\Models\UpdateRequest;
use Illuminate\Http\Request;

class UpdateRequestController extends Controller
{

    public function index(Request $request)
    {
        $query = UpdateRequest::with(['user', 'profile']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->get('type')) {
            $query->where('request_type', $type);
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

        $requests = $query->latest()->paginate(20);
        return view('admin.update-requests.index', compact('requests'));
    }

    protected function exportCsv($requests)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="update-requests-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($requests) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['User', 'Profile', 'Type', 'Status', 'Created']);

            foreach ($requests as $r) {
                fputcsv($file, [
                    $r->user->name ?? '',
                    $r->profile->full_name ?? '',
                    $r->request_type,
                    $r->status,
                    $r->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show($id)
    {
        $request = UpdateRequest::with(['user', 'profile'])->findOrFail($id);
        return view('admin.update-requests.show', compact('request'));
    }

    public function markInProgress($id)
    {
        $updateRequest = UpdateRequest::findOrFail($id);

        if ($updateRequest->status === 'in_progress') {
            return back()->with('info', 'Update request is already in progress.');
        }

        $updateRequest->update([
            'status' => 'in_progress',
            'admin_notes' => request('admin_notes'),
        ]);

        event(new UpdateRequestInProgress($updateRequest));

        return back()->with('success', 'Update request marked as in progress.');
    }

    public function markCompleted($id)
    {
        $updateRequest = UpdateRequest::findOrFail($id);

        if ($updateRequest->status === 'completed') {
            return back()->with('info', 'Update request is already completed.');
        }

        $updateRequest->update([
            'status' => 'completed',
            'admin_notes' => request('admin_notes'),
        ]);

        event(new UpdateRequestCompleted($updateRequest));

        return back()->with('success', 'Update request marked as completed.');
    }

    public function markRejected($id)
    {
        $updateRequest = UpdateRequest::findOrFail($id);

        if ($updateRequest->status === 'rejected') {
            return back()->with('info', 'Update request is already rejected.');
        }

        $updateRequest->update([
            'status' => 'rejected',
            'admin_notes' => request('admin_notes'),
        ]);

        event(new UpdateRequestRejected($updateRequest));

        return back()->with('success', 'Update request rejected.');
    }
}
