<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->get();
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code|regex:/^[A-Za-z0-9_-]+$/',
            'discount_percent' => 'required|integer|min:1|max:100',
            'min_amount' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'sometimes|boolean',
            'payment_types' => 'required|array|min:1',
            'payment_types.*' => 'required|string|in:setup_fee,maintenance,addon_purchase,additional_update',
            'domain_types' => 'sometimes|array',
            'domain_types.*' => 'string|in:subdomain,custom_domain',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $coupon = Coupon::create([
            'code' => strtoupper($data['code']),
            'discount_percent' => $data['discount_percent'],
            'min_amount' => $data['min_amount'],
            'expires_at' => $data['expires_at'],
            'max_uses' => $data['max_uses'],
            'is_active' => $data['is_active'],
        ]);

        $coupon->paymentTypePivots()->createMany(
            collect($data['payment_types'])->map(fn($pt) => ['payment_type' => $pt])->toArray()
        );

        if (!empty($data['domain_types'])) {
            $coupon->domainTypePivots()->createMany(
                collect($data['domain_types'])->map(fn($dt) => ['domain_type' => $dt])->toArray()
            );
        }

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    public function edit($id)
    {
        $coupon = Coupon::with('paymentTypePivots', 'domainTypePivots')->findOrFail($id);
        $selectedTypes = $coupon->paymentTypePivots->pluck('payment_type')->toArray();
        $selectedDomains = $coupon->domainTypePivots->pluck('domain_type')->toArray();
        return view('admin.coupons.edit', compact('coupon', 'selectedTypes', 'selectedDomains'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $request->validate([
            'code' => 'required|string|max:50|regex:/^[A-Za-z0-9_-]+$/|unique:coupons,code,' . $coupon->id,
            'discount_percent' => 'required|integer|min:1|max:100',
            'min_amount' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'sometimes|boolean',
            'payment_types' => 'required|array|min:1',
            'payment_types.*' => 'required|string|in:setup_fee,maintenance,addon_purchase,additional_update',
            'domain_types' => 'sometimes|array',
            'domain_types.*' => 'string|in:subdomain,custom_domain',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $coupon->update([
            'code' => strtoupper($data['code']),
            'discount_percent' => $data['discount_percent'],
            'min_amount' => $data['min_amount'],
            'expires_at' => $data['expires_at'],
            'max_uses' => $data['max_uses'],
            'is_active' => $data['is_active'],
        ]);

        $coupon->paymentTypePivots()->whereNotIn('payment_type', $data['payment_types'])->delete();
        foreach ($data['payment_types'] as $pt) {
            $coupon->paymentTypePivots()->firstOrCreate(['payment_type' => $pt]);
        }

        $domainTypes = $data['domain_types'] ?? [];
        $coupon->domainTypePivots()->whereNotIn('domain_type', $domainTypes)->delete();
        foreach ($domainTypes as $dt) {
            $coupon->domainTypePivots()->firstOrCreate(['domain_type' => $dt]);
        }

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    public function toggleActive($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update(['is_active' => !$coupon->is_active]);

        return back()->with('success', $coupon->is_active ? 'Coupon enabled.' : 'Coupon disabled.');
    }
}
