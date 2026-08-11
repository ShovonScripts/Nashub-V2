@extends('layouts.admin')

@section('page_title', 'Edit Blog Post')

@section('content')
<div class="glass-card animate-scale-in max-w-4xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <h2 class="text-xl font-semibold">Edit: {{ $post->title }}</h2>
    </div>
    <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="title" class="block text-sm font-medium mb-2">Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-medium mb-2">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('slug') border-red-500 @enderror">
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Content *</label>
            <div class="editor-wrapper rounded-xl border border-gray-300 dark:border-white/10 overflow-hidden @error('content') border-red-500 @enderror">
                <div class="editor-toolbar flex flex-wrap items-center gap-0.5 px-2 py-2 bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-white/10">
                    <button type="button" data-cmd="bold" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Bold"><strong>B</strong></button>
                    <button type="button" data-cmd="italic" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Italic"><em>I</em></button>
                    <button type="button" data-cmd="underline" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm font-semibold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Underline"><u>U</u></button>
                    <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                    <button type="button" data-cmd="formatBlock" data-value="h2" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-bold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Heading">H2</button>
                    <button type="button" data-cmd="formatBlock" data-value="h3" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-bold text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Subheading">H3</button>
                    <button type="button" data-cmd="formatBlock" data-value="p" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Paragraph">P</button>
                    <span class="w-px h-5 bg-gray-300 dark:border-white/10 mx-1"></span>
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
                    <button type="button" data-cmd="image" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Upload image">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </button>
                    <input type="file" id="editorImageInput" accept="image/*" class="hidden">
                    <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                    <button type="button" data-cmd="undo" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Undo">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"></path></svg>
                    </button>
                    <button type="button" data-cmd="redo" class="editor-btn px-2.5 py-1.5 rounded-lg text-sm text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition" title="Redo">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"></path></svg>
                    </button>
                    <span class="w-px h-5 bg-gray-300 dark:bg-white/10 mx-1"></span>
                    <button type="button" data-cmd="html" class="editor-btn px-2.5 py-1.5 rounded-lg text-xs font-mono text-gray-600 dark:text-white/60 hover:bg-orange-500/10 hover:text-orange-500 transition ml-auto" title="Toggle HTML source">
                        &lt;/&gt;
                    </button>
                </div>
                <div id="editor" contenteditable="true" class="min-h-[400px] p-4 bg-white dark:bg-white/5 text-gray-800 dark:text-white/90 focus:outline-none text-sm leading-relaxed prose prose-sm max-w-none dark:prose-invert"></div>
                <textarea name="content" id="content" class="hidden">{{ old('content', $post->content) }}</textarea>
            </div>
            @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="excerpt" class="block text-sm font-medium mb-2">Excerpt</label>
                <textarea name="excerpt" id="excerpt" rows="3"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="featured_image" class="block text-sm font-medium mb-2">Featured Image</label>
                @if($post->featured_image)
                <div class="mb-2">
                    <img src="{{ $post->featured_image_url }}" alt="" loading="lazy" class="h-20 rounded-lg object-cover border border-white/5">
                </div>
                @endif
                <input type="file" name="featured_image" id="featured_image" accept="image/*"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-orange-500/10 file:text-orange-400 hover:file:bg-orange-500/20 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('featured_image') border-red-500 @enderror">
                @error('featured_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium mb-2">Status</label>
            <select name="status" id="status"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        <div class="border-t border-gray-200 dark:border-white/10 pt-6">
            <h3 class="text-lg font-semibold mb-4">SEO Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="meta_title" class="block text-sm font-medium mb-2">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $post->meta_title) }}"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label for="meta_keywords" class="block text-sm font-medium mb-2">Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $post->meta_keywords) }}"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="md:col-span-2">
                    <label for="meta_description" class="block text-sm font-medium mb-2">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" rows="2"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>
                <div>
                    <label for="og_title" class="block text-sm font-medium mb-2">OG Title</label>
                    <input type="text" name="og_title" id="og_title" value="{{ old('og_title', $post->og_title) }}"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label for="og_image" class="block text-sm font-medium mb-2">OG Image</label>
                    @if($post->og_image)
                    <div class="mb-2">
                        <img src="{{ $post->og_image_url }}" alt="" loading="lazy" class="h-16 rounded-lg object-cover border border-white/5">
                    </div>
                    @endif
                    <input type="file" name="og_image" id="og_image" accept="image/*"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-orange-500/10 file:text-orange-400 hover:file:bg-orange-500/20 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="md:col-span-2">
                    <label for="og_description" class="block text-sm font-medium mb-2">OG Description</label>
                    <textarea name="og_description" id="og_description" rows="2"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('og_description', $post->og_description) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="canonical_url" class="block text-sm font-medium mb-2">Canonical URL</label>
                    <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary px-6 py-2">
                <span x-show="!submitting">Update Post</span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Updating...
                </span>
            </button>
            <a href="{{ route('admin.blog.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    const editor = document.getElementById('editor');
    const textarea = document.getElementById('content');
    const wrapper = editor.closest('.editor-wrapper');
    const imageInput = document.getElementById('editorImageInput');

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

    function uploadImage(file) {
        if (!file) return;
        const formData = new FormData();
        formData.append('image', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}');

        const btn = wrapper.querySelector('[data-cmd="image"]');
        const orig = btn.innerHTML;
        btn.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-2 border-orange-500 border-t-transparent rounded-full"></span>';
        btn.style.pointerEvents = 'none';

        fetch('{{ route("admin.blog.upload-image") }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}' },
        })
        .then(r => r.json())
        .then(data => {
            if (data.url) {
                exec('insertHTML', '<img src="' + data.url + '" alt="" style="max-width:100%;height:auto;border-radius:8px;margin:12px 0;">');
                sync();
            }
        })
        .catch(() => alert('Upload failed'))
        .finally(() => {
            btn.innerHTML = orig;
            btn.style.pointerEvents = '';
        });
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
            if (cmd === 'image') { imageInput.click(); return; }
            if (cmd === 'formatBlock') {
                exec('formatBlock', '<' + value + '>');
                sync();
                return;
            }
            exec(cmd, value);
            sync();
        });
    });

    imageInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            uploadImage(this.files[0]);
            this.value = '';
        }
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
