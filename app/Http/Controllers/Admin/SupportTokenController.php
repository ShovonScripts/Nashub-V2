<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAudit;
use App\Models\SupportToken;
use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SupportTokenController extends Controller
{
    protected $emailService;

    public function __construct(EmailNotificationService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index(Request $request)
    {
        $query = SupportToken::with(['user', 'updatedBy'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $sanitizedSearch = trim((string) preg_replace('/[+\-*~<>@()"\']+/', ' ', $search));
            $query->where(function ($q) use ($search, $sanitizedSearch) {
                if ($sanitizedSearch !== '') {
                    $q->whereRaw('MATCH(token_number, subject) AGAINST(? IN BOOLEAN MODE)', [$sanitizedSearch]);
                } else {
                    $q->where('token_number', 'like', "%{$search}%")
                      ->orWhere('subject', 'like', "%{$search}%");
                }
                $q->orWhereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $tokens = $query->paginate(20)->withQueryString();

        $statusCounts = [
            'open' => SupportToken::where('status', SupportToken::STATUS_OPEN)->count(),
            'in_progress' => SupportToken::where('status', SupportToken::STATUS_IN_PROGRESS)->count(),
            'resolved' => SupportToken::where('status', SupportToken::STATUS_RESOLVED)->count(),
            'closed' => SupportToken::where('status', SupportToken::STATUS_CLOSED)->count(),
        ];

        return view('admin.support-tokens.index', compact('tokens', 'statusCounts'));
    }

    public function show(SupportToken $supportToken)
    {
        $supportToken->load(['user', 'replies', 'updatedBy']);

        return view('admin.support-tokens.show', compact('supportToken'));
    }

    public function reply(Request $request, SupportToken $supportToken)
    {
        if ($supportToken->status === SupportToken::STATUS_CLOSED) {
            return back()->with('error', 'This ticket is closed. Cannot send replies.');
        }

        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support-tokens', 'public');
        }

        $supportToken->replies()->create([
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        $oldStatus = $supportToken->status;

        $supportToken->update([
            'status' => SupportToken::STATUS_IN_PROGRESS,
            'last_reply_by' => 'admin',
            'updated_by' => auth()->id(),
        ]);

        if ($oldStatus !== SupportToken::STATUS_IN_PROGRESS) {
            AdminAudit::create([
                'user_id' => auth()->id(),
                'action' => 'status_changed',
                'model_type' => SupportToken::class,
                'model_id' => $supportToken->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => 'in_progress'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $oldLabel = ucfirst(str_replace('_', ' ', $oldStatus));
            $this->emailService->notifyUserTicketStatusChanged($supportToken, $oldLabel, 'In Progress');
        }

        $this->emailService->notifyUserSupportTicketReply($supportToken);

        return back()->with('success', 'Reply sent successfully.');
    }

    public function updateStatus(Request $request, SupportToken $supportToken)
    {
        Gate::authorize('updateStatus', $supportToken);

        if ($supportToken->status === SupportToken::STATUS_CLOSED) {
            return back()->with('error', 'This ticket is closed. Status cannot be changed.');
        }

        $allowedStatuses = implode(',', [
            SupportToken::STATUS_OPEN,
            SupportToken::STATUS_IN_PROGRESS,
            SupportToken::STATUS_RESOLVED,
            SupportToken::STATUS_CLOSED,
        ]);

        $request->validate([
            'status' => "required|in:{$allowedStatuses}",
        ]);

        $oldStatusRaw = $supportToken->status;
        $newStatusRaw = $request->status;

        $supportToken->update([
            'status' => $newStatusRaw,
            'updated_by' => auth()->id(),
        ]);

        AdminAudit::create([
            'user_id' => auth()->id(),
            'action' => 'status_changed',
            'model_type' => SupportToken::class,
            'model_id' => $supportToken->id,
            'old_values' => ['status' => $oldStatusRaw],
            'new_values' => ['status' => $newStatusRaw],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $oldStatusLabel = ucfirst(str_replace('_', ' ', $oldStatusRaw));
        $statusLabel = ucfirst(str_replace('_', ' ', $newStatusRaw));

        $this->emailService->notifyUserTicketStatusChanged($supportToken, $oldStatusLabel, $statusLabel);

        return back()->with('success', "Ticket status changed from {$oldStatusLabel} to {$statusLabel}.");
    }
}
