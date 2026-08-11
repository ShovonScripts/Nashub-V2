<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PageSettingController extends Controller
{
    public function index()
    {
        $pages = HeroSetting::orderBy('page')->get();
        return view('admin.page-settings.index', compact('pages'));
    }

    public function edit(string $page)
    {
        $setting = HeroSetting::forPage($page)->firstOrFail();
        return view('admin.page-settings.edit', compact('setting'));
    }

    public function update(Request $request, string $page)
    {
        $setting = HeroSetting::forPage($page)->firstOrFail();

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('page-hero', 'public');
        }

        $setting->update($data);

        Cache::forget('hero_settings');

        return redirect()->route('admin.page-settings.index')
            ->with('success', 'Hero settings updated successfully.');
    }
}
