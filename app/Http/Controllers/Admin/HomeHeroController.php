<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class HomeHeroController extends Controller
{
    public function edit()
    {
        $hero = Content::getSection('home');

        return view('admin.home-hero.edit', [
            'hero' => $hero,
            'lightImage' => $hero['hero_background_light'] ?? null,
            'darkImage' => $hero['hero_background_dark'] ?? null,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title_line1' => 'nullable|string|max:255',
            'hero_title_highlight' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string|max:500',
            'background_light' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'background_dark' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        foreach (['hero_title_line1', 'hero_title_highlight', 'hero_description'] as $key) {
            Content::set('home', $key, $data[$key] ?? '');
        }

        $uploadDir = public_path('uploads/home-hero');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach (['background_light', 'background_dark'] as $field) {
            $key = $field === 'background_light' ? 'hero_background_light' : 'hero_background_dark';

            if ($request->hasFile($field)) {
                $this->deleteFile(Content::get('home', $key));
                $filename = str_replace('background_', 'hero_', $field) . '_' . time() . '_' . uniqid() . '.' . $request->file($field)->getClientOriginalExtension();
                $request->file($field)->move($uploadDir, $filename);
                Content::set('home', $key, '/uploads/home-hero/' . $filename);
            } elseif ($request->boolean('remove_' . $field)) {
                $this->deleteFile(Content::get('home', $key));
                Content::set('home', $key, '');
            }
        }

        return redirect()->route('admin.home-hero.edit')
            ->with('success', 'Home hero settings updated successfully.');
    }

    private function deleteFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $filePath = public_path(ltrim($path, '/'));
        if (file_exists($filePath) && is_file($filePath)) {
            @unlink($filePath);
        }
    }
}
