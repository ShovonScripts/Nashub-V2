<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\AddonUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Stripe\StripeClient;

class AddonController extends Controller
{
    public function index()
    {
        $addons = Addon::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.addons.index', compact('addons'));
    }

    public function create()
    {
        return view('admin.addons.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'nullable|string|max:255|unique:addons,key|regex:/^[a-z0-9_-]+$/',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'price' => 'required|integer|min:0',
            'offer_price' => 'nullable|integer|min:0',
            'offer_starts_at' => 'nullable|date',
            'offer_ends_at' => 'nullable|date|after_or_equal:offer_starts_at',
            'is_active' => 'sometimes|boolean',
            'show_on_checkout' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_checkout'] = $request->boolean('show_on_checkout');

        $effectivePrice = $data['offer_price'] !== null && $data['offer_starts_at'] && $data['offer_ends_at']
            ? $data['offer_price'] : $data['price'];

        if ($effectivePrice > 0) {
            try {
                $stripe = new StripeClient(config('cashier.secret'));
                $product = $stripe->products->create([
                    'name' => $data['name'],
                    'description' => $data['description'],
                ]);
                $stripePrice = $stripe->prices->create([
                    'product' => $product->id,
                    'unit_amount' => $effectivePrice,
                    'currency' => config('cashier.currency'),
                ]);
                $data['stripe_price_id'] = $stripePrice->id;
            } catch (\Exception $e) {
                return back()->withErrors(['error' => 'Failed to create Stripe Price: ' . $e->getMessage()])
                    ->withInput();
            }
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('addons', 'public');
        }

        if (empty($data['key'])) {
            $data['key'] = $this->generateUniqueKey($data['name']);
        }

        Addon::create($data);

        return redirect()->route('admin.addons.index')
            ->with('success', 'Add-on created successfully.');
    }

    public function edit($id)
    {
        $addon = Addon::findOrFail($id);
        return view('admin.addons.edit', compact('addon'));
    }

    public function update(Request $request, $id)
    {
        $addon = Addon::findOrFail($id);

        $data = $request->validate([
            'key' => 'required|string|max:255|regex:/^[a-z0-9_-]+$/|unique:addons,key,' . $addon->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'price' => 'required|integer|min:0',
            'offer_price' => 'nullable|integer|min:0',
            'offer_starts_at' => 'nullable|date',
            'offer_ends_at' => 'nullable|date|after_or_equal:offer_starts_at',
            'is_active' => 'sometimes|boolean',
            'show_on_checkout' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_checkout'] = $request->boolean('show_on_checkout');

        $effectivePrice = $data['offer_price'] !== null && $data['offer_starts_at'] && $data['offer_ends_at']
            ? $data['offer_price'] : $data['price'];

        $oldEffectivePrice = $addon->offer_price !== null && $addon->offer_starts_at && $addon->offer_ends_at
            ? $addon->offer_price : $addon->price;

        $needsNewPrice = $effectivePrice > 0 && (
            !$addon->stripe_price_id || $effectivePrice !== $oldEffectivePrice
        );

        if ($needsNewPrice) {
            try {
                $stripe = new StripeClient(config('cashier.secret'));
                $productId = null;

                if ($addon->stripe_price_id) {
                    try {
                        $currentPrice = $stripe->prices->retrieve($addon->stripe_price_id);
                        $productId = $currentPrice->product;
                    } catch (\Exception $e) {
                        $productId = null;
                    }
                }

                if (!$productId) {
                    $product = $stripe->products->create([
                        'name' => $data['name'],
                        'description' => $data['description'],
                    ]);
                    $productId = $product->id;
                }

                $stripePrice = $stripe->prices->create([
                    'product' => $productId,
                    'unit_amount' => $effectivePrice,
                    'currency' => config('cashier.currency'),
                ]);
                $data['stripe_price_id'] = $stripePrice->id;
            } catch (\Exception $e) {
                return back()->withErrors(['error' => 'Failed to create Stripe Price: ' . $e->getMessage()])
                    ->withInput();
            }
        }

        if ($request->hasFile('image')) {
            // Auto-delete the file that is being replaced
            if ($addon->image && Storage::disk('public')->exists($addon->image)) {
                Storage::disk('public')->delete($addon->image);
            }
            $data['image'] = $request->file('image')->store('addons', 'public');
        }

        $addon->update($data);

        return redirect()->route('admin.addons.index')
            ->with('success', 'Add-on updated successfully.');
    }

    public function purchasers($id)
    {
        $addon = Addon::findOrFail($id);
        $purchasers = AddonUser::where('addon_id', $addon->id)
            ->with(['user', 'payment'])
            ->orderBy('purchased_at', 'desc')
            ->paginate(20);

        return view('admin.addons.purchasers', compact('addon', 'purchasers'));
    }

    public function destroy($id)
    {
        $addon = Addon::findOrFail($id);

        // The Addon model's deleting hook removes the image file.
        $addon->delete();

        return back()->with('success', 'Add-on removed.');
    }

    private function generateUniqueKey(string $name): string
    {
        $base = strtolower(preg_replace('/[^a-z0-9]+/', '_', $name));
        $base = trim($base, '_');
        $key = $base;
        $i = 1;
        while (Addon::where('key', $key)->exists()) {
            $key = $base . '_' . $i++;
        }
        return $key;
    }

    public function toggleActive($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->update(['is_active' => !$addon->is_active]);

        return back()->with('success', $addon->is_active ? 'Add-on enabled.' : 'Add-on disabled.');
    }

    public function toggleCheckout($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->update(['show_on_checkout' => !$addon->show_on_checkout]);

        return back()->with('success', $addon->show_on_checkout ? 'Add-on visible on checkout.' : 'Add-on hidden from checkout.');
    }
}