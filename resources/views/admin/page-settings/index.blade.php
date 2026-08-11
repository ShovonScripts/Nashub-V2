@extends('layouts.admin')

@section('page_title', 'Page Hero Settings')

@section('content')
<div class="glass-card animate-scale-in overflow-hidden">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Page Hero Settings</h2>
        <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Customize the hero section title, subtitle, and background image for each page.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                    <th class="pb-3 px-6 pt-3">Page</th>
                    <th class="pb-3 px-6 pt-3">Title</th>
                    <th class="pb-3 px-6 pt-3">Background</th>
                    <th class="pb-3 px-6 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $setting)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-orange-50 dark:hover:bg-orange-500/[0.03] transition-colors duration-150">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-orange-500/10 to-amber-500/5 border border-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-sm font-medium capitalize">{{ str_replace('-', ' ', $setting->page) }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="text-sm text-gray-600 dark:text-white/70">{{ $setting->title ?? '—' }}</span>
                    </td>
                    <td class="py-4 px-6">
                        @if($setting->background_image)
                        <img src="{{ asset('storage/' . $setting->background_image) }}" alt="" loading="lazy" class="w-20 h-12 rounded-lg object-cover border border-white/5">
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">None</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <a href="{{ route('admin.page-settings.edit', $setting->page) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-medium hover:bg-blue-500/10 transition-all duration-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="flex flex-col items-center justify-center py-16">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 dark:text-white/40">No page settings found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
