<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = Profile::with('user');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('profession', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->latest()->get());
        }

        $profiles = $query->latest()->paginate(20);
        return view('admin.profiles.index', compact('profiles'));
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
            'action' => 'required|in:approve,suspend,delete',
        ]);

        $ids = json_decode($request->ids, true);
        $profiles = Profile::whereIn('slug', $ids)->get();

        if ($request->action === 'delete') {
            foreach ($profiles as $p) { $p->delete(); }
            $msg = count($profiles) . ' profiles deleted.';
        } elseif ($request->action === 'approve') {
            Profile::whereIn('slug', $ids)->update(['status' => 'approved']);
            $msg = count($profiles) . ' profiles approved.';
        } elseif ($request->action === 'suspend') {
            Profile::whereIn('slug', $ids)->update(['status' => 'suspended']);
            $msg = count($profiles) . ' profiles suspended.';
        }

        return redirect()->route('admin.profiles.index')->with('success', $msg);
    }

    protected function exportCsv($profiles)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="profiles-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($profiles) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Profession', 'Status', 'User', 'Featured', 'Created']);

            foreach ($profiles as $p) {
                fputcsv($file, [
                    $p->full_name,
                    $p->profession ?? '',
                    $p->status,
                    $p->user->name ?? '',
                    $p->is_featured ? 'Yes' : 'No',
                    $p->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        $users = \App\Models\User::where('role', 'user')->orderBy('name')->get(['id', 'name', 'email']);
        return view('admin.profiles.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'full_name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:draft,pending_review,approved,live,suspended',
            'portfolio_url' => 'nullable|string|max:500',
            'showcase_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('showcase_image')) {
            $validated['showcase_image'] = $request->file('showcase_image')->store('profile-showcase', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        if (!empty($validated['portfolio_url']) && !preg_match('#^https?://#i', $validated['portfolio_url'])) {
            $validated['portfolio_url'] = 'https://' . $validated['portfolio_url'];
        }

        $profile = Profile::create($validated);

        return redirect()->route('admin.profiles.edit', $profile->slug)->with('success', 'Profile created.');
    }

    public function show($slug)
    {
        $profile = Profile::with(['user', 'sections', 'media', 'applications'])->where('slug', $slug)->firstOrFail();
        return view('admin.profiles.show', compact('profile'));
    }

    public function edit($slug)
    {
        $profile = Profile::where('slug', $slug)->firstOrFail();
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, $slug)
    {
        $profile = Profile::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:draft,pending_review,approved,live,suspended',
            'portfolio_url' => 'nullable|string|max:500',
            'showcase_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('showcase_image')) {
            if ($profile->showcase_image) {
                Storage::disk('public')->delete($profile->showcase_image);
            }
            $validated['showcase_image'] = $request->file('showcase_image')->store('profile-showcase', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        if (!empty($validated['portfolio_url']) && !preg_match('#^https?://#i', $validated['portfolio_url'])) {
            $validated['portfolio_url'] = 'https://' . $validated['portfolio_url'];
        }

        $profile->update($validated);

        return redirect()->route('admin.profiles.index')->with('success', 'Profile updated.');
    }

    public function destroy($slug)
    {
        $profile = Profile::where('slug', $slug)->firstOrFail();
        $profile->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Profile deleted.');
    }
}
