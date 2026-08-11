<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PricingService;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index(PricingService $pricing)
    {
        $all = $pricing->getAll();
        return view('admin.pricing.index', compact('all'));
    }

    public function update(Request $request, PricingService $pricing)
    {
        $validated = $request->validate([
            'subdomain.setup_fee' => 'required|integer|min:0|max:999999',
            'subdomain.free_months' => 'required|integer|min:0|max:12',
            'subdomain.maintenance_fee' => 'required|integer|min:0|max:999999',
            'subdomain.maintenance_period' => 'required|string|in:month,year',
            'subdomain.label' => 'required|string|max:255',
            'subdomain.url_example' => 'required|string|max:255',
            'custom_domain.setup_fee' => 'required|integer|min:0|max:999999',
            'custom_domain.free_months' => 'required|integer|min:0|max:12',
            'custom_domain.maintenance_fee' => 'required|integer|min:0|max:999999',
            'custom_domain.maintenance_period' => 'required|string|in:month,year',
            'custom_domain.maintenance_fee_yearly' => 'required|integer|min:0|max:999999',
            'custom_domain.maintenance_fee_yearly_normal' => 'required|integer|min:0|max:999999',
            'custom_domain.label' => 'required|string|max:255',
            'custom_domain.url_example' => 'required|string|max:255',
            'major_update' => 'required|integer|min:0|max:999999',
            'additional_update' => 'required|integer|min:0|max:999999',
            'updates.free_per_month' => 'required|integer|min:0|max:100',
        ]);

        $data = array_replace_recursive(
            $pricing->getAll(),
            $validated
        );

        $pricing->save($data);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing updated successfully.');
    }
}
