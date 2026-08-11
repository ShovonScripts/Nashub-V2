@extends('layouts.admin')

@section('page_title', 'Add-ons')

@section('content')
<div class="glass-card animate-scale-in overflow-hidden">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">All Add-ons</h2>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5">{{ $addons->count() }} add-on(s)</p>
        </div>
        <a href="{{ route('admin.addons.create') }}" class="btn-primary text-sm px-4 py-2 inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Add-on
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                    <th class="pb-3 px-6 pt-3">Add-on</th>
                    <th class="pb-3 px-6 pt-3 text-center w-16">Order</th>
                    <th class="pb-3 px-6 pt-3">Image</th>
                    <th class="pb-3 px-6 pt-3">Key</th>
                    <th class="pb-3 px-6 pt-3">Status</th>
                    <th class="pb-3 px-6 pt-3">Pricing</th>
                    <th class="pb-3 px-6 pt-3">Offer Ends</th>
                    <th class="pb-3 px-6 pt-3">Checkout</th>
                    <th class="pb-3 px-6 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($addons as $addon)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-orange-50 dark:hover:bg-orange-500/[0.03] transition-colors duration-150">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-orange-500/10 to-amber-500/5 border border-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium">{{ $addon->name }}</span>
                                    @if($addon->has_active_offer)
                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-purple-500/15 text-purple-500 dark:text-purple-400">Sale</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md text-xs font-mono font-semibold bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-white/40">{{ $addon->sort_order }}</span>
                    </td>
                    <td class="py-4 px-6">
                        @if($addon->image)
                        <img src="{{ asset('storage/' . $addon->image) }}" alt="{{ $addon->name }}" loading="lazy" class="w-10 h-10 rounded-lg object-cover border border-white/5">
                        @else
                        <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <code class="text-xs font-mono px-1.5 py-0.5 rounded bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-white/50">{{ $addon->key }}</code>
                    </td>
                    <td class="py-4 px-6">
                        <form action="{{ route('admin.addons.toggle-active', $addon->id) }}" method="POST">
                            @csrf
                            <div class="flex items-center gap-2">
                                <button type="submit" class="relative inline-flex h-5 w-9 items-center rounded-full transition-all duration-300 {{ $addon->is_active ? 'bg-emerald-500' : 'bg-red-500' }}">
                                    <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transition-all duration-300 {{ $addon->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                </button>
                                <span class="text-xs {{ $addon->is_active ? 'text-emerald-600 dark:text-emerald-400 font-medium' : 'text-red-500 dark:text-red-400 font-medium' }}">{{ $addon->is_active ? 'Active' : 'Inactive' }}</span>
                            </div>
                        </form>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-2">
                            @if($addon->has_active_offer)
                                <span class="text-sm font-semibold text-purple-600 dark:text-purple-400">{{ $addon->formatted_effective_price }}</span>
                                <span class="text-xs text-gray-400 dark:text-gray-500 line-through">{{ $addon->formatted_price }}</span>
                            @else
                                <span class="text-sm font-semibold">{{ $addon->formatted_price }}</span>
                                @if($addon->offer_price !== null && $addon->offer_ends_at && $addon->offer_ends_at->isPast())
                                    <span class="text-xs text-gray-400 dark:text-gray-500 line-through">{{ $addon->formatted_offer_price }}</span>
                                @endif
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        @if($addon->offer_ends_at)
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs text-gray-600 dark:text-white/60">{{ $addon->offer_ends_at->format('d M Y') }}</span>
                                @if($addon->offer_ends_at->isPast() && !$addon->has_active_offer)
                                <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-red-500/15 text-red-500 dark:text-red-400">Expired</span>
                                @endif
                            </div>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <form action="{{ route('admin.addons.toggle-checkout', $addon->id) }}" method="POST">
                            @csrf
                            <div class="flex items-center gap-2">
                                <button type="submit" class="relative inline-flex h-5 w-9 items-center rounded-full transition-all duration-300 {{ $addon->show_on_checkout ? 'bg-emerald-500' : 'bg-red-500' }}">
                                    <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transition-all duration-300 {{ $addon->show_on_checkout ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                </button>
                                <span class="text-xs {{ $addon->show_on_checkout ? 'text-emerald-600 dark:text-emerald-400 font-medium' : 'text-red-500 dark:text-red-400 font-medium' }}">{{ $addon->show_on_checkout ? 'Visible' : 'Hidden' }}</span>
                            </div>
                        </form>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.addons.purchasers', $addon->id) }}"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-orange-500/20 text-orange-600 dark:text-orange-400 text-xs font-medium hover:bg-orange-500/10 hover:border-orange-500/30 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                                Users
                            </a>
                            <a href="{{ route('admin.addons.edit', $addon->id) }}"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-medium hover:bg-blue-500/10 hover:border-blue-500/30 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.addons.destroy', $addon->id) }}" method="POST" class="inline-flex">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this add-on?')"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-medium hover:bg-red-500/10 hover:border-red-500/30 transition-all duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="flex flex-col items-center justify-center py-16">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 dark:text-white/40">No add-ons yet</p>
                            <p class="text-xs text-gray-400 dark:text-white/20 mt-1">Create your first add-on to get started.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection