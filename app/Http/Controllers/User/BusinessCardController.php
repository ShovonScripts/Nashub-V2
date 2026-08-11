<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class BusinessCardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user->profile;

        $portfolioUrl = $profile?->portfolio_url;
        $fullName = $profile?->full_name ?? $user->name;

        $appName = config('app.name');

        return view('user.business-card.index', compact(
            'portfolioUrl',
            'fullName',
            'appName'
        ));
    }
}
