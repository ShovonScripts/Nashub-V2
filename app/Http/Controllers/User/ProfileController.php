<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileSectionRequest;
use App\Http\Requests\StoreProfileRequest;
use App\Models\Profile;
use App\Models\ProfileSection;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ProfileController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->profile;
        return view('user.profile.index', compact('profile'));
    }

    public function create()
    {
        return view('user.profile.create');
    }

    public function store(StoreProfileRequest $request)
    {
        $validated = $request->validated();

        $user = auth()->user();

        if ($user->profile) {
            return redirect()->route('user.profile.edit');
        }

        $validated['user_id'] = $user->id;
        $validated['status'] = 'draft';
        $validated['slug'] = $this->generateSlug($validated['full_name']);

        Profile::create($validated);

        return redirect()->route('user.profile.edit')
            ->with('success', 'Profile created! Now add your experience, skills, and projects.');
    }

    public function edit()
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create');
        }

        $sections = $profile->sections()->orderBy('order')->get();

        $sectionTypes = ['experience', 'education', 'skills', 'projects', 'social_links'];
        $existingData = [];
        foreach ($sectionTypes as $type) {
            $typeSections = $sections->where('section_type', $type);
            $existingData[$type] = $typeSections->map(fn($s) => array_merge(
                ['section_id' => $s->id],
                $s->content[0] ?? []
            ))->values();
        }

        return view('user.profile.edit', compact('profile', 'sections', 'existingData'));
    }

    public function update(StoreProfileRequest $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create');
        }

        $validated = $request->validated();
        $validated['slug'] = $this->generateSlug($validated['full_name'], $profile->id);
        $profile->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function destroy()
    {
        $profile = auth()->user()->profile;

        if ($profile) {
            $profile->delete();
        }

        return redirect()->route('user.dashboard')->with('success', 'Profile deleted.');
    }

    public function saveSection(ProfileSectionRequest $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Please create your profile first.'], 400);
            }
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        $validated = $request->validated();

        if (is_string($validated['content'])) {
            $validated['content'] = json_decode($validated['content'], true);
        }

        if (!empty($validated['section_id'])) {
            $section = ProfileSection::whereHas('profile', function ($q) {
                $q->where('user_id', auth()->id());
            })->findOrFail($validated['section_id']);

            $section->update(['content' => $validated['content']]);
        } else {
            $validated['profile_id'] = $profile->id;
            $validated['order'] = $validated['order'] ?? 0;
            $section = ProfileSection::create($validated);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Section saved successfully.',
                'section' => [
                    'id' => $section->id,
                    'section_type' => $section->section_type,
                    'content' => $section->content,
                    'created_at' => $section->created_at->diffForHumans(),
                ],
                'section_type' => $section->section_type,
                'count' => $profile->sections()->where('section_type', $section->section_type)->count(),
            ]);
        }

        return back()->with('success', 'Section saved successfully.');
    }

    public function deleteSection(Request $request, $id)
    {
        $section = ProfileSection::whereHas('profile', function ($q) {
            $q->where('user_id', auth()->id());
        })->findOrFail($id);

        $sectionType = $section->section_type;
        $profile = $section->profile;
        $section->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Section deleted.',
                'section_type' => $sectionType,
                'count' => $profile->sections()->where('section_type', $sectionType)->count(),
            ]);
        }

        return back()->with('success', 'Section deleted.');
    }

    protected function generateSlug(string $name, ?int $excludeId = null): string
    {
        $slug = \Illuminate\Support\Str::slug($name);
        $base = $slug;
        $counter = 1;
        $query = Profile::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        while ($query->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
            $query = Profile::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        return $slug;
    }

    public function downloadResume()
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return redirect()->route('user.profile.create')
                ->with('error', 'Please create your profile first.');
        }

        $sections = $profile->sections()->orderBy('order')->get();

        $pdf = Pdf::loadView('user.profile.resume-pdf', compact('profile', 'sections'));

        return $pdf->download(str_replace(' ', '-', $profile->full_name) . '-resume.pdf');
    }
}
