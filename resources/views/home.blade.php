@extends('layouts.app')

@section('title', 'Paperback - Premium Developer Publications')

@section('content')
<div x-data="{
    searchQuery: '',
    activeCategory: 'All',
    init() {
        // Hydrate Alpine store catalog with all seeded books so the global header search can query them instantly!
        $store.catalog.books = [
            @foreach($books as $book)
                {
                    id: '{{ $book->id }}',
                    title: '{{ addslashes($book->title) }}',
                    author: '{{ addslashes($book->author) }}',
                    slug: '{{ $book->slug }}',
                    price_minor_units: {{ $book->price_minor_units }}
                },
            @endforeach
        ];
    },
    matches(title, author, category) {
        const q = this.searchQuery.toLowerCase().trim();
        const cat = this.activeCategory;
        const matchesQ = !q || 
            title.toLowerCase().includes(q) || 
            author.toLowerCase().includes(q) || 
            category.toLowerCase().includes(q);
        const matchesCat = cat === 'All' || category === cat;
        return matchesQ && matchesCat;
    }
}">
    <!-- 1. Hero Section -->
    <section class="py-12 md:py-16">
        <p class="text-sm font-medium text-primary">A quiet corner of the internet for developers</p>
        <h1 class="mt-3 max-w-3xl text-balance text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl text-foreground font-sans">
            Find your next favorite guidebook.
        </h1>
        <p class="mt-4 max-w-xl text-pretty leading-relaxed text-muted-foreground text-sm md:text-base">
            Handpicked systems design, architectural deep-dives, and production-grade developer manuals — delivered instantly to your library.
        </p>

        <!-- Dynamic local search bar (filters homepage shelf layout only) -->
        <div class="mt-8 flex max-w-xl items-center gap-2 rounded-full border border-border bg-card p-1.5 shadow-sm focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-border">
            <div class="flex flex-1 items-center gap-2 pl-3">
                <!-- Hugeicons: search-01 (Stroke Rounded) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" class="text-muted-foreground shrink-0">
                    <path d="M17.5 17.5L22 22" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" />
                </svg>
                <input
                    type="search"
                    x-model="searchQuery"
                    placeholder="Filter these shelves by title, author, or keyword..."
                    class="h-10 w-full bg-transparent text-sm placeholder:text-muted-foreground focus:outline-none border-none outline-none p-0 focus:ring-0"
                />
            </div>
        </div>

        <!-- Trending terms pills -->
        <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
            <span class="text-muted-foreground">Trending</span>
            @php
                $trending = ['Kubernetes', 'Refactoring', 'API Design', 'Laravel'];
            @endphp
            @foreach($trending as $term)
                <button
                    type="button"
                    @click="searchQuery = '{{ $term }}'"
                    class="rounded-full border border-border bg-card px-3 py-1 text-foreground transition-colors hover:border-foreground/40 cursor-pointer"
                >
                    {{ $term }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- Pre-process Scribe's books with stable attributes mapped via CRC32 of ID -->
    @php
        $categoriesList = ['Systems Design', 'Software Engineering', 'Clean Code', 'Web Architecture', 'DevOps'];
        $pastels = [
            ['bg' => 'bg-[#faf6f0]', 'text' => 'text-[#8b3a2b]', 'badge' => 'bg-[#8b3a2b]/10 text-[#8b3a2b]', 'icon' => 'text-[#8b3a2b]'], // warm cream & rust
            ['bg' => 'bg-[#f4ebe8]', 'text' => 'text-[#4a3b32]', 'badge' => 'bg-[#4a3b32]/10 text-[#4a3b32]', 'icon' => 'text-[#4a3b32]'], // soft terracotta
            ['bg' => 'bg-[#eef3f0]', 'text' => 'text-[#2e4a3e]', 'badge' => 'bg-[#2e4a3e]/10 text-[#2e4a3e]', 'icon' => 'text-[#2e4a3e]'], // sage green
            ['bg' => 'bg-[#f0f4f8]', 'text' => 'text-[#2b4c7e]', 'badge' => 'bg-[#2b4c7e]/10 text-[#2b4c7e]', 'icon' => 'text-[#2b4c7e]'], // soft ice blue
            ['bg' => 'bg-[#f9f3eb]', 'text' => 'text-[#6e4b1f]', 'badge' => 'bg-[#6e4b1f]/10 text-[#6e4b1f]', 'icon' => 'text-[#6e4b1f]'], // warm sand
        ];

        $processedBooks = [];
        foreach($books as $book) {
            $crc = crc32($book->id);
            $category = $categoriesList[$crc % count($categoriesList)];
            $pastel = $pastels[$crc % count($pastels)];
            $rating = 4.6 + ($crc % 5) / 10;
            $reviews = 150 + ($crc % 800);
            $hasPurchased = auth()->check() && auth()->user()->hasPurchased($book);
            $oldPrice = ($crc % 3 === 0) ? $book->price_minor_units * 1.35 : null;

            $downloadUrl = '';
            if ($hasPurchased) {
                $downloadUrl = Illuminate\Support\Facades\URL::temporarySignedRoute(
                    'books.download',
                    now()->addMinutes(20),
                    ['book' => $book]
                );
            }

            $processedBooks[] = [
                'model' => $book,
                'category' => $category,
                'pastel' => $pastel,
                'rating' => $rating,
                'reviews' => $reviews,
                'hasPurchased' => $hasPurchased,
                'oldPrice' => $oldPrice,
                'downloadUrl' => $downloadUrl
            ];
        }

        $featuredBook = !empty($processedBooks) ? $processedBooks[0] : null;
    @endphp

    <!-- 2. Standout Editor's Pick Section -->
    @if($featuredBook)
        <section aria-labelledby="featured-heading" class="mt-8 md:mt-12" x-show="!searchQuery && activeCategory === 'All'">
            <div class="mb-8 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary text-primary-foreground">
                    <!-- Hugeicons: star-02 -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
                        <path d="M12 2L14.949 7.963L21.618 8.937L16.806 13.641L17.958 20.286L12 17.154L6.042 20.286L7.194 13.641L2.382 8.937L9.051 7.963L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <p class="text-[10px] font-bold tracking-[0.2em] text-primary">Editor's pick</p>
            </div>

            <article class="relative grid gap-6 md:grid-cols-[minmax(220px,280px)_1fr] md:gap-8 lg:gap-10">
                <!-- Left: Book Cover with dramatic presentation -->
                <a href="{{ route('books.show', ['book' => $featuredBook['model']]) }}" class="relative group/cover">
                    <!-- Cover shadow/depth effect -->
                    <div class="relative aspect-[2/3] w-full max-w-[260px] transition-transform duration-300 group-hover/cover:scale-[1.02] group-hover/cover:-translate-y-1">
                        <!-- Offset shadow layer -->
                        <div class="absolute inset-3 translate-x-1 translate-y-2 rounded-lg bg-foreground/5"></div>

                        @if($featuredBook['model']->cover_image_path)
                            <div class="relative aspect-[2/3] overflow-hidden rounded-lg ring-1 ring-border/50">
                                <img
                                    src="{{ Storage::disk('public')->url($featuredBook['model']->cover_image_path) }}"
                                    alt="Cover of {{ $featuredBook['model']->title }}"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                        @else
                            <!-- Editorial fallback cover -->
                            <div class="relative aspect-[2/3] {{ $featuredBook['pastel']['bg'] }} rounded-lg ring-1 ring-border/50 flex flex-col justify-between p-7">
                                <div class="flex items-center justify-between">
                                    <span class="text-[7px] font-bold tracking-[0.2em] {{ $featuredBook['pastel']['text'] }}">Paperback</span>
                                    <span class="{{ $featuredBook['pastel']['text'] }}">
                                        <!-- Hugeicons: book-02 -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                            <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                            <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="my-auto py-5">
                                    <h3 class="text-lg font-bold leading-tight {{ $featuredBook['pastel']['text'] }} line-clamp-3">
                                        {{ $featuredBook['model']->title }}
                                    </h3>
                                    <p class="text-[10px] font-semibold mt-2 opacity-80 {{ $featuredBook['pastel']['text'] }}">by {{ $featuredBook['model']->author }}</p>
                                </div>
                                <div class="text-[7px] font-bold tracking-[0.2em] opacity-60 {{ $featuredBook['pastel']['text'] }}">Original Publication</div>
                            </div>
                        @endif

                        @if($featuredBook['hasPurchased'])
                                <div class="absolute -top-2 -right-2 bg-emerald-600 text-white font-bold text-[8px] tracking-widest px-2.5 py-1 rounded-full shadow-md">
                                Owned
                            </div>
                        @endif
                    </div>
                </a>

                <!-- Right: Content & CTA -->
                <div class="flex flex-col justify-center">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-muted-foreground/70">{{ $featuredBook['category'] }}</p>

                    <h3 class="mt-3 text-3xl font-bold leading-[1.1] tracking-tight md:text-[2.8rem] lg:text-[3.2rem] text-foreground">
                        <a href="{{ route('books.show', ['book' => $featuredBook['model']]) }}" class="hover:text-primary transition-colors">
                            {{ $featuredBook['model']->title }}
                        </a>
                    </h3>

                    <p class="mt-3 text-base text-muted-foreground">
                        by <span class="text-foreground font-semibold">{{ $featuredBook['model']->author }}</span>
                    </p>

                    <!-- Rating -->
                    <div class="mt-4 flex items-center gap-2 text-xs">
                        <div class="flex items-center gap-0.5" aria-label="Rated {{ number_format($featuredBook['rating'], 1) }} out of 5">
                            @for($i = 0; $i < 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                     class="h-3.5 w-3.5 {{ $i < round($featuredBook['rating']) ? 'text-primary' : 'text-border' }}">
                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                </svg>
                            @endfor
                        </div>
                        <span class="font-bold text-foreground">{{ number_format($featuredBook['rating'], 1) }}</span>
                        <span class="text-muted-foreground/40">·</span>
                        <span class="text-muted-foreground">{{ number_format($featuredBook['reviews']) }} reviews</span>
                    </div>

                    <!-- Divider -->
                    <div class="mt-6 h-px w-12 bg-border/60"></div>

                    <!-- Description -->
                    <p class="mt-6 max-w-lg text-[15px] leading-relaxed text-muted-foreground">
                        {{ $featuredBook['model']->description ?? 'Discover this comprehensive blueprint containing detailed system designs, advanced architectures, and modern frameworks designed explicitly for modern professionals.' }}
                    </p>

                    <!-- Price & CTA Row -->
                    <div class="mt-8 flex flex-wrap items-center gap-5">
                        <div class="flex items-baseline gap-2.5">
                            <span class="text-3xl font-bold tracking-tight text-foreground">
                                ${{ number_format($featuredBook['model']->price_minor_units / 100, 2) }}
                            </span>
                            @if($featuredBook['oldPrice'])
                                <span class="text-base text-muted-foreground/60 line-through">
                                    ${{ number_format($featuredBook['oldPrice'] / 100, 2) }}
                                </span>
                                <span class="rounded-full bg-primary/10 px-2.5 py-0.5 text-[10px] font-bold text-primary">
                                    Save {{ round((($featuredBook['oldPrice'] - $featuredBook['model']->price_minor_units) / $featuredBook['oldPrice']) * 100) }}%
                                </span>
                            @endif
                        </div>

                        @if($featuredBook['hasPurchased'])
                            <a href="{{ $featuredBook['downloadUrl'] }}"
                               class="inline-flex h-11 items-center justify-center rounded-full bg-emerald-700 px-7 text-sm font-semibold text-white hover:bg-emerald-800 transition-all duration-150 active:scale-[0.97] gap-2 shadow-sm">
                                <!-- Hugeicons: download-04 -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                                    <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Download
                            </a>
                        @else
                            <form action="{{ route('checkout.start', ['book' => $featuredBook['model']]) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-secondary px-7 text-sm font-semibold text-secondary-foreground hover:bg-secondary/90 transition-all duration-150 active:scale-[0.97] gap-2 shadow-sm cursor-pointer border-none">
                                    <!-- Hugeicons: shopping-cart-01 -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                                        <path d="M2 3H4.5L6.5 14H19L21 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="9" cy="19" r="1.5" fill="currentColor"/>
                                        <circle cx="16.5" cy="19" r="1.5" fill="currentColor"/>
                                    </svg>
                                    Buy Now
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        </section>
    @endif

    <!-- 3. Category Tabs Shelf Section -->
    <section id="browse" class="mt-16 border-t border-border pt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight md:text-3xl text-foreground">Browse the shelves</h2>
                <p class="mt-1.5 text-sm text-muted-foreground">Curated picks updated every week.</p>
            </div>
            <button type="button" @click="activeCategory = 'All'" 
                    class="hidden text-sm font-medium text-primary hover:underline sm:inline cursor-pointer">
                View all
            </button>
        </div>

        <div class="mt-6 -mx-6 overflow-x-auto px-6">
            <div role="tablist" class="flex gap-2 pb-1">
                @php
                    $categories = array_merge(['All'], $categoriesList);
                @endphp
                @foreach($categories as $cat)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeCategory === '{{ $cat }}'"
                        @click="activeCategory = '{{ $cat }}'"
                        class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer"
                        :class="activeCategory === '{{ $cat }}' 
                            ? 'border-foreground bg-foreground text-background font-semibold' 
                            : 'border-border bg-card text-muted-foreground hover:border-foreground/30 hover:text-foreground'"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Books Grid Section -->
    <div class="mt-8">
        <!-- Render grid list with Alpine bindings to filter list in real-time -->
        <ul class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
            @forelse($processedBooks as $bookData)
                @php
                    $bookModel = $bookData['model'];
                @endphp
                <li x-show="matches('{{ addslashes($bookModel->title) }}', '{{ addslashes($bookModel->author) }}', '{{ $bookData['category'] }}')" 
                    x-transition.opacity.duration.300ms
                    class="group flex flex-col justify-between h-full">
                    
                    <a href="{{ route('books.show', ['book' => $bookModel]) }}" class="block group/cover">
                        <!-- Book Cover container -->
                        <div class="relative aspect-[2/3] overflow-hidden rounded-xl bg-muted ring-1 ring-border transition-all duration-300 group-hover:shadow-md group-hover:-translate-y-0.5">
                            @if($bookModel->cover_image_path)
                                <img
                                    src="{{ Storage::disk('public')->url($bookModel->cover_image_path) }}"
                                    alt="Cover of {{ $bookModel->title }}"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                />
                            @else
                                <!-- Sleek fallback editorial cover -->
                                <div class="w-full h-full {{ $bookData['pastel']['bg'] }} flex flex-col justify-between p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[7px] font-bold tracking-widest {{ $bookData['pastel']['text'] }}">Paperback</span>
                                        <span class="{{ $bookData['pastel']['text'] }}">
                                            <!-- Hugeicons: book-02 (Stroke Rounded) -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                                <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                                <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="my-auto py-2">
                                        <h3 class="text-sm font-semibold leading-tight {{ $bookData['pastel']['text'] }} line-clamp-3 group-hover/cover:text-primary transition-colors">
                                            {{ $bookModel->title }}
                                        </h3>
                                        <p class="text-[10px] mt-1 opacity-80 {{ $bookData['pastel']['text'] }}">by {{ $bookModel->author }}</p>
                                    </div>
                                    <div class="text-[7px] font-semibold tracking-widest opacity-60 {{ $bookData['pastel']['text'] }}">Original Manual</div>
                                </div>
                            @endif

                            <!-- Favorite heart button (UI only) -->
                            <button
                                type="button"
                                aria-label="Save {{ $bookModel->title }}"
                                @click.prevent=""
                                class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background/90 text-foreground/70 opacity-0 backdrop-blur-sm transition-opacity hover:text-primary group-hover:opacity-100 shadow-xs cursor-pointer border border-border"
                            >
                                <!-- Hugeicons: favourite (Stroke Rounded) -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none" class="currentColor">
                                    <path d="M19.4672 11.4968L12 18.7362L4.53277 11.4968C3.12591 10.1331 3.1259 7.92218 4.53277 6.55848C5.93963 5.19478 8.22415 5.19478 9.63102 6.55848L12 8.85413L14.369 6.55848C15.7758 5.19478 18.0604 5.19478 19.4672 6.55848C20.8741 7.92218 20.8741 10.1331 19.4672 11.4968Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            @if($bookData['hasPurchased'])
                                <div class="absolute top-2 left-2 bg-emerald-600 text-white font-bold text-[8px] tracking-widest px-2 py-0.5 rounded-full shadow-sm">
                                    Purchased
                                </div>
                            @endif
                        </div>

                        <!-- Card text details -->
                        <div class="mt-3">
                            <p class="text-[10px] font-semibold text-muted-foreground tracking-wide">{{ $bookData['category'] }}</p>
                            <h3 class="mt-0.5 truncate text-sm font-medium text-foreground group-hover/cover:text-primary transition-colors" title="{{ $bookModel->title }}">{{ $bookModel->title }}</h3>
                            <p class="truncate text-xs text-muted-foreground">by {{ $bookModel->author }}</p>
                        </div>
                    </a>

                    <!-- Price & Action Trigger -->
                    <div class="mt-3 pt-3 border-t border-border/40 flex items-center justify-between gap-2">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-foreground">${{ number_format($bookModel->price_minor_units / 100, 2) }}</span>
                            @if($bookData['oldPrice'])
                                <span class="text-[10px] text-muted-foreground line-through">${{ number_format($bookData['oldPrice'] / 100, 2) }}</span>
                            @endif
                        </div>

                        <div>
                            @if($bookData['hasPurchased'])
                                <a href="{{ $bookData['downloadUrl'] }}" 
                                   class="inline-flex h-8 items-center justify-center rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 transition-colors gap-1">
                                    <!-- Hugeicons: download-04 (Stroke Rounded) -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
                                        <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Get
                                </a>
                            @else
                                <form action="{{ route('checkout.start', ['book' => $bookModel]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex h-8 items-center justify-center rounded-full bg-secondary hover:bg-secondary/90 text-secondary-foreground text-xs font-semibold px-4 transition-colors cursor-pointer gap-1">
                                        <!-- Hugeicons: shopping-cart-01 (Stroke Rounded) -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
                                            <path d="M2 3H4.5L6.5 14H19L21 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Buy
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="col-span-full text-center py-20 border border-border bg-card rounded-2xl font-sans">
                    <!-- Hugeicons: book-02 (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="40" height="40" fill="none" class="text-muted-foreground mx-auto mb-4">
                        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                        <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    </svg>
                    <h3 class="text-base font-bold text-foreground mb-1">No publications found</h3>
                    <p class="text-xs text-muted-foreground">Please check back later or seed the catalog.</p>
                </li>
            @endforelse
        </ul>

        <!-- Alpine client-side empty list fallback state -->
        <div x-show="Object.keys(document.querySelectorAll('li[x-show^=\'matches\']')).filter(k => document.querySelectorAll('li[x-show^=\'matches\']')[k].style.display !== 'none').length === 0"
             x-transition.opacity
             class="mt-10 rounded-2xl border border-border bg-card p-12 text-center"
             style="display: none;">
            <!-- Hugeicons: alert-circle (Stroke Rounded) -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="none" class="mx-auto text-muted-foreground mb-3">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                <path d="M12 8V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <circle cx="12" cy="16" r="1" fill="currentColor" />
            </svg>
            <p class="text-base font-semibold text-foreground">No matches found for your criteria.</p>
            <p class="mt-1 text-sm text-muted-foreground">Try typing a different keyword or resetting your category tab filter.</p>
            <button type="button" @click="searchQuery = ''; activeCategory = 'All';" 
                    class="mt-4 inline-flex h-9 items-center justify-center rounded-full bg-secondary px-4 text-xs font-semibold text-secondary-foreground hover:bg-secondary/95 transition-colors cursor-pointer">
                Reset All Filters
            </button>
        </div>
    </div>
</div>
@endsection
