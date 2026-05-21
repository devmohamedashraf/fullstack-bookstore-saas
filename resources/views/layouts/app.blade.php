<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased selection:bg-primary/10 selection:text-primary">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Paperback - Premium Digital Bookstore')</title>

    <meta name="description" content="Discover premium, production-grade digital developer publications. Secured and instant Delivery.">

    <!-- Premium Plus Jakarta Sans typography (O'Reilly-inspired clean technical aesthetic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap" rel="stylesheet">

    <!-- CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for real-time interactive search and category filtering -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('catalog', {
                books: []
            });
        });
    </script>
</head>
<body class="min-h-screen flex flex-col justify-between bg-background text-foreground font-sans rendering-smooth subpixel-antialiased" x-data="{ searchOpen: false }">

    <div class="flex flex-col min-h-screen justify-between">
        <!-- Site Header -->
        <header class="sticky top-0 z-30 border-b border-border/60 bg-background/80 backdrop-blur-md">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-6 py-3">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 group transition-transform duration-200 active:scale-95">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-primary-foreground transition-all duration-300 group-hover:scale-105 group-hover:shadow-md">
                        <!-- Hugeicons: book-02 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" class="text-primary-foreground">
                            <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="M11 6H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M11 10H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="text-base font-bold tracking-tight text-foreground bg-clip-text">Paperback</span>
                </a>

                <!-- Navigation Actions -->
                <div class="flex items-center gap-3">
                    <!-- Search Icon Trigger -->
                    <button 
                        @click="searchOpen = true; searchQuery = ''; $nextTick(() => $refs.searchInput.focus())"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-card text-muted-foreground transition-all duration-150 ease-out hover:bg-muted hover:text-foreground active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/20"
                        title="Search books..."
                    >
                        <!-- Hugeicons: search-01 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="shrink-0">
                            <path d="M17.5 17.5L22 22" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" />
                        </svg>
                    </button>

                    @auth
                        <!-- Sleek Dropdown User Menu -->
                        <div class="relative" x-data="{ userMenuOpen: false }" @click.away="userMenuOpen = false">
                            <button 
                                @click="userMenuOpen = !userMenuOpen"
                                class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-border bg-card hover:bg-muted transition-all duration-150 ease-out active:scale-[0.97] cursor-pointer focus:outline-none"
                            >
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/10 text-[10px] font-bold tracking-wider text-primary">
                                    {{ substr(auth()->user()->name, 0, 2) }}
                                </span>
                                <span class="hidden md:inline text-xs font-semibold text-foreground/90 max-w-[120px] truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <!-- Hugeicons: arrow-down-01-tri -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" class="text-muted-foreground transition-transform duration-200" :class="{ 'rotate-180': userMenuOpen }">
                                    <path d="M18 9L12 15L6 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>

                            <!-- Custom Dropdown Menu with Origin-Aware Entrance Animation -->
                            <div 
                                x-show="userMenuOpen"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-[0.95] translate-y-[-4px]"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                x-transition:leave-end="opacity-0 scale-[0.95] translate-y-[-4px]"
                                class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl border border-border bg-card shadow-lg z-50 origin-top-right"
                                style="display: none;"
                            >
                                <div class="px-4 py-3 border-b border-border/50 bg-muted/30">
                                    <p class="text-xs text-muted-foreground">Signed in as</p>
                                    <p class="text-xs font-bold text-foreground truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="p-1">
                                    <a 
                                        href="{{ route('home') }}" 
                                        class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all"
                                        @click="userMenuOpen = false"
                                    >
                                        <!-- Hugeicons: home-02 -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                            <path d="M12 21V12.5M12 21H18C19.6569 21 21 19.6569 21 18V10.1569C21 9.17295 20.5188 8.25191 19.7111 7.6946L14.7111 4.24629C13.1118 3.1423 10.8882 3.1423 9.28889 4.24629L4.28889 7.6946C3.48119 8.25191 3 9.17295 3 10.1569V18C3 19.6569 4.34315 21 6 21H12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Browse Publications
                                    </a>

                                    @if(auth()->user()->email === 'admin@example.com')
                                        <a 
                                            href="/admin" 
                                            class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-foreground hover:bg-muted rounded-xl transition-all"
                                            @click="userMenuOpen = false"
                                        >
                                            <!-- Hugeicons: setting-02 -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                                <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M19.3496 14.3421C20.3533 14.5422 21 15.4223 21 16.4444V16.7C21 17.5684 20.3703 18.3039 19.5161 18.4319L19.2778 18.4677C18.6655 18.5595 18.1065 18.8824 17.7262 19.3639C17.3459 19.8454 17.1703 20.4526 17.2388 21.0494V21.0494C17.3484 22.0028 16.5912 22.8443 15.6307 22.8443H14.1667C13.163 22.8443 12.3333 22.0222 12.3333 21V21C12.3333 20.337 11.7963 19.8 11.1333 19.8H10.8667C10.2037 19.8 9.66667 20.337 9.66667 21V21C9.66667 22.0222 8.837 22.8443 7.83333 22.8443H6.36928C5.40879 22.8443 4.65158 22.0028 4.76116 21.0494V21.0494C4.82967 20.4526 4.65413 19.8454 4.2738 19.3639C3.89347 18.8824 3.33446 18.5595 2.72221 18.4677L2.48386 18.4319C1.62973 18.3039 1 17.5684 1 16.7V16.4444C1 15.4223 1.64673 14.5422 2.65039 14.3421V14.3421C3.30368 14.2118 3.8647 13.8431 4.22513 13.3134C4.58557 12.7836 4.72064 12.132 4.60424 11.4842L4.57701 11.3323C4.42589 10.4891 4.95689 9.65431 5.79234 9.42197L7.14917 9.04467C8.11822 8.77521 9.15042 9.34964 9.4214 10.3155V10.3155C9.59858 10.947 10.043 11.4654 10.621 11.7144C11.199 11.9634 11.8617 11.9213 12.4087 11.6006L12.5 11.5471C13.4357 10.9983 13.7431 9.77123 13.2045 8.84752L12.3333 7.35248C11.8315 6.49216 12.112 5.39082 12.9649 4.87113L14.2649 4.07727C15.1118 3.56001 16.2163 3.84534 16.7196 4.71181V4.71181C17.0435 5.2699 17.5559 5.67931 18.1612 5.86311C18.7666 6.0469 19.4168 5.99042 19.9912 5.70425L20.1558 5.62241C20.9754 5.21481 21.9678 5.56475 22.3725 6.38692L23.0125 7.68691C23.4172 8.50909 23.0805 9.51009 22.2513 9.92211V9.92211C21.6703 10.2108 21.2166 10.6872 20.978 11.2589C20.7394 11.8306 20.7348 12.4533 20.965 13.0064L21.0308 13.1643C21.396 14.0411 20.9388 15.0483 20.0381 15.3629L19.3496 14.3421Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Admin Panel
                                        </a>
                                    @endif

                                    <!-- Sign Out Button -->
                                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                                        @csrf
                                        <button 
                                            type="submit" 
                                            class="flex w-full items-center gap-2 px-3 py-2 text-xs font-semibold text-destructive hover:bg-destructive/10 rounded-xl transition-all border-none bg-transparent cursor-pointer"
                                        >
                                            <!-- Hugeicons: logout-02 -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                                <path d="M12 15L15 12M15 12L12 9M15 12H4M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 21 12 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-semibold text-muted-foreground hover:bg-muted hover:text-foreground transition-all duration-150 active:scale-95">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex h-9 items-center justify-center rounded-full bg-secondary px-4 text-sm font-semibold text-secondary-foreground hover:bg-secondary/95 transition-all duration-150 active:scale-95">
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
                            class="inline-flex items-center py-3.5 font-medium transition-colors text-foreground text-sm">
                            Browse
                        </a>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-primary"></span>
                    </li>
                </ul>
            </nav>
        </header>

        <!-- Gorgeous Dynamic Search Overlay Dialog -->
        <div 
            x-show="searchOpen" 
            class="fixed inset-0 z-50 flex items-start justify-center pt-20 px-4"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-[0.96] translate-y-[-8px]"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-120"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-[0.96] translate-y-[-8px]"
            style="display: none;"
            @keydown.escape.window="searchOpen = false"
        >
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-background/85 backdrop-blur-md transition-opacity" @click="searchOpen = false"></div>

            <!-- Dialog Content Container -->
            <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-border bg-card shadow-2xl transition-all z-10 flex flex-col max-h-[480px]">
                <div class="flex items-center gap-3 border-b border-border/60 px-5 py-4 shrink-0">
                    <!-- Hugeicons: search-01 (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" class="text-muted-foreground shrink-0">
                        <path d="M17.5 17.5L22 22" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" />
                    </svg>
                    
                    <input 
                        type="search" 
                        x-ref="searchInput"
                        x-model="searchQuery"
                        placeholder="Type to search books or authors..."
                        class="flex-1 bg-transparent text-base text-foreground placeholder:text-muted-foreground focus:outline-none border-none outline-none p-0 focus:ring-0"
                    />

                    <!-- ESC Badge -->
                    <kbd class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-medium text-muted-foreground bg-muted border border-border/60 rounded">ESC</kbd>

                    <!-- Close Button -->
                    <button 
                        @click="searchOpen = false" 
                        class="text-muted-foreground hover:text-foreground p-1 rounded-md hover:bg-muted transition-colors cursor-pointer"
                    >
                        <!-- Hugeicons: cancel-01 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <!-- Live Search Results Container -->
                <div class="flex-1 overflow-y-auto p-4 min-h-[160px]">
                    <!-- Initial state / Instructions when query is empty -->
                    <template x-if="!searchQuery">
                        <div class="flex flex-col items-center justify-center py-10 text-center text-muted-foreground">
                            <!-- Hugeicons: search-02 -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" class="mb-2 opacity-60">
                                <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" stroke-width="2" />
                                <path d="M17.5 17.5L22 22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <p class="text-xs">Search across our premium digital publications catalog.</p>
                        </div>
                    </template>

                    <!-- Results matched state -->
                    <template x-if="searchQuery && filteredBooks.length > 0">
                        <div class="space-y-1.5">
                            <template x-for="book in filteredBooks" :key="book.id">
                                <a 
                                    :href="'/books/' + book.slug"
                                    class="flex items-center gap-4 p-3 rounded-xl hover:bg-muted/70 transition-all border border-transparent hover:border-border/40 group active:scale-[0.99]"
                                    @click="searchOpen = false"
                                >
                                    <div class="flex h-12 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/5 text-primary group-hover:bg-primary/10 transition-colors">
                                        <!-- Hugeicons: book-01 -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
                                            <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-foreground truncate group-hover:text-primary transition-colors" x-text="book.title"></h4>
                                        <p class="text-xs text-muted-foreground truncate mt-0.5" x-text="'by ' + book.author"></p>
                                    </div>
                                    <div class="text-xs font-bold text-foreground px-2.5 py-1 bg-muted rounded-full shrink-0" x-text="'$' + (book.price_minor_units / 100).toFixed(2)"></div>
                                    
                                    <!-- Hugeicons: arrow-right-01 -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="text-muted-foreground group-hover:text-foreground transition-transform group-hover:translate-x-0.5">
                                        <path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </template>

                    <!-- Query entered but no matches found -->
                    <template x-if="searchQuery && filteredBooks.length === 0">
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <!-- Hugeicons: alert-circle -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" class="text-muted-foreground mb-2">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                                <path d="M12 8V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <circle cx="12" cy="16" r="1" fill="currentColor" />
                            </svg>
                            <p class="text-sm font-semibold text-foreground">No matches found</p>
                            <p class="text-xs text-muted-foreground mt-0.5">Please check spelling or try another title/author.</p>
                        </div>
                    </template>
                </div>

                <!-- Bottom Helper Guidelines -->
                <div class="px-5 py-3 bg-muted/40 text-[11px] text-muted-foreground flex justify-between items-center border-t border-border/60 shrink-0">
                    <span x-text="searchQuery ? 'Found ' + filteredBooks.length + ' match(es)' : 'Catalog containing ' + $store.catalog.books.length + ' books ready.'"></span>
                    <button @click="searchOpen = false" class="text-primary hover:underline flex items-center gap-1 cursor-pointer">
                        Close
                        <!-- Hugeicons: arrow-right-01 -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <main class="flex-grow mx-auto max-w-6xl w-full px-6 pb-20 pt-8">
            <!-- Global Flash Messages -->
            @if(session('success'))
                <div class="mb-8 p-4 border border-emerald-600/30 bg-emerald-500/10 text-emerald-800 rounded-xl text-sm flex items-center gap-3">
                    <!-- Hugeicons: tick-double-02 (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="text-emerald-600 shrink-0">
                        <path d="M4 12L9 17L20 6M9 12L14 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 border border-red-600/30 bg-red-500/10 text-red-800 rounded-xl text-sm flex items-center gap-3">
                    <!-- Hugeicons: alert-circle (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="text-red-600 shrink-0">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                        <path d="M12 8V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <circle cx="12" cy="16" r="1" fill="currentColor" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-8 p-4 border border-border bg-muted text-muted-foreground rounded-xl text-sm flex items-center gap-3">
                    <!-- Hugeicons: information-circle (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="text-muted-foreground shrink-0">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                        <path d="M12 16V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="8" r="1" fill="currentColor"/>
                    </svg>
                    <span class="font-medium">{{ session('info') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-border/60 bg-card">
            <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center">
                <!-- Branding -->
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-primary text-primary-foreground">
                        <!-- Hugeicons: book-02 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none" class="text-primary-foreground">
                            <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" />
                            <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-foreground">Paperback</span>
                    <span class="ml-3 text-xs text-muted-foreground">
                        &copy; {{ date('Y') }} Paperback Bookstore. Premium Developer Publications. Secured via Stripe.
                    </span>
                </div>

                <!-- Navigation Links -->
                <nav class="flex items-center gap-5 text-sm text-muted-foreground">
                    <a href="{{ route('home') }}" class="hover:text-foreground transition-colors">
                        Browse
                    </a>
                    @auth
                        <a href="{{ route('home') }}" class="hover:text-foreground transition-colors">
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
