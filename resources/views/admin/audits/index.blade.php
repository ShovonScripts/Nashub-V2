@extends('layouts.admin')

@section('page_title', 'Audit Log')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Admin Activity Log</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-4 font-medium">Time</th>
                    <th class="pb-3 px-4 font-medium">Admin</th>
                    <th class="pb-3 px-4 font-medium">Action</th>
                    <th class="pb-3 px-4 font-medium">Model</th>
                    <th class="pb-3 px-4 font-medium">ID</th>
                    <th class="pb-3 px-4 font-medium">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audits as $audit)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition text-sm">
                    <td class="py-3 px-4 text-gray-500 dark:text-white/50 whitespace-nowrap">{{ $audit->created_at->format('d M H:i') }}</td>
                    <td class="py-3 px-4">{{ $audit->admin?->name ?? 'Unknown' }}</td>
                    <td class="py-3 px-4 font-mono text-xs text-orange-400">{{ $audit->action }}</td>
                    <td class="py-3 px-4 text-gray-600 dark:text-white/60">{{ class_basename($audit->model_type ?? '') }}</td>
                    <td class="py-3 px-4 text-gray-500 dark:text-white/50">{{ $audit->model_id ?? '—' }}</td>
                    <td class="py-3 px-4 text-gray-500 dark:text-white/50 font-mono text-xs">{{ $audit->ip_address }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 dark:text-white/30">No audit records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($audits->hasPages())
    <div class="p-6">
        {{ $audits->links() }}
    </div>
    @endif
</div>
@endsection
