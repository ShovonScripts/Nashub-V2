@extends('layouts.admin')

@section('page_title', 'Message from ' . $submission->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Original Message --}}
    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">{{ $submission->subject }}</h2>
                <span class="text-xs text-gray-400 dark:text-white/30">{{ $submission->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                    {{ substr($submission->name, 0, 1) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $submission->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-white/40">{{ $submission->email }}</p>
                </div>
            </div>
            <div class="pl-4 border-l-2 border-orange-500/30">
                <p class="text-gray-600 dark:text-white/70 whitespace-pre-wrap text-sm leading-relaxed">{{ $submission->message }}</p>
                @if($submission->attachment_path)
                    <div class="mt-4">
                        <a href="{{ asset('storage/'.$submission->attachment_path) }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm transition bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            View Attachment
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Previous Reply --}}
    @if($submission->replied_at && $submission->reply_message)
    <div class="glass-card animate-scale-in border-green-500/20">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <div class="flex items-center gap-2 text-green-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <h3 class="font-semibold">Reply Sent</h3>
                <span class="text-xs text-gray-400 dark:text-white/30 ml-auto">{{ $submission->replied_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
        <div class="p-6">
            <div class="p-4 bg-green-500/5 rounded-2xl border border-green-500/10">
                {{ $submission->reply_message }}
            </div>
        </div>
    </div>
    @endif

    {{-- Reply Form --}}
    @if(!$submission->replied_at)
    <div class="glass-card animate-scale-in" x-data="mailEditor()">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <h3 class="text-lg font-semibold">Send Reply</h3>
        </div>
        <form action="{{ route('admin.contact-submissions.reply', $submission->id) }}" method="POST">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2">To</label>
                    <input type="text" value="{{ $submission->name }} <{{ $submission->email }}>" disabled
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-gray-50 dark:bg-white/5 text-gray-500 dark:text-white/50 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Subject</label>
                    <input type="text" value="Re: {{ $submission->subject }}" disabled
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-gray-50 dark:bg-white/5 text-gray-500 dark:text-white/50 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Message *</label>
                    <div class="editor-wrapper rounded-xl border border-gray-300 dark:border-white/10 overflow-hidden @error('reply_message') border-red-500 @enderror">
                        <div class="editor-toolbar flex flex-wrap items-center gap-0.5 px-2 py-2 bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-white/10">
                            <button type="button" data-cmd="bold" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Bold"><strong>B</strong></button>
                            <button type="button" data-cmd="italic" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Italic"><em>I</em></button>
                            <button type="button" data-cmd="underline" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Underline"><u>U</u></button>
                            <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                            <button type="button" data-cmd="formatBlock" data-value="h2" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-bold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Heading">H2</button>
                            <button type="button" data-cmd="formatBlock" data-value="h3" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-bold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Subheading">H3</button>
                            <button type="button" data-cmd="formatBlock" data-value="p" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Paragraph">P</button>
                            <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                            <button type="button" data-cmd="insertUnorderedList" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Bullet list">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                            </button>
                            <button type="button" data-cmd="insertOrderedList" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Numbered list">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                            </button>
                            <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                            <button type="button" data-cmd="link" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Insert link">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            </button>
                            <button type="button" data-cmd="unlink" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Remove link">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                            <button type="button" data-cmd="html" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-mono text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition ml-auto" title="Toggle HTML source">
                                &lt;/&gt;
                            </button>
                        </div>
                        <div id="replyEditor" contenteditable="true" class="min-h-[300px] p-4 bg-white dark:bg-white/5 text-gray-800 dark:text-white/90 focus:outline-none text-sm leading-relaxed prose prose-sm max-w-none dark:prose-invert"></div>
                        <textarea name="reply_message" id="replyMessage" class="hidden">{{ old('reply_message') }}</textarea>
                    </div>
                    @error('reply_message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="btn-primary px-6 py-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Send Reply
                    </button>
                    <a href="{{ route('admin.contact-submissions.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    const editor = document.getElementById('replyEditor');
    const textarea = document.getElementById('replyMessage');
    const wrapper = editor?.closest('.editor-wrapper');

    if (!editor) return;

    if (textarea.value) {
        editor.innerHTML = textarea.value;
    }

    function exec(cmd, value = null) {
        document.execCommand(cmd, false, value);
        editor.focus();
    }

    function sync() {
        textarea.value = editor.innerHTML;
    }

    function toggleHtml() {
        const htmlMode = editor.dataset.html === 'true';
        if (htmlMode) {
            editor.innerHTML = textarea.value;
            editor.removeAttribute('data-html');
            editor.contentEditable = 'true';
        } else {
            textarea.value = editor.innerText;
            editor.innerHTML = textarea.value;
            editor.contentEditable = 'false';
            editor.dataset.html = 'true';
        }
    }

    wrapper.querySelectorAll('[data-cmd]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cmd = this.dataset.cmd;
            const value = this.dataset.value || null;

            if (cmd === 'html') { toggleHtml(); return; }
            if (cmd === 'link') {
                const url = prompt('Enter URL:', 'https://');
                if (url) exec('createLink', url);
                sync();
                return;
            }
            if (cmd === 'formatBlock') {
                exec('formatBlock', '<' + value + '>');
                sync();
                return;
            }
            exec(cmd, value);
            sync();
        });
    });

    editor.addEventListener('input', sync);
    editor.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            exec('insertHTML', '&emsp;');
        }
    });

    editor.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/html')
            || (e.clipboardData || window.clipboardData).getData('text/plain');
        exec('insertHTML', text);
    });

    document.querySelector('form').addEventListener('submit', sync);
});
</script>
@endpush
