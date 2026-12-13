<?php

namespace App\Http\Controllers\User;

use App\Events\ApplicationSubmitted;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = auth()->user()->applications()->latest()->get();
        $latestApplication = $applications->first();
        return view('user.applications.index', compact('applications', 'latestApplication'));
    }

    public function create()
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        return view('user.applications.create', compact('profile'));
    }

    public function store(Request $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        if (!$profile->domain_type || (!$profile->slug && !$profile->custom_domain)) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please choose a domain before submitting your application.');
        }

        $completedPayment = auth()->user()->payments()
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if (!$completedPayment) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'Please complete payment for your domain plan before submitting your application.');
        }

        $existingApplication = Application::where('user_id', auth()->id())
            ->whereIn('status', Application::$activeStatuses)
            ->first();

        if ($existingApplication) {
            return back()->with('error', 'You already have a pending or approved application.');
        }

        $validated = $request->validate([
            'design_preferences.website_type' => ['nullable', 'string', 'in:portfolio,business,landing_page,personal,blog,other'],
            'design_preferences.primary_color' => ['nullable', 'string', 'max:20'],
            'design_preferences.layout_style' => ['nullable', 'string', 'in:modern,classic,minimal,bold,custom'],
            'design_preferences.font_style' => ['nullable', 'string', 'in:serif,sans-serif,monospace,handwriting'],
            'design_preferences.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $previousStatus = $profile->status;

        $application = Application::create([
            'user_id' => auth()->id(),
            'profile_id' => $profile->id,
            'status' => Application::STATUS_SUBMITTED,
            'previous_profile_status' => $previousStatus,
            'submitted_at' => now(),
            'design_preferences' => $validated['design_preferences'] ?? [],
        ]);

        $profile->update(['status' => 'pending_review']);

        event(new ApplicationSubmitted($application));

        return redirect()->route('user.applications.index')
            ->with('success', 'Application submitted! Our team will review it shortly.');
    }

    public function show($id)
    {
        $application = Application::where('user_id', auth()->id())
            ->with(['profile'])
            ->findOrFail($id);

        return view('user.applications.show', compact('application'));
    }

    public function destroy($id)
    {
        $application = Application::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', Application::STATUS_SUBMITTED)
            ->where('submitted_at', '>', now()->subHours(1))
            ->first();

        if (!$application) {
            return redirect()->route('user.applications.index')
                ->with('error', 'This application can no longer be cancelled. Only applications submitted within the last hour can be cancelled.');
        }

        $profile = $application->profile;
        $previousStatus = $application->previous_profile_status ?? 'draft';

        $application->delete();

        if ($profile) {
            $profile->update(['status' => $previousStatus]);
        }

        return redirect()->route('user.applications.index')
            ->with('success', 'Application cancelled successfully.');
    }
}
