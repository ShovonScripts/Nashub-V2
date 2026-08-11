@extends('layouts.admin')

@section('page_title', 'Create Add-on')

@section('content')
<div class="glass-card animate-scale-in max-w-2xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Create New Add-on</h2>
    </div>
    <form action="{{ route('admin.addons.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium mb-2">Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. AI Chatbot"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('name') border-red-500 @enderror"
                    oninput="autoGenerateKey(this.value)">
                @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="key" class="block text-sm font-medium mb-2">Unique Key <span class="text-red-400">*</span></label>
                <input type="text" name="key" id="key" value="{{ old('key') }}" placeholder="Auto-generated from name"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('key') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Auto-generated from name. Edit if needed. Use lowercase and underscores only.</p>
                @error('key')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-2">Description</label>
            <textarea name="description" id="description" rows="3" placeholder="Describe what this add-on does"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description') }}</textarea>
            @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="image" class="block text-sm font-medium mb-2">Image</label>
            <input type="file" name="image" id="image" accept="image/jpg,image/jpeg,image/png,image/webp,image/svg+xml"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-sm file:font-medium hover:file:bg-orange-600">
            <p class="text-xs text-gray-500 mt-1">Optional. JPG, PNG, WebP, SVG. Max 2MB.</p>
            @error('image')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-sm font-medium mb-2">Regular Price (pence) <span class="text-red-400">*</span></label>
                <div class="relative">
                    <input type="number" name="price" id="price" value="{{ old('price', 0) }}" required min="0"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('price') border-red-500 @enderror"
                        oninput="updatePricePreview()">
                    <span id="pricePreview" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 dark:text-white/30 pointer-events-none">= £0.00</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Enter amount in pence. A Stripe Price will be created automatically for paid add-ons.</p>
                @error('price')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="offer_price" class="block text-sm font-medium mb-2">Offer Price (pence)</label>
                <input type="number" name="offer_price" id="offer_price" value="{{ old('offer_price') }}" min="0"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('offer_price') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Set to 0 for free. Leave empty for no offer.</p>
                @error('offer_price')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="offer_starts_at" class="block text-sm font-medium mb-2">Offer Start Date</label>
                <input type="datetime-local" name="offer_starts_at" id="offer_starts_at" value="{{ old('offer_starts_at') }}"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                @error('offer_starts_at')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="offer_ends_at" class="block text-sm font-medium mb-2">Offer End Date</label>
                <input type="datetime-local" name="offer_ends_at" id="offer_ends_at" value="{{ old('offer_ends_at') }}"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                @error('offer_ends_at')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-medium mb-2">Display Order</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('sort_order')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-orange-500 focus:ring-orange-500">
                <label for="is_active" class="text-sm">Active (users can purchase)</label>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="show_on_checkout" id="show_on_checkout" value="1" {{ old('show_on_checkout', true) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-orange-500 focus:ring-orange-500">
                <label for="show_on_checkout" class="text-sm">Show on checkout page</label>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-6 py-2">Create Add-on</button>
            <a href="{{ route('admin.addons.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
function slugify(text) {
    return text.toLowerCase()
        .replace(/[^a-z0-9\s_-]/g, '')
        .replace(/[\s_-]+/g, '_')
        .replace(/^_+|_+$/g, '');
}

const nameInput = document.getElementById('name');
const keyInput = document.getElementById('key');

let keyManuallyEdited = false;
let lastAutoKey = '';

keyInput.addEventListener('input', function() {
    if (this.value === lastAutoKey) {
        keyManuallyEdited = false;
    } else {
        keyManuallyEdited = true;
    }
});

nameInput.addEventListener('input', function() {
    if (keyManuallyEdited) return;
    const key = slugify(this.value);
    lastAutoKey = key;
    keyInput.value = key;
});

// Init: auto-generate if key is empty on load
if (!keyInput.value.trim()) {
    const initialKey = slugify(nameInput.value);
    lastAutoKey = initialKey;
    keyInput.value = initialKey;
}

function updatePricePreview() {
    const price = parseInt(document.getElementById('price').value) || 0;
    const preview = document.getElementById('pricePreview');
    if (preview) preview.textContent = '= £' + (price / 100).toFixed(2);
}

const startInput = document.getElementById('offer_starts_at');
const endInput = document.getElementById('offer_ends_at');

function validateDates() {
    if (startInput && endInput && startInput.value && endInput.value && endInput.value < startInput.value) {
        endInput.setCustomValidity('End date must be after start date');
    } else {
        if (endInput) endInput.setCustomValidity('');
    }
}

if (startInput) startInput.addEventListener('change', validateDates);
if (endInput) endInput.addEventListener('change', validateDates);
</script>
@endpush