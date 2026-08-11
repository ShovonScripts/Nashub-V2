<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateRequest;
use App\Models\Payment;
use App\Models\UpdateRequest;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class UpdateRequestController extends Controller
{
    protected $emailService;

    public function __construct(EmailNotificationService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index()
    {
        $requests = auth()->user()->updateRequests()->latest()->paginate(15);
        return view('user.update-requests.index', compact('requests'));
    }

    public function create()
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        if (!$profile->domain_type || (!$profile->slug && !$profile->custom_domain)) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please choose a domain before submitting an update request.');
        }

        $hasPaidSetup = auth()->user()->payments()
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if (!$hasPaidSetup) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please complete your package purchase before submitting an update request.');
        }

        return view('user.update-requests.create', compact('profile'));
    }

    public function store(StoreUpdateRequest $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        if (!$profile->domain_type || (!$profile->slug && !$profile->custom_domain)) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please choose a domain before submitting an update request.');
        }

        $hasPaidSetup = auth()->user()->payments()
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if (!$hasPaidSetup) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please complete your package purchase before submitting an update request.');
        }

        $validated = $request->validated();

        $validated['user_id'] = auth()->id();
        $validated['profile_id'] = $profile->id;

        $freeUpdatesUsed = UpdateRequest::where('user_id', auth()->id())
            ->where('is_free_update', true)
            ->whereIn('status', [UpdateRequest::STATUS_PENDING, UpdateRequest::STATUS_IN_PROGRESS, UpdateRequest::STATUS_COMPLETED])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $isFree = $freeUpdatesUsed < 1;
        $validated['is_free_update'] = $isFree;
        $validated['billing_period'] = now()->format('Y-m');

        $updateRequest = UpdateRequest::create($validated);

        try {
            $this->emailService->notifyUserUpdateRequestReceived($updateRequest);
        } catch (\Exception $e) {
            Log::error('Email failed (update request received): ' . $e->getMessage());
        }
        try {
            $this->emailService->notifyAdminUpdateRequest($updateRequest);
        } catch (\Exception $e) {
            Log::error('Email failed (admin update request): ' . $e->getMessage());
        }

        if (!$isFree) {
            return redirect()->route('user.payments.checkout', ['type' => 'additional_update', 'update_request_id' => $updateRequest->id])
                ->with('success', 'You have used your free update for this month. Please pay £' . number_format(pricing('additional_update', 500) / 100, 2) . ' for this additional update.');
        }

        return redirect()->route('user.update-requests.index')
            ->with('success', 'Update request submitted. This is covered by your free monthly update.');
    }

    public function show($id)
    {
        $request = UpdateRequest::where('user_id', auth()->id())
            ->with(['profile'])
            ->findOrFail($id);

        return view('user.update-requests.show', compact('request'));
    }

}
