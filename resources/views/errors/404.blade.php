<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <script nonce="{{ $cspNonce ?? '' }}">
        (function() {
            var dark = localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>
<body class="bg-mesh text-gray-900 dark:text-white min-h-screen flex items-center justify-center p-6 transition-colors duration-300">
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-noise opacity-[0.015] dark:opacity-[0.03]"></div>
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px]"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px]"></div>
        <div class="dark:hidden absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
        <div class="absolute opacity-[0.015] dark:opacity-[0.03]" style="inset:0;background-image:linear-gradient(rgba(251,146,60,0.3) 1px, transparent 1px),linear-gradient(90deg, rgba(251,146,60,0.3) 1px, transparent 1px);background-size:60px 60px;"></div>
    </div>

    <div class="relative z-10 glass-strong rounded-3xl p-10 sm:p-14 text-center max-w-md w-full">
        <div class="w-20 h-20 rounded-2xl bg-orange-500/10 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1 class="text-7xl font-bold tracking-tight mb-2"><span class="text-gradient">404</span></h1>
        <p class="text-lg text-gray-500 dark:text-white/50 mb-2">Page not found</p>
        <p class="text-sm text-gray-400 dark:text-white/30 mb-8">The page you are looking for does not exist or has been moved.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="/" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-orange-500 text-white font-medium hover:bg-orange-600 hover:shadow-lg hover:shadow-orange-500/20 active:scale-[0.98] transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Go Home
            </a>
            <a href="javascript:history.back()" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gray-100 dark:bg-white/10 text-gray-700 dark:text-white/80 font-medium hover:bg-gray-200 dark:hover:bg-white/20 active:scale-[0.98] transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Go Back
            </a>
        </div>
    </div>
</body>
</html>