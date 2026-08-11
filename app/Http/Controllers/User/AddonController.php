<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\AddonUser;
use App\Models\Payment;

class AddonController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $availableAddons = Addon::active()->visibleOnCheckout()->sortable()->get();
        $ownedAddonIds = AddonUser::where('user_id', $user->id)
            ->whereNotNull('purchased_at')
            ->pluck('addon_id')
            ->toArray();
        $allOwned = $availableAddons->every(fn($a) => in_array($a->id, $ownedAddonIds, true));

        $hasPackage = Payment::where('user_id', $user->id)
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        return view('user.addons.index', compact('availableAddons', 'ownedAddonIds', 'allOwned', 'hasPackage'));
    }
}