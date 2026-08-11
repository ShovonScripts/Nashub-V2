<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportToken;
use App\Models\SupportTokenReply;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class SupportTokenController extends Controller
{
    protected $emailService;

    public function __construct(EmailNotificationService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index()
    {
        $tokens = SupportToken::where('user_id', Auth::id())
                    ->latest()
                    ->paginate(10);

        return view('user.support-tokens.index', compact('tokens'));
    }

    public function create()
    {
        return view('user.support-tokens.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|string',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support-tokens', 'public');
        }

        $token = SupportToken::create([
            'token_number' => '#TCK-TEMP',
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => SupportToken::STATUS_OPEN,
            'last_reply_by' => SupportToken::SENDER_USER,
        ]);

        $token->token_number = '#TCK-' . str_pad($token->id, 6, '0', STR_PAD_LEFT);
        $token->save();

        $token->replies()->create([
            'sender_type' => SupportTokenReply::SENDER_USER,
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        $this->emailService->notifyAdminNewSupportTicket($token);

        return redirect()->route('user.support-tokens.index')
            ->with('success', 'Support ticket created successfully.');
    }

    public function show(SupportToken $supportToken)
    {
        Gate::authorize('view', $supportToken);

        $supportToken->load('replies');

        return view('user.support-tokens.show', compact('supportToken'));
    }

    public function reply(Request $request, SupportToken $supportToken)
    {
        Gate::authorize('reply', $supportToken);

        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support-tokens', 'public');
        }

        $supportToken->replies()->create([
            'sender_type' => SupportTokenReply::SENDER_USER,
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        $supportToken->update([
            'status' => SupportToken::STATUS_OPEN,
            'last_reply_by' => SupportToken::SENDER_USER,
        ]);

        $this->emailService->notifyAdminSupportTicketReply($supportToken);

        return back()->with('success', 'Reply sent successfully.');
    }
}