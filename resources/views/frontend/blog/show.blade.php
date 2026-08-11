@extends('layouts.frontend')

@section('title', $seoMeta->title)
@section('meta_description', $seoMeta->description)

@section('content')
<article class="pt-12 pb-32 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition-colors mb-8 animate-slide-up">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Blog
        </a>

        <div class="max-w-4xl mx-auto">
            <header class="mb-12 animate-slide-up">
                <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-4">Article</p>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900 dark:text-white leading-tight mb-6">{{ $post->title }}</h1>

                <div class="flex flex-wrap items-center gap-5 text-sm text-gray-500 dark:text-white/50">
                    <span class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            {{ substr($post->author->name, 0, 1) }}
                        </div>
                        {{ $post->author->name }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $post->published_at->format('d F Y') }}
                    </span>
                    <span class="flex items-center gap-1.5" id="likes-count">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <span id="likes-value">{{ $post->likes->count() }}</span> likes
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        {{ $post->comments->count() }} comments
                    </span>
                </div>
            </header>

            @if($post->featured_image)
            <div class="aspect-[21/9] overflow-hidden rounded-3xl mb-12 animate-scale-in" style="opacity: 0;">
<img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover">
            </div>

            @endif

            <div class="prose prose-lg prose-gray dark:prose-invert max-w-none prose-headings:text-gray-900 dark:prose-headings:text-white prose-a:text-orange-500 hover:prose-a:text-orange-400 prose-img:rounded-2xl prose-pre:bg-gray-900 dark:prose-pre:bg-white/5 prose-code:text-orange-500 prose-blockquote:border-orange-500 prose-blockquote:bg-orange-500/5 prose-blockquote:rounded-xl prose-blockquote:py-2 prose-blockquote:px-6 mb-16 animate-slide-up" style="opacity: 0;">
                {!! $post->content !!}
            </div>

            {{-- Like & Share --}}
            <div class="glass-strong rounded-2xl p-6 border border-white/5 mb-16 animate-slide-up" style="opacity: 0;">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        @auth
                        <button id="like-button" data-post-id="{{ $post->id }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/10 hover:border-red-400/30 hover:text-red-500 transition-all text-sm {{ $post->isLikedBy(auth()->user()) ? 'bg-red-500/10 border-red-400/30 text-red-500' : 'text-gray-500 dark:text-white/50' }}">
                            <svg class="w-5 h-5" fill="{{ $post->isLikedBy(auth()->user()) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <span id="like-text">{{ $post->isLikedBy(auth()->user()) ? 'Liked' : 'Like' }}</span>
                            <span id="like-count" class="text-gray-400 dark:text-white/40">({{ $post->likes->count() }})</span>
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/10 text-gray-500 dark:text-white/50 hover:text-red-500 transition-all text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Login to Like
                        </a>
                        @endauth
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500 dark:text-white/50">Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post->slug)) }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl flex items-center justify-center border border-white/10 text-gray-400 dark:text-white/40 hover:bg-blue-500/10 hover:text-blue-500 hover:border-blue-500/30 transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(route('blog.show', $post->slug)) }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl flex items-center justify-center border border-white/10 text-gray-400 dark:text-white/40 hover:bg-black/10 hover:text-black hover:border-black/30 dark:hover:bg-white/10 dark:hover:text-white dark:hover:border-white/30 transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $post->slug)) }}&title={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl flex items-center justify-center border border-white/10 text-gray-400 dark:text-white/40 hover:bg-blue-700/10 hover:text-blue-700 hover:border-blue-700/30 transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg>
                        </a>
                        <button id="copy-link-btn" data-url="{{ route('blog.show', $post->slug) }}" class="relative w-9 h-9 rounded-xl flex items-center justify-center border border-white/10 text-gray-400 dark:text-white/40 hover:bg-green-500/10 hover:text-green-500 hover:border-green-500/30 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            <span class="tooltip opacity-0 transition-opacity absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-xs px-2 py-1 rounded whitespace-nowrap">Copied!</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Comments --}}
            <div class="mb-16 animate-slide-up" style="opacity: 0;">
                <h3 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white mb-8">Comments ({{ $post->comments->count() }})</h3>

                @auth
                <div class="glass-strong rounded-2xl p-6 border border-white/5 mb-8">
                    <form action="{{ route('blog.comments.store', $post->id) }}" method="POST">
                        @csrf
                        <label for="comment-content" class="text-sm font-medium text-gray-700 dark:text-white/70 mb-2 block">Leave a comment</label>
                        <textarea name="content" id="comment-content" rows="3" required
                            class="w-full px-4 py-2 rounded-xl border border-white/10 bg-white/5 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 text-sm @error('content') border-red-500 @enderror"
                            placeholder="Share your thoughts..."></textarea>
                        @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-primary text-sm px-5 py-2 mt-3">Post Comment</button>
                    </form>
                </div>
                @else
                <div class="glass-strong rounded-2xl p-6 border border-white/5 mb-8 text-center">
                    <p class="text-sm text-gray-500 dark:text-white/50">
                        <a href="{{ route('login') }}" class="text-orange-400 hover:underline font-medium">Login</a> to leave a comment.
                    </p>
                </div>
                @endauth

                @forelse($post->comments as $comment)
                <div class="flex gap-4 py-6 border-b border-white/5 last:border-0">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                        {{ substr($comment->user->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-400 dark:text-white/30">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-white/70 leading-relaxed">{{ $comment->content }}</p>
                        @auth
                        @if(auth()->id() === $comment->user_id)
                        <form action="{{ route('blog.comments.destroy', [$post->id, $comment->id]) }}" method="POST" class="mt-1.5">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
                        </form>
                        @endif
                        @endauth
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <div class="icon-box icon-box-orange mx-auto mb-4">
                        <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <p class="text-gray-400 dark:text-white/30 text-sm">No comments yet. Be the first to share your thoughts!</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Related Posts --}}
        @if($relatedPosts->count() > 0)
        <div class="border-t border-white/5 pt-16 animate-slide-up" style="opacity: 0;">
            <div class="text-center mb-12">
                <h3 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Related <span class="text-gradient">Articles</span></h3>
                <p class="text-gray-500 dark:text-white/40 mt-2">Continue reading more insights from our blog</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $related)
                <a href="{{ route('blog.show', $related->slug) }}" class="glass-strong rounded-3xl overflow-hidden group border border-white/5 hover:border-orange-500/20 transition-all duration-300 block">
                    @if($related->featured_image)
                    <div class="aspect-[16/10] overflow-hidden">
                        <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    @else
                    <div class="aspect-[16/10] bg-gradient-to-br from-orange-500/10 to-amber-500/10 flex items-center justify-center">
                        <svg class="w-10 h-10 text-orange-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                    @endif
                    <div class="p-5">
                        <p class="text-xs text-gray-400 dark:text-white/40 mb-2">{{ $related->published_at->format('d M Y') }}</p>
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-orange-400 transition-colors duration-300">{{ $related->title }}</h4>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- CTA --}}
        <div class="mt-24 animate-slide-up" style="opacity: 0;">
            <div class="glass-strong rounded-3xl p-12 max-w-3xl mx-auto text-center border border-white/5">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to build your own portfolio?</h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mb-8 max-w-lg mx-auto">Join hundreds of professionals who trust NasHub. Plans start from just £10 with 3 months free hosting.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                    <a href="{{ route('pricing') }}" class="btn-secondary px-8 py-3">View Pricing</a>
                </div>
            </div>
        </div>
    </div>
</article>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function() {
        const likeBtn = document.getElementById('like-button');
        if (likeBtn) {
            likeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const postId = this.dataset.postId;
                fetch('/blog/' + postId + '/like', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('like-text').textContent = data.liked ? 'Liked' : 'Like';
                    document.getElementById('like-count').textContent = '(' + data.count + ')';
                    document.getElementById('likes-value').textContent = data.count;
                    likeBtn.classList.toggle('bg-red-500/10', data.liked);
                    likeBtn.classList.toggle('border-red-400/30', data.liked);
                    likeBtn.classList.toggle('text-red-500', data.liked);
                    const svg = likeBtn.querySelector('svg');
                    svg.setAttribute('fill', data.liked ? 'currentColor' : 'none');
                });
            });
        }

        const copyBtn = document.getElementById('copy-link-btn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function() {
                const url = this.dataset.url;
                const tooltip = this.querySelector('.tooltip');
                navigator.clipboard.writeText(url).then(() => {
                    tooltip.classList.remove('opacity-0');
                    setTimeout(() => tooltip.classList.add('opacity-0'), 2000);
                });
            });
        }
    });
</script>
@endpush
