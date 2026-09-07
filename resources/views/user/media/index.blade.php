@extends('layouts.user')

@section('page_title', 'Media Library')

@section('content')
<div class="space-y-6" x-data="{ mediaShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Media Library</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Upload and manage your profile images, CV, and project files</p>
            </div>
            <button @click="mediaShowGuide = !mediaShowGuide" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group self-start">
                <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="mediaShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                How It Works
            </button>
        </div>

        <div x-show="mediaShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-5 text-sm leading-relaxed">
                <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">File Types & Limits</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-blue-500/20">
                        <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <p class="font-semibold text-blue-400 text-xs">Avatar</p>
                        <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Max 2MB<br>JPG, PNG, WebP</p>
                        <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Profile picture</p>
                    </div>
                    <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-green-500/20">
                        <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="font-semibold text-green-400 text-xs">CV / Resume</p>
                        <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Max 5MB<br>PDF, DOC, DOCX</p>
                        <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Your CV file</p>
                    </div>
                    <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-purple-500/20">
                        <div class="w-8 h-8 rounded-full bg-purple-500/20 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="font-semibold text-purple-400 text-xs">Project Image</p>
                        <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Max 3MB<br>JPG, PNG, WebP, PDF</p>
                        <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Screenshots or documents</p>
                    </div>
                    <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-pink-500/20">
                        <div class="w-8 h-8 rounded-full bg-pink-500/20 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="font-semibold text-pink-400 text-xs">Gallery Image</p>
                        <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Max 3MB<br>JPG, PNG, WebP, PDF</p>
                        <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Gallery photos or documents</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                        <p class="font-semibold text-green-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            How to Use Files
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2"><strong>1.</strong> Upload files here<br><strong>2.</strong> Go to My Profile → Edit<br><strong>3.</strong> Attach files to your profile sections<br><strong>4.</strong> Files will appear on your portfolio</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                        <p class="font-semibold text-gray-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                            File Tips
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">• Use JPG or PNG for photos (WebP also works)<br>• Keep images under 2MB for faster loading<br>• CV should be PDF format for best results<br>• Name files clearly for easy identification</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card p-5 sm:p-6" x-data="uploader()">
        <h3 class="text-base sm:text-lg font-semibold mb-5">Upload New File</h3>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">File Type *</label>
            <select x-model="fileType" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white text-sm">
                <option value="avatar">Avatar (max 2MB)</option>
                <option value="cv">CV/Resume (max 5MB)</option>
                <option value="project_image">Project Image (max 3MB)</option>
                <option value="gallery">Gallery Image (max 3MB)</option>
            </select>
        </div>

        <div @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="handleDrop($event)"
             :class="dragging ? 'border-orange-400 bg-orange-500/5' : 'border-dashed border-gray-300 dark:border-white/20'"
             class="relative border-2 rounded-2xl p-8 text-center transition-all cursor-pointer hover:border-orange-400/50"
             @click="$refs.fileInput.click()">

            <template x-if="!filePreview">
                <div>
                    <svg class="w-10 h-10 mx-auto text-gray-400 dark:text-white/30 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-sm text-gray-500 dark:text-white/50">
                        <span class="text-orange-400 font-medium">Click to browse</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-400 dark:text-white/30 mt-1">JPG, PNG, WebP, PDF, DOC, DOCX</p>
                </div>
            </template>
            <template x-if="filePreview">
                <div class="space-y-3">
                    <img :src="filePreview" class="max-h-32 mx-auto rounded-xl object-contain">
                    <p class="text-sm font-medium text-gray-700 dark:text-white/70 truncate max-w-xs mx-auto" x-text="fileName"></p>
                    <p class="text-xs text-gray-500 dark:text-white/40" x-text="fileSize"></p>
                </div>
            </template>

            <input type="file" name="file" x-ref="fileInput" @change="handleFileSelect($event)" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx" class="hidden">
        </div>

        <template x-if="uploadProgress > 0">
            <div class="mt-4">
                <div class="w-full bg-gray-200 dark:bg-white/10 rounded-full h-2.5 overflow-hidden">
                    <div class="h-full bg-orange-500 rounded-full transition-all duration-300" :style="'width: ' + uploadProgress + '%'"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-white/40 mt-1 text-right" x-text="uploadProgress + '%'"></p>
            </div>
        </template>

        <template x-if="uploadMessage">
            <div class="mt-4 text-sm" :class="uploadError ? 'text-red-500' : 'text-green-500'" x-text="uploadMessage"></div>
        </template>

        <button @click="upload()" :disabled="!selectedFile || uploading"
                class="btn-primary w-full mt-4" :class="{ 'opacity-50 cursor-not-allowed': !selectedFile || uploading }">
            <template x-if="!uploading">
                <span>
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Upload
                </span>
            </template>
            <template x-if="uploading">
                <span>Uploading...</span>
            </template>
        </button>
    </div>

    @push('scripts')
    <script nonce="{{ $cspNonce }}">
    function uploader() {
        return {
            selectedFile: null,
            filePreview: null,
            fileName: '',
            fileSize: '',
            fileType: 'project_image',
            dragging: false,
            uploading: false,
            uploadProgress: 0,
            uploadMessage: '',
            uploadError: false,

            handleFileSelect(event) {
                this.processFile(event.target.files[0]);
            },

            handleDrop(event) {
                this.dragging = false;
                this.processFile(event.dataTransfer.files[0]);
            },

            processFile(file) {
                if (!file) return;
                this.selectedFile = file;
                this.fileName = file.name;
                this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
                this.uploadMessage = '';
                this.uploadProgress = 0;

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.filePreview = e.target.result; };
                    reader.readAsDataURL(file);
                } else {
                    this.filePreview = null;
                }
            },

            upload() {
                if (!this.selectedFile || this.uploading) return;

                this.uploading = true;
                this.uploadProgress = 0;
                this.uploadMessage = '';
                this.uploadError = false;

                const formData = new FormData();
                formData.append('file', this.selectedFile);
                formData.append('file_type', this.fileType);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                axios.post('{{ route('user.media.store') }}', formData, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    onUploadProgress: (progressEvent) => {
                        this.uploadProgress = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    }
                }).then(() => {
                    this.uploadMessage = 'Upload successful! Refreshing...';
                    this.uploadError = false;
                    setTimeout(() => window.location.reload(), 1000);
                }).catch((error) => {
                    this.uploading = false;
                    this.uploadProgress = 0;
                    this.uploadError = true;
                    if (error.response?.data?.errors?.file) {
                        this.uploadMessage = error.response.data.errors.file[0];
                    } else if (error.response?.data?.message) {
                        this.uploadMessage = error.response.data.message;
                    } else if (error.response?.data?.error) {
                        this.uploadMessage = error.response.data.error;
                    } else {
                        this.uploadMessage = 'Upload failed. Please try again.';
                    }
                });
            }
        };
    }
    </script>
    @endpush

    <div class="glass-card p-5 sm:p-6" x-data="{ previewUrl: null, previewName: '', deleteId: null, deleteName: '' }">
        <h3 class="text-base sm:text-lg font-semibold mb-5">Your Files ({{ $media->count() }})</h3>

        {{-- Image Preview Modal --}}
        <div x-show="previewUrl" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" @click.self="previewUrl = null" x-transition:enter="transition-all ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-all ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="relative max-w-3xl w-full glass-strong rounded-3xl p-2 animate-scale-in" @click.away="previewUrl = null">
                <button @click="previewUrl = null" class="absolute -top-3 -right-3 w-10 h-10 rounded-full bg-gray-900/80 text-white flex items-center justify-center hover:bg-gray-900 transition z-10 shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <img :src="previewUrl" :alt="previewName" loading="lazy" class="w-full max-h-[70vh] object-contain rounded-2xl">
                <p class="text-center text-sm text-white/70 mt-3 pb-2 font-medium" x-text="previewName"></p>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="deleteId" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" @click.self="deleteId = null" x-transition:enter="transition-all ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-all ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="relative max-w-sm w-full glass-strong rounded-3xl p-6 animate-scale-in" @click.away="deleteId = null">
                <div class="text-center">
                    <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Delete File</h3>
                    <p class="text-sm text-gray-500 dark:text-white/50 mb-1">Are you sure you want to delete</p>
                    <p class="text-sm font-medium text-gray-700 dark:text-white/70 truncate" x-text="deleteName"></p>
                    <p class="text-xs text-gray-400 dark:text-white/30 mt-1">This action cannot be undone.</p>
                    <div class="flex gap-3 mt-6">
                        <button @click="deleteId = null" class="btn-secondary flex-1">Cancel</button>
                        <form method="POST" :action="`/user/media/${deleteId}`" @submit="$el.querySelector('button').disabled = true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-primary flex-1 bg-red-500 hover:bg-red-600 text-white">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if($media->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($media as $file)
            <div class="glass rounded-2xl p-4 hover:bg-gray-50 dark:hover:bg-white/5 transition group">
                @if(in_array($file->file_type, ['avatar', 'project_image', 'gallery']))
                <button @click="previewUrl = @js($file->getUrl()); previewName = @js($file->original_name)" class="w-full text-left">
                    <img src="{{ $file->getUrl() }}" alt="{{ $file->original_name }}" loading="lazy" class="w-full h-32 object-cover rounded-xl mb-3 cursor-pointer hover:opacity-80 transition-opacity">
                </button>
                @else
                <div class="w-full h-32 bg-gray-800 dark:bg-white/5 rounded-xl mb-3 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                @endif
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-sm truncate">{{ $file->original_name }}</p>
                        <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5 capitalize">{{ str_replace('_', ' ', $file->file_type) }} · {{ number_format($file->size / 1024, 1) }}KB</p>
                    </div>
                    <button @click="deleteId = {{ $file->id }}; deleteName = @js($file->original_name)" class="text-red-400 hover:text-red-300 text-xs font-medium transition">Delete</button>
                </div>
                <a href="{{ route('user.media.show', $file->id) }}" class="inline-block mt-2 text-xs text-orange-400 hover:underline">View Details →</a>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $media->links() }}
        </div>
        @else
        <div class="py-12 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-500 dark:text-white/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-gray-500 dark:text-white/50">No files uploaded yet.</p>
            <p class="text-xs text-gray-500 dark:text-white/30 mt-1">Upload images, your CV, or project files above.</p>
        </div>
        @endif
    </div>
</div>
@endsection