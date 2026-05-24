<!DOCTYPE html>
<html lang="en" class="bg-brand-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ConHive – Premium Community Hub & Hobby Club Management Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-brand-dark bg-brand-bg">
   <header class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center space-x-2.5">
            <div class="w-9 h-9 rounded-xl bg-brand-primary text-brand-accent flex items-center justify-center shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
            </div>
            <span class="font-heading font-bold text-2xl tracking-wide">Con<span class="text-brand-primary">Hive</span></span>
        </div>
        
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="text-sm font-medium text-brand-muted hover:text-brand-dark transition-colors">Sign In</a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center font-medium bg-brand-primary text-white text-sm px-4 py-2 rounded-lg hover:bg-opacity-90 transition-all shadow-sm">Get Started</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 pt-20 pb-32 text-center">
        <div class="inline-flex items-center space-x-2 bg-brand-primary/5 border border-brand-primary/10 rounded-full px-3 py-1 text-xs font-semibold text-brand-primary mb-6 shadow-sm">
            <span class="flex h-2 w-2 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-accent opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-primary"></span>
            </span>
            <span>Next-Gen Premium SaaS Solution</span>
        </div>

        <h1 class="text-5xl md:text-6xl font-heading font-bold text-brand-dark tracking-tight leading-[1.15] max-w-4xl mx-auto">
            The Classy Hub for <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-primary to-emerald-600">Hobby Clubs &amp; Collaboration</span>
        </h1>
        
        <p class="mt-6 text-lg text-brand-muted max-w-2xl mx-auto leading-relaxed">
            Manage events, drive conversations, tracking analytics, and launch high-impact membership directories across an elegant structured space.
        </p>

       <div class="mt-10 flex items-center justify-center space-x-4">
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center font-semibold bg-brand-primary text-white text-base px-6 py-3 rounded-xl hover:bg-opacity-90 transition-all shadow-floating">
                Build Your Hive Free
            </a>
            
            <a href="{{ route('clubs.index') }}" class="inline-flex items-center justify-center font-medium bg-white text-brand-dark border border-brand-border text-base px-6 py-3 rounded-xl hover:bg-brand-bg transition-all">
                Explore Clubs Directory
            </a>
        </div>
    </main>
</body>
</html>