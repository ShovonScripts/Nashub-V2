@props(['title' => 'How It Works', 'id' => 'guide', 'subtitle' => null])

<div x-data="{ {{ $id }}Open: false }">
    <button @click="{{ $id }}Open = !{{ $id }}Open" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="{{ $id }}Open ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        {{ $title }}
    </button>

    <div x-show="{{ $id }}Open" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
        <div class="space-y-5 text-sm leading-relaxed">
            @if($subtitle)
            <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">{{ $subtitle }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
