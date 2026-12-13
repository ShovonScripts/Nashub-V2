<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Profile;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim($request->query('q', ''));

        if (strlen($q) < 2) {
            return redirect()->back()->with('error', 'Please enter at least 2 characters to search.');
        }

        $blogs = BlogPost::published()
            ->whereRaw('MATCH(title, content, excerpt) AGAINST(? IN BOOLEAN MODE)', [$this->toBooleanQuery($q)])
            ->with('author')
            ->latest('published_at')
            ->take(10)
            ->get();

        $portfolios = Profile::where('status', 'live')
            ->whereRaw('MATCH(full_name, profession, bio, location) AGAINST(? IN BOOLEAN MODE)', [$this->toBooleanQuery($q)])
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('frontend.search', compact('q', 'blogs', 'portfolios'));
    }

    private function toBooleanQuery(string $q): string
    {
        $sanitized = preg_replace('/[+\-*~<>@()"\']+/', ' ', $q);
        $terms = preg_split('/\s+/', trim((string) $sanitized));
        $terms = array_filter($terms, fn($t) => strlen($t) >= 2);
        $terms = array_slice($terms, 0, 5);
        if (empty($terms)) {
            $fallback = trim((string) $sanitized);
            return $fallback !== '' ? '+' . $fallback . '*' : '';
        }
        return '+' . implode('* +', $terms) . '*';
    }
}
