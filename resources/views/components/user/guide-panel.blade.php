@props(['title', 'color' => 'blue'])

@php
$colors = [
    'blue' => [
        'bg' => 'bg-blue-500/5',
        'border' => 'border-blue-500/10',
        'text' => 'text-blue-400',
        'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ],
    'green' => [
        'bg' => 'bg-green-500/5',
        'border' => 'border-green-500/10',
        'text' => 'text-green-400',
        'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ],
    'orange' => [
        'bg' => 'bg-orange-500/5',
        'border' => 'border-orange-500/10',
        'text' => 'text-orange-400',
        'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ],
    'gray' => [
        'bg' => 'bg-gray-500/5',
        'border' => 'border-gray-500/10',
        'text' => 'text-gray-400',
        'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
    ],
    'red' => [
        'bg' => 'bg-red-500/5',
        'border' => 'border-red-500/10',
        'text' => 'text-red-400',
        'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    ],
    'purple' => [
        'bg' => 'bg-purple-500/5',
        'border' => 'border-purple-500/10',
        'text' => 'text-purple-400',
        'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
    ],
];
$c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="p-4 rounded-2xl {{ $c['bg'] }} border {{ $c['border'] }}">
    <p class="font-semibold {{ $c['text'] }} flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['icon'] }}"/></svg>
        {{ $title }}
    </p>
    <div class="text-gray-600 dark:text-white/60 mt-2 space-y-1">
        {{ $slot }}
    </div>
</div>
