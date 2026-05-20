<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Paperback - Premium Digital Bookstore')</title>

    <meta name="description" content="Discover premium, production-grade digital developer publications. Secured and instant Delivery.">

    <!-- Google Fonts for Geist (Sans) and Instrument Serif (Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Instrument+Serif:ital,wght@0,400;1,400&display=swap" rel="stylesheet">

    <!-- CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for real-time interactive search and category filtering -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('search', {
                query: '',
                category: 'All',
                setQuery(q) {
                    this.query = q;
                },
                setCategory(c) {
                    this.category = c;
                }
            });
        });
    </script>
</head>
<body class="antialiased min-h-screen flex flex-col justify-between bg-background text-foreground font-sans">

    <div class="flex flex-col min-h-screen justify-between">
        <!-- Site Header -->
        <header class="sticky top-0 z-30 border-b border-border bg-background/85 backdrop-blur-md">
            <div class="mx-auto flex max-w-6xl items-center gap-3 px-6 py-3.5">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 group" @click="$store.search.setQuery(''); $store.search.setCategory('All')">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand text-brand-foreground transition-transform duration-200 group-hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-brand-foreground">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                    <span class="text-base font-semibold tracking-tight text-foreground">Paperback</span>
                </a>

                <!-- Interactive Header Search (updates global Alpine store) -->
                <div class="ml-2 hidden flex-1 items-center gap-2 rounded-full border border-border bg-card px-4 py-2 text-sm text-muted-foreground transition-colors hover:border-foreground/30 focus-within:border-foreground/40 md:flex"
                     x-data="{ q: '' }" x-effect="$store.search.setQuery(q)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-4 w-4 text-muted-foreground shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.637 10.637Z" />
                    </svg>
                    <input
                        type="search"
                        x-model="q"
                        placeholder="Search books, authors, or genres..."
                        class="w-full bg-transparent text-sm text-foreground placeholder:text-muted-foreground focus:outline-none border-none p-0 outline-none focus:ring-0 focus:ring-offset-0"
                        style="background: transparent; border: none; outline: none; width: 100%; box-shadow: none;"
                    />
                </div>

                <!-- Navigation Actions -->
                <div class="ml-auto flex items-center gap-2">
                    @auth
                        <div class="hidden md:flex items-center gap-2 text-xs text-muted-foreground">
                            Welcome, <span class="font-medium text-foreground">{{ auth()->user()->name }}</span>
                        </div>
                        <a href="{{ route('home') }}" class="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground transition-colors" @click="$store.search.setQuery(''); $store.search.setCategory('All')">
                            Library
                        </a>
                        @if(auth()->user()->email === 'admin@example.com')
                            <a href="/admin" class="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-medium text-foreground hover:bg-muted transition-colors">
                                Admin
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-medium text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer bg-transparent border-0">
                                Sign Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground transition-colors">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/95 transition-colors">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
            
            <!-- Category/Header Secondary Nav Bar -->
            <nav class="mx-auto max-w-6xl px-6 border-t border-border/50">
                <ul class="flex items-center gap-6 text-sm">
                    <li class="relative">
                        <a href="{{ route('home') }}" 
                           class="inline-flex items-center py-3 font-medium transition-colors text-foreground"
                           @click="$store.search.setQuery(''); $store.search.setCategory('All')">
                            Browse
                        </a>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-brand"></span>
                    </li>
                </ul>
            </nav>
        </header>

        <!-- Main Content Area -->
        <main class="flex-grow mx-auto max-w-6xl w-full px-6 pb-20 pt-8">
            <!-- Global Flash Messages -->
            @if(session('success'))
                <div class="mb-8 p-4 border border-emerald-600/30 bg-emerald-500/10 text-emerald-800 rounded-xl text-sm flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 border border-red-600/30 bg-red-500/10 text-red-800 rounded-xl text-sm flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-red-600 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-8 p-4 border border-border bg-muted text-muted-foreground rounded-xl text-sm flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-muted-foreground shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.083.986l-.552 1.5a1.875 1.875 0 01-2.47 1.1l-.042-.019a.75.75 0 1 1 .4-1.428l.551-1.5a.375.375 0 00.494-.22zM12 8.25h.008v.008H12V8.25z" />
                    </svg>
                    <span class="font-medium">{{ session('info') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-border bg-card">
            <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center">
                <!-- Branding -->
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand text-brand-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-brand-foreground">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-foreground">Paperback</span>
                    <span class="ml-3 text-xs text-muted-foreground">
                        &copy; {{ date('Y') }} Paperback Bookstore. Premium Developer Publications. Secured via Stripe.
                    </span>
                </div>

                <!-- Navigation Links -->
                <nav class="flex items-center gap-5 text-sm text-muted-foreground">
                    <a href="{{ route('home') }}" class="hover:text-foreground transition-colors" @click="$store.search.setQuery(''); $store.search.setCategory('All')">
                        Browse
                    </a>
                    @auth
                        <a href="{{ route('home') }}" class="hover:text-foreground transition-colors" @click="$store.search.setQuery(''); $store.search.setCategory('All')">
                            Library
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-foreground transition-colors">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="hover:text-foreground transition-colors">
                            Register
                        </a>
                    @endauth
                </nav>
            </div>
        </footer>
    </div>
</body>
</html>
