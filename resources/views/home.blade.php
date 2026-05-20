@extends('layouts.app')

@section('title', 'Paperback - Premium Developer Publications')

@section('content')
<div x-data="{
    searchQuery: '',
    activeCategory: 'All',
    init() {
        this.searchQuery = this.$store.search.query;
        this.activeCategory = this.$store.search.category;
        this.$watch('$store.search.query', value => this.searchQuery = value);
        this.$watch('$store.search.category', value => this.activeCategory = value);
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
        <p class="text-sm font-medium text-brand">A quiet corner of the internet for developers</p>
        <h1 class="mt-3 max-w-3xl text-balance text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl text-foreground">
            Find your next favorite guidebook.
        </h1>
        <p class="mt-4 max-w-xl text-pretty leading-relaxed text-muted-foreground text-sm md:text-base">
            Handpicked systems design, architectural deep-dives, and production-grade developer manuals — delivered instantly to your library.
        </p>

        <!-- Dynamic search bar synced with global Alpine state -->
        <div class="mt-8 flex max-w-xl items-center gap-2 rounded-full border border-border bg-card p-1.5 shadow-sm focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-border">
            <div class="flex flex-1 items-center gap-2 pl-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-4 w-4 text-muted-foreground shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.637 10.637Z" />
                </svg>
                <input
                    type="search"
                    x-model="searchQuery"
                    @input="$store.search.setQuery(searchQuery)"
                    placeholder="Search by title, author, or keyword..."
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
                    @click="searchQuery = '{{ $term }}'; $store.search.setQuery('{{ $term }}')"
                    class="rounded-full border border-border bg-card px-3 py-1 text-foreground transition-colors hover:border-foreground/40 cursor-pointer"
                >
                    {{ $term }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- Pre-process Scribe's books with stable attributes mapped via CRC32 of ID -->
    @php
        $categoriesList = ['Fiction', 'Essays', 'Mystery', 'Sci-Fi', 'Memoir', 'Poetry', 'Lifestyle'];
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
            $rating = 4.2 + ($crc % 8) / 10;
            $reviews = 150 + ($crc % 1200);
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

    <!-- 2. Standout Editor's Pick Pick Section -->
    @if($featuredBook)
        <section aria-labelledby="featured-heading" class="mt-2" x-show="!searchQuery && activeCategory === 'All'">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-medium tracking-wide text-brand uppercase">Editor's pick</p>
                    <h2 id="featured-heading" class="mt-1 font-serif text-3xl leading-tight tracking-tight md:text-4xl">
                        This week's standout
                    </h2>
                </div>
            </div>

            <article class="grid items-center gap-8 rounded-2xl border border-border bg-card p-6 md:grid-cols-[240px_1fr] md:gap-12 md:p-10 transition-shadow hover:shadow-sm">
                <!-- Book Cover -->
                <a href="{{ route('books.show', ['book' => $featuredBook['model']]) }}" class="relative mx-auto aspect-[2/3] w-44 overflow-hidden rounded-md ring-1 ring-border md:w-full max-w-[240px] block transition-transform hover:scale-[1.01]">
                    @if($featuredBook['model']->cover_image_path)
                        <img
                            src="{{ Storage::disk('public')->url($featuredBook['model']->cover_image_path) }}"
                            alt="Cover of {{ $featuredBook['model']->title }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.02]"
                        />
                    @else
                        <!-- Sleek fallback editorial cover -->
                        <div class="w-full h-full {{ $featuredBook['pastel']['bg'] }} flex flex-col justify-between p-6">
                            <div class="flex items-center justify-between">
                                <span class="text-[8px] font-bold uppercase tracking-widest {{ $featuredBook['pastel']['text'] }}">Paperback Press</span>
                                <span class="{{ $featuredBook['pastel']['text'] }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </span>
                            </div>
                            <div class="my-auto py-4">
                                <h3 class="font-serif text-xl leading-tight {{ $featuredBook['pastel']['text'] }} line-clamp-3">
                                    {{ $featuredBook['model']->title }}
                                </h3>
                                <p class="text-xs font-medium mt-1.5 opacity-80 {{ $featuredBook['pastel']['text'] }}">by {{ $featuredBook['model']->author }}</p>
                            </div>
                            <div class="text-[8px] font-bold tracking-widest uppercase opacity-60 {{ $featuredBook['pastel']['text'] }}">Original Publication</div>
                        </div>
                    @endif

                    @if($featuredBook['hasPurchased'])
                        <div class="absolute top-2 right-2 bg-emerald-600 text-white font-bold text-[8px] uppercase tracking-widest px-2 py-0.5 rounded-full shadow-sm">
                            Owned
                        </div>
                    @endif
                </a>

                <!-- Book details -->
                <div class="flex flex-col">
                    <p class="text-xs uppercase tracking-wide text-muted-foreground font-semibold">{{ $featuredBook['category'] }}</p>
                    <h3 class="mt-2 font-serif text-3xl leading-[1.1] tracking-tight md:text-[2.5rem] text-foreground hover:text-brand transition-colors">
                        <a href="{{ route('books.show', ['book' => $featuredBook['model']]) }}">
                            {{ $featuredBook['model']->title }}
                        </a>
                    </h3>
                    <p class="mt-1.5 text-sm text-muted-foreground">
                        by <span class="text-foreground font-medium">{{ $featuredBook['model']->author }}</span>
                    </p>

                    <!-- Rating stars -->
                    <div class="mt-3 flex items-center gap-2 text-sm text-muted-foreground">
                        <div class="flex items-center" aria-label="Rated {{ number_format($featuredBook['rating'], 1) }} out of 5">
                            @for($i = 0; $i < 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                                     class="h-3.5 w-3.5 {{ $i < round($featuredBook['rating']) ? 'text-brand' : 'text-border' }}">
                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                </svg>
                            @endfor
                        </div>
                        <span>
                            {{ number_format($featuredBook['rating'], 1) }} · {{ number_format($featuredBook['reviews']) }} reviews
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-muted-foreground">
                        {{ $featuredBook['model']->description ?? 'Discover this comprehensive blueprint containing detailed system designs, advanced architectures, and modern frameworks designed explicitly for modern professionals.' }}
                    </p>

                    <!-- Price -->
                    <div class="mt-6 flex items-baseline gap-3">
                        <span class="text-2xl font-semibold tracking-tight text-foreground">
                            ${{ number_format($featuredBook['model']->price_minor_units / 100, 2) }}
                        </span>
                        @if($featuredBook['oldPrice'])
                            <span class="text-sm text-muted-foreground line-through">
                                ${{ number_format($featuredBook['oldPrice'] / 100, 2) }}
                            </span>
                            <span class="rounded-full bg-brand/10 px-2 py-0.5 text-xs font-semibold text-brand">
                                Save {{ round((($featuredBook['oldPrice'] - $featuredBook['model']->price_minor_units) / $featuredBook['oldPrice']) * 100) }}%
                            </span>
                        @endif
                    </div>

                    <!-- CTA Actions -->
                    <div class="mt-6 flex flex-wrap gap-3">
                        @if($featuredBook['hasPurchased'])
                            <a href="{{ $featuredBook['downloadUrl'] }}" 
                               class="inline-flex h-10 items-center justify-center rounded-full bg-emerald-700 px-6 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors">
                                Download Ebook
                            </a>
                        @else
                            <form action="{{ route('checkout.start', ['book' => $featuredBook['model']]) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex h-10 items-center justify-center rounded-full bg-primary px-6 text-sm font-semibold text-primary-foreground hover:bg-primary/90 transition-colors cursor-pointer">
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
            <button type="button" @click="activeCategory = 'All'; $store.search.setCategory('All')" 
                    class="hidden text-sm font-medium text-brand hover:underline sm:inline cursor-pointer">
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
                        @click="activeCategory = '{{ $cat }}'; $store.search.setCategory('{{ $cat }}')"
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
                                        <span class="text-[7px] font-bold uppercase tracking-widest {{ $bookData['pastel']['text'] }}">Paperback</span>
                                        <span class="{{ $bookData['pastel']['text'] }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="my-auto py-2">
                                        <h3 class="font-serif text-sm leading-tight {{ $bookData['pastel']['text'] }} line-clamp-3 group-hover/cover:text-brand transition-colors">
                                            {{ $bookModel->title }}
                                        </h3>
                                        <p class="text-[10px] mt-1 opacity-80 {{ $bookData['pastel']['text'] }}">by {{ $bookModel->author }}</p>
                                    </div>
                                    <div class="text-[7px] font-semibold tracking-widest uppercase opacity-60 {{ $bookData['pastel']['text'] }}">Original Manual</div>
                                </div>
                            @endif

                            <!-- Favorite heart button (UI only) -->
                            <button
                                type="button"
                                aria-label="Save {{ $bookModel->title }}"
                                @click.prevent=""
                                class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background/90 text-foreground/70 opacity-0 backdrop-blur-sm transition-opacity hover:text-brand group-hover:opacity-100 shadow-xs cursor-pointer border border-border"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                            </button>

                            @if($bookData['hasPurchased'])
                                <div class="absolute top-2 left-2 bg-emerald-600 text-white font-bold text-[8px] uppercase tracking-widest px-2 py-0.5 rounded-full shadow-sm">
                                    Purchased
                                </div>
                            @endif
                        </div>

                        <!-- Card text details -->
                        <div class="mt-3">
                            <p class="text-[10px] font-semibold text-muted-foreground uppercase tracking-wide">{{ $bookData['category'] }}</p>
                            <h3 class="mt-0.5 truncate text-sm font-medium text-foreground group-hover/cover:text-brand transition-colors" title="{{ $bookModel->title }}">{{ $bookModel->title }}</h3>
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
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Get
                                </a>
                            @else
                                <form action="{{ route('checkout.start', ['book' => $bookModel]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex h-8 items-center justify-center rounded-full bg-primary hover:bg-primary/90 text-primary-foreground text-xs font-semibold px-4 transition-colors cursor-pointer">
                                        Buy Now
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="col-span-full text-center py-20 border border-border bg-card rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-muted-foreground mx-auto mb-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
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
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mx-auto h-8 w-8 text-muted-foreground mb-3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <p class="text-base font-semibold text-foreground">No matches found for your criteria.</p>
            <p class="mt-1 text-sm text-muted-foreground">Try typing a different keyword or resetting your category tab filter.</p>
            <button type="button" @click="searchQuery = ''; activeCategory = 'All'; $store.search.setQuery(''); $store.search.setCategory('All')" 
                    class="mt-4 inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-xs font-semibold text-primary-foreground hover:bg-primary/95 transition-colors cursor-pointer">
                Reset All Filters
            </button>
        </div>
    </div>
</div>
@endsection
