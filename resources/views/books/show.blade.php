@extends('layouts.app')

@section('title', $book->title . ' - Paperback Digital Bookstore')

@section('content')
<div class="mx-auto max-w-6xl">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs md:text-sm text-muted-foreground">
        <a href="{{ route('home') }}" class="hover:text-foreground transition-colors">
            Home
        </a>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" class="text-muted-foreground/60 shrink-0">
            <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <a href="{{ route('home') }}#browse" class="hover:text-foreground transition-colors">
            {{ $bookData['category'] }}
        </a>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" class="text-muted-foreground/60 shrink-0">
            <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <span class="truncate text-foreground font-medium">{{ $book->title }}</span>
    </nav>

    <!-- Two-Column Product Detail Layout -->
    <div class="mt-8 grid gap-10 md:grid-cols-[340px_1fr] md:gap-16">
        <!-- Left Column: Sticky Book Cover Display -->
        <div class="md:sticky md:top-28 md:self-start">
            <div class="relative mx-auto aspect-[2/3] w-full max-w-[340px] overflow-hidden rounded-xl bg-muted shadow-md ring-1 ring-border">
                @if($book->cover_image_path)
                    <img
                        src="{{ Storage::disk('public')->url($book->cover_image_path) }}"
                        alt="Cover of {{ $book->title }} by {{ $book->author }}"
                        class="w-full h-full object-cover"
                    />
                @else
                    <!-- Fallback Cover with Stable Pastels -->
                    <div class="w-full h-full {{ $bookData['pastel']['bg'] }} flex flex-col justify-between p-8">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold tracking-widest {{ $bookData['pastel']['text'] }}">Paperback Press</span>
                            <span class="{{ $bookData['pastel']['text'] }}">
                                <!-- Hugeicons: book-02 (Stroke Rounded) -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
                                    <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                    <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>
                        <div class="my-auto py-6">
                            <h2 class="text-2xl md:text-3xl font-bold leading-tight {{ $bookData['pastel']['text'] }}">
                                {{ $book->title }}
                            </h2>
                            <p class="text-sm font-medium mt-3 opacity-90 {{ $bookData['pastel']['text'] }}">by {{ $book->author }}</p>
                        </div>
                        <div class="text-[10px] font-bold tracking-widest opacity-70 {{ $bookData['pastel']['text'] }}">Original Publication</div>
                    </div>
                @endif

                @if($bookData['hasPurchased'])
                    <div class="absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[10px] tracking-widest px-3 py-1 rounded-full shadow-md">
                        Owned
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Meta Information & Transaction Cards -->
        <div class="flex flex-col">
            <p class="text-xs tracking-wider text-primary font-semibold">{{ $bookData['category'] }}</p>
            <h1 class="mt-2 text-3xl font-bold leading-[1.1] tracking-tight md:text-5xl text-foreground">{{ $book->title }}</h1>
            <p class="mt-2 text-base text-muted-foreground">
                by <span class="text-foreground font-medium">{{ $book->author }}</span>
            </p>

            <!-- Star Ratings Shelf -->
            <div class="mt-4 flex items-center gap-2 text-sm text-muted-foreground">
                <div class="flex items-center" aria-label="Rated {{ number_format($bookData['rating'], 1) }} out of 5">
                    @for($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                             class="h-4 w-4 {{ $i < round($bookData['rating']) ? 'text-primary' : 'text-border' }}">
                            <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                        </svg>
                    @endfor
                </div>
                <span class="font-medium text-foreground">{{ number_format($bookData['rating'], 1) }}</span>
                <span>· {{ number_format($bookData['reviews']) }} reviews</span>
            </div>

            <!-- Price display & Savings indicator -->
            <div class="mt-6 flex items-end gap-3">
                <span class="text-3xl font-semibold tracking-tight text-foreground">${{ number_format($book->price_minor_units / 100, 2) }}</span>
                @if($bookData['oldPrice'])
                    <span class="text-base text-muted-foreground line-through">${{ number_format($bookData['oldPrice'] / 100, 2) }}</span>
                    <span class="rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-semibold text-primary">
                        Save {{ round((($bookData['oldPrice'] - $book->price_minor_units) / $bookData['oldPrice']) * 100) }}%
                    </span>
                @endif
            </div>

            <!-- Description -->
            <p class="mt-6 max-w-xl text-sm md:text-base leading-relaxed text-muted-foreground/90 text-pretty">
                {{ $book->description ?? 'Discover this comprehensive blueprint containing detailed system designs, advanced architectures, and modern frameworks designed explicitly for modern professionals.' }}
            </p>

            <!-- Actions CTA Shelf -->
            <div class="mt-8 flex flex-wrap items-center gap-3">
                @if($bookData['hasPurchased'])
                    <a href="{{ $bookData['downloadUrl'] }}" 
                        class="inline-flex h-11 items-center justify-center rounded-full bg-emerald-700 px-8 text-sm font-semibold text-white hover:bg-emerald-800 transition-colors gap-2 shadow-sm cursor-pointer">
                        <!-- Hugeicons: download-04 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                            <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Download Ebook
                    </a>
                @else
                    <form action="{{ route('checkout.start', ['book' => $book]) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-secondary px-8 text-sm font-semibold text-secondary-foreground hover:bg-secondary/90 transition-colors shadow-sm cursor-pointer border-none">
                            Buy now
                        </button>
                    </form>
                @endif

                <!-- UI actions with hover micro-interactions -->
                <button type="button" aria-label="Save to wishlist" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-border bg-card text-foreground/75 hover:bg-muted hover:text-primary transition-colors cursor-pointer">
                    <!-- Hugeicons: favourite (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none">
                        <path d="M19.4672 11.4968L12 18.7362L4.53277 11.4968C3.12591 10.1331 3.1259 7.92218 4.53277 6.55848C5.93963 5.19478 8.22415 5.19478 9.63102 6.55848L12 8.85413L14.369 6.55848C15.7758 5.19478 18.0604 5.19478 19.4672 6.55848C20.8741 7.92218 20.8741 10.1331 19.4672 11.4968Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button type="button" aria-label="Share" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-border bg-card text-foreground/75 hover:bg-muted hover:text-foreground transition-colors cursor-pointer">
                    <!-- Hugeicons: share-01 (Stroke Rounded) -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none">
                        <circle cx="18" cy="5" r="3" stroke="currentColor" stroke-width="2"/>
                        <circle cx="6" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        <circle cx="18" cy="19" r="3" stroke="currentColor" stroke-width="2"/>
                        <path d="M8.59 13.51L15.41 17.49M15.41 6.51L8.59 10.49" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <!-- Digital Product Features -->
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <!-- Hugeicons: download-04 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
                            <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-foreground">Instant download</p>
                        <p class="text-xs text-muted-foreground">Access immediately after purchase</p>
                    </div>
                </div>
                <div class="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <!-- Hugeicons: shield-01 (Stroke Rounded) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
                            <path d="M12 22C12 22 20 18 20 12V5L12 2L4 5V12C4 18 12 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-foreground">Lifetime access</p>
                        <p class="text-xs text-muted-foreground">Yours forever, no expiration</p>
                    </div>
                </div>
            </div>

            <!-- Product Specs Sheet -->
            <section class="mt-10 border-t border-border pt-8">
                <h2 class="text-base font-semibold text-foreground">Product details</h2>
                <dl class="mt-4 grid gap-x-8 gap-y-3.5 text-sm sm:grid-cols-2">
                    <div class="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                        <dt class="text-muted-foreground">Pages</dt>
                        <dd class="font-medium text-foreground">{{ $bookData['pages'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                        <dt class="text-muted-foreground">Publisher</dt>
                        <dd class="font-medium text-foreground">{{ $bookData['publisher'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                        <dt class="text-muted-foreground">Language</dt>
                        <dd class="font-medium text-foreground">{{ $bookData['language'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted-foreground">ISBN</dt>
                        <dd class="font-medium text-foreground tabular-nums">{{ $bookData['isbn'] }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>

    <!-- Related Products Grid Shelf -->
    @if(count($related) > 0)
        <section class="mt-20 border-t border-border pt-12">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight md:text-3xl text-foreground">More in {{ $bookData['category'] }}</h2>
                    <p class="mt-1.5 text-sm text-muted-foreground">You might also like these.</p>
                </div>
                <a
                    href="{{ route('home') }}#browse"
                    class="hidden text-sm font-medium text-primary hover:underline sm:inline"
                >
                    View all
                </a>
            </div>

            <div class="mt-8">
                <ul class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($related as $item)
                        @php
                            $itemModel = $item['model'];
                        @endphp
                        <li class="group flex flex-col justify-between h-full">
                            <a href="{{ route('books.show', ['book' => $itemModel]) }}" class="block group/cover">
                                <!-- Book Cover container -->
                                <div class="relative aspect-[2/3] overflow-hidden rounded-xl bg-muted ring-1 ring-border transition-all duration-300 group-hover:shadow-md group-hover:-translate-y-0.5">
                                    @if($itemModel->cover_image_path)
                                        <img
                                            src="{{ Storage::disk('public')->url($itemModel->cover_image_path) }}"
                                            alt="Cover of {{ $itemModel->title }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                        />
                                    @else
                                        <!-- Fallback Cover with Stable Pastels -->
                                        <div class="w-full h-full {{ $item['pastel']['bg'] }} flex flex-col justify-between p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[7px] font-bold tracking-widest {{ $item['pastel']['text'] }}">Paperback</span>
                                                <span class="{{ $item['pastel']['text'] }}">
                                                    <!-- Hugeicons: book-02 (Stroke Rounded) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
                                                        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                                        <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <h3 class="text-sm font-semibold leading-tight {{ $item['pastel']['text'] }} line-clamp-3">
                                                    {{ $itemModel->title }}
                                                </h3>
                                                <p class="text-[10px] mt-1 opacity-80 {{ $item['pastel']['text'] }}">by {{ $itemModel->author }}</p>
                                            </div>
                                            <div class="text-[7px] font-semibold tracking-widest opacity-60 {{ $item['pastel']['text'] }}">Original Manual</div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Card text details -->
                                <div class="mt-3">
                                    <p class="text-[10px] font-semibold text-muted-foreground tracking-wide">{{ $item['category'] }}</p>
                                    <h3 class="mt-0.5 truncate text-sm font-medium text-foreground" title="{{ $itemModel->title }}">{{ $itemModel->title }}</h3>
                                    <p class="truncate text-xs text-muted-foreground">by {{ $itemModel->author }}</p>
                                </div>
                            </a>

                            <!-- Price & Action Trigger -->
                            <div class="mt-3 pt-3 border-t border-border/40 flex items-center justify-between gap-2">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-foreground">${{ number_format($itemModel->price_minor_units / 100, 2) }}</span>
                                    @if($item['oldPrice'])
                                        <span class="text-[10px] text-muted-foreground line-through">${{ number_format($item['oldPrice'] / 100, 2) }}</span>
                                    @endif
                                </div>

                                <div>
                                    @if($item['hasPurchased'])
                                        <a href="{{ $item['downloadUrl'] }}" 
                                            class="inline-flex h-8 items-center justify-center rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 transition-colors gap-1 cursor-pointer">
                                            <!-- Hugeicons: download-04 (Stroke Rounded) -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
                                                <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Get
                                        </a>
                                    @else
                                        <form action="{{ route('checkout.start', ['book' => $itemModel]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="inline-flex h-8 items-center justify-center rounded-full bg-secondary hover:bg-secondary/90 text-secondary-foreground text-xs font-semibold px-4 transition-colors cursor-pointer border-none">
                                                Buy Now
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</div>
@endsection
