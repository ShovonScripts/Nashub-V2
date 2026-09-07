@extends('layouts.user')

@section('page_title', 'Create Support Ticket')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{ stShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Create Support Ticket</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Submit your support request and our team will respond as soon as possible.</p>
            </div>
            <button @click="stShowGuide = !stShowGuide" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group">
                <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="stShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                How It Works
            </button>
        </div>

        <div x-show="stShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-4 text-sm leading-relaxed">
                <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">How Support Tickets Work</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                        <p class="font-semibold text-blue-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            What are Support Tickets?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-1">Contact our team directly for billing issues, technical problems, account questions, or anything else.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                        <p class="font-semibold text-gray-400 dark:text-white/70 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Tips for a Fast Response
                        </p>
                        <ul class="space-y-1 text-gray-600 dark:text-white/60">
                            <li>Choose the correct category so your ticket reaches the right team.</li>
                            <li>Provide detailed information about your issue.</li>
                            <li>Attach screenshots or files if they help explain the problem.</li>
                        </ul>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        What Happens After Submitting?
                    </p>
                    <p class="text-gray-600 dark:text-white/60 mt-1">Once submitted, our team will review your ticket and respond. You will receive an email notification when we reply. You can track all your tickets from your dashboard.</p>
                </div>

                <div class="p-4 rounded-2xl bg-orange-500/5 border border-orange-500/10">
                    <p class="font-semibold text-orange-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        File Attachment Limits
                    </p>
                    <p class="text-gray-600 dark:text-white/60 mt-1">
                        <strong>Max file size:</strong> 5MB per file<br>
                        <strong>Allowed types:</strong> JPG, PNG, GIF, PDF, DOC, DOCX, TXT<br>
                        <strong>Max files:</strong> 3 attachments per ticket<br><br>
                        <span class="text-xs text-gray-500 dark:text-white/40">Tip: Compress images before uploading. For large files, use a file sharing service and paste the link in your message.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="glass-card p-4 border-red-500/20 bg-red-500/5">
            <ul class="list-disc pl-5 text-red-400 space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glass-card p-5 sm:p-8">
        <form action="{{ route('user.support-tokens.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Subject *</label>
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Enter ticket subject" required maxlength="255"
                    class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Category *</label>
                    <select name="category" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                        <option value="Billing" {{ old('category') === 'Billing' ? 'selected' : '' }}>Billing</option>
                        <option value="Technical" {{ old('category') === 'Technical' ? 'selected' : '' }}>Technical</option>
                        <option value="Account" {{ old('category') === 'Account' ? 'selected' : '' }}>Account</option>
                        <option value="Other" {{ old('category') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Priority *</label>
                    <select name="priority" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Message *</label>
                <textarea name="message" rows="7" placeholder="Describe your issue in detail..." required
                    class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30">{{ old('message') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Attachment <span class="text-sm text-gray-500 dark:text-white/40">(Optional)</span></label>
                <input type="file" name="attachment"
                    class="block w-full text-sm text-gray-600 dark:text-gray-300
                    file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                    file:bg-orange-500 file:text-white hover:file:bg-orange-600 cursor-pointer">
            </div>

            <div class="flex flex-col sm:flex-row gap-4 pt-2">
                <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full sm:w-auto px-8 py-3 text-center">
                    <span x-show="!submitting">Create Ticket</span>
                    <span x-show="submitting" class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Submitting...
                    </span>
                </button>
                <a href="{{ route('user.support-tokens.index') }}" class="btn-secondary w-full sm:w-auto text-center px-8 py-3">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
