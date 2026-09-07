<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class OverviewVideoController extends Controller
{
    public function index()
    {
        return view('admin.overview-video.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'video_url' => 'nullable|string|max:500',
            'enabled' => 'nullable|boolean',
            'eyebrow' => 'nullable|string|max:50',
            'heading_part1' => 'nullable|string|max:60',
            'heading_part2' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:300',
        ]);

        $url = $validated['video_url'] ?? '';
        if ($url !== '') {
            $videoId = $this->extractYouTubeId($url);
            if (!$videoId) {
                return back()->withErrors(['video_url' => 'Invalid YouTube URL. Please enter a valid YouTube video link.'])->withInput();
            }
        }

        Setting::set('overview_video_url', $url);
        Setting::set('overview_video_enabled', $validated['enabled'] ?? false);
        Setting::set('overview_video_eyebrow', $validated['eyebrow'] ?? '');
        Setting::set('overview_video_heading_part1', $validated['heading_part1'] ?? '');
        Setting::set('overview_video_heading_part2', $validated['heading_part2'] ?? '');
        Setting::set('overview_video_description', $validated['description'] ?? '');

        return redirect()->route('admin.overview-video.index')->with('success', 'Overview video settings updated successfully.');
    }

    private function extractYouTubeId(string $url): ?string
    {
        $url = trim($url);

        if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        return null;
    }
}
