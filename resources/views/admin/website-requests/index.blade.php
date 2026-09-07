@extends('layouts.admin')

@section('page_title', 'Website Requests')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h2 class="text-xl font-semibold">Website Requests</h2>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                    class="px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 text-sm focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 w-full sm:w-64">
                <select name="status" class="px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 text-sm focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500">
                    <option value="">All Status</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-orange-500 text-white text-sm font-medium hover:bg-orange-600 transition">Filter</button>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">Name</th>
                    <th class="pb-3 px-6 font-medium">Email</th>
                    <th class="pb-3 px-6 font-medium">Contact</th>
                    <th class="pb-3 px-6 font-medium">Type</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($websiteRequests as $req)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition {{ is_null($req->read_at) ? 'bg-orange-500/5' : '' }}">
                    <td class="py-4 px-6 font-medium">{{ $req->name }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $req->email }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60 text-sm">
                        @if($req->whatsapp)
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3 h-3 text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                {{ $req->whatsapp }}
                            </span>
                        @endif
                        @if($req->whatsapp && $req->telegram)
                            <br>
                        @endif
                        @if($req->telegram)
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3 h-3 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                                {{ $req->telegram }}
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">
                        <span class="px-2 py-1 rounded-full text-xs bg-orange-500/15 text-orange-400">{{ $req->formatted_website_type }}</span>
                    </td>
                    <td class="py-4 px-6">
                        @switch($req->status)
                            @case('new')
                                <span class="px-2 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">New</span>
                                @break
                            @case('contacted')
                                <span class="px-2 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">Contacted</span>
                                @break
                            @case('completed')
                                <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Completed</span>
                                @break
                            @case('closed')
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-500/20 text-gray-400">Closed</span>
                                @break
                        @endswitch
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $req->created_at->format('d M Y, H:i') }}</td>
                    <td class="py-4 px-6">
                        <a href="{{ route('admin.website-requests.show', $req->id) }}" class="text-blue-400 hover:underline text-sm">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 px-6 text-center text-gray-400 dark:text-white/30">No website requests yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($websiteRequests->hasPages())
    <div class="p-4 border-t border-gray-200 dark:border-white/10">
        {{ $websiteRequests->links() }}
    </div>
    @endif
</div>
@endsection
