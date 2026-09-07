@extends('layouts.admin')

@section('page_title', 'Website Request from ' . $request->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">Website Request</h2>
                <span class="text-xs text-gray-400 dark:text-white/30">{{ $request->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
        <div class="p-6 space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                    {{ substr($request->name, 0, 1) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $request->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-white/40">{{ $request->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 glass rounded-xl border border-white/5">
                    <p class="text-xs text-gray-400 dark:text-white/30 uppercase tracking-wider font-semibold mb-2">Contact Details</p>
                    @if($request->whatsapp)
                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/60 mb-1">
                            <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp: {{ $request->whatsapp }}
                        </div>
                    @endif
                    @if($request->telegram)
                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/60">
                            <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                            Telegram: {{ $request->telegram }}
                        </div>
                    @endif
                </div>
                <div class="p-4 glass rounded-xl border border-white/5">
                    <p class="text-xs text-gray-400 dark:text-white/30 uppercase tracking-wider font-semibold mb-2">Website Type</p>
                    <span class="px-3 py-1.5 rounded-full text-sm bg-orange-500/15 text-orange-400">{{ $request->formatted_website_type }}</span>
                </div>
            </div>

            <div class="pl-4 border-l-2 border-orange-500/30">
                <p class="text-xs text-gray-400 dark:text-white/30 uppercase tracking-wider font-semibold mb-2">Description</p>
                <p class="text-gray-600 dark:text-white/70 whitespace-pre-wrap text-sm leading-relaxed">{{ $request->description }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <h3 class="text-lg font-semibold">Update Status & Notes</h3>
        </div>
        <form action="{{ route('admin.website-requests.update', $request->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 text-sm focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500">
                        <option value="new" {{ $request->status === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ $request->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="completed" {{ $request->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="closed" {{ $request->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Admin Notes</label>
                    <textarea name="notes" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 text-sm focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500" placeholder="Add internal notes about this request...">{{ old('notes', $request->notes) }}</textarea>
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="btn-primary px-6 py-2">Update Request</button>
                    <a href="{{ route('admin.website-requests.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Back to list</a>
                </div>
            </div>
        </form>
    </div>

    <div class="glass-card animate-scale-in border-red-500/20">
        <div class="p-6 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-red-400">Delete Request</h3>
                <p class="text-sm text-gray-500 dark:text-white/40">This will permanently delete this website request.</p>
            </div>
            <form action="{{ route('admin.website-requests.destroy', $request->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this website request?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-500/10 text-red-400 text-sm font-medium hover:bg-red-500/20 transition">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
