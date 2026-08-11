<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeoController extends Controller
{
    protected $pages = [
        'home' => 'Homepage',
        'pricing' => 'Pricing Page',
        'showcase' => 'Portfolio Showcase',
        'contact' => 'Contact Page',
    ];

    public function index()
    {
        $allData = SeoSetting::whereIn('page', array_keys($this->pages))->get()->keyBy('page');

        $seoPages = [];
        foreach ($this->pages as $key => $label) {
            $seoPages[$key] = [
                'label' => $label,
                'data' => $allData->get($key),
            ];
        }

        return view('admin.seo.index', compact('seoPages'));
    }

    public function edit($page)
    {
        if (!isset($this->pages[$page])) {
            abort(404);
        }

        $seo = SeoSetting::firstOrCreate(['page' => $page]);
        $label = $this->pages[$page];

        return view('admin.seo.edit', compact('seo', 'page', 'label'));
    }

    public function update(Request $request, $page)
    {
        if (!isset($this->pages[$page])) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:70',
            'description' => 'nullable|string|max:160',
            'keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:70',
            'og_description' => 'nullable|string|max:200',
            'og_image' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:255',
            'robots' => ['nullable', Rule::in(['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'])],
            'schema_markup' => 'nullable|json',
            'active' => 'boolean',
        ]);

        $seo = SeoSetting::firstOrCreate(['page' => $page]);
        $seo->fill($validated);
        $seo->save();

        return back()->with('success', 'SEO settings updated for ' . $this->pages[$page]);
    }
}
