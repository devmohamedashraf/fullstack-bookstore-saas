@extends('layouts.app')

@section('title', $book->title . ' - Paperback Digital Bookstore')

@section('content')
<div class="mx-auto max-w-6xl">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs md:text-sm text-muted-foreground">
        <a href="{{ route('home') }}" class="hover:text-foreground transition-colors">
            Home
        </a>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-3 w-3 md:h-3.5 md:w-3.5 text-muted-foreground/60 shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        <a href="{{ route('home') }}#browse" class="hover:text-foreground transition-colors">
            {{ $bookData['category'] }}
        </a>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-3 w-3 md:h-3.5 md:w-3.5 text-muted-foreground/60 shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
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
                            <span class="text-[10px] font-bold uppercase tracking-widest {{ $bookData['pastel']['text'] }}">Paperback Press</span>
                            <span class="{{ $bookData['pastel']['text'] }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </span>
                        </div>
                        <div class="my-auto py-6">
                            <h2 class="font-serif text-2xl md:text-3xl leading-tight {{ $bookData['pastel']['text'] }}">
                                {{ $book->title }}
                            </h2>
                            <p class="text-sm font-medium mt-3 opacity-90 {{ $bookData['pastel']['text'] }}">by {{ $book->author }}</p>
                        </div>
                        <div class="text-[10px] font-bold tracking-widest uppercase opacity-70 {{ $bookData['pastel']['text'] }}">Original Publication</div>
                    </div>
                @endif

                @if($bookData['hasPurchased'])
                    <div class="absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[10px] uppercase tracking-widest px-3 py-1 rounded-full shadow-md">
                        Owned
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Meta Information & Transaction Cards -->
        <div class="flex flex-col">
            <p class="text-xs uppercase tracking-wider text-brand font-semibold">{{ $bookData['category'] }}</p>
            <h1 class="mt-2 font-serif text-3xl leading-[1.1] tracking-tight md:text-5xl text-foreground">{{ $book->title }}</h1>
            <p class="mt-2 text-base text-muted-foreground">
                by <span class="text-foreground font-medium">{{ $book->author }}</span>
            </p>

            <!-- Star Ratings Shelf -->
            <div class="mt-4 flex items-center gap-2 text-sm text-muted-foreground">
                <div class="flex items-center" aria-label="Rated {{ number_format($bookData['rating'], 1) }} out of 5">
                    @for($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" 
                             class="h-4 w-4 {{ $i < round($bookData['rating']) ? 'text-brand' : 'text-border' }}">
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
                    <span class="rounded-full bg-brand/10 px-2.5 py-0.5 text-xs font-semibold text-brand">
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Download Ebook
                    </a>
                @else
                    <form action="{{ route('checkout.start', ['book' => $book]) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-primary px-8 text-sm font-semibold text-primary-foreground hover:bg-primary/90 transition-colors shadow-sm cursor-pointer border-none">
                            Buy now
                        </button>
                    </form>
                @endif

                <!-- UI actions with hover micro-interactions -->
                <button type="button" aria-label="Save to wishlist" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-border bg-card text-foreground/75 hover:bg-muted hover:text-brand transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                </button>
                <button type="button" aria-label="Share" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-border bg-card text-foreground/75 hover:bg-muted hover:text-foreground transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 1 0 3.935-2.186 2.25 2.25 0 0 0-3.935 2.186zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185z" />
                    </svg>
                </button>
            </div>

            <!-- Features Cards -->
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.321-5.128a2.25 2.25 0 0 0-2.236-2.114H14.88c-.93 0-1.823-.326-2.522-.921l-1.282-1.099a2.25 2.25 0 0 0-1.428-.512H5.25a2.25 2.25 0 0 0-2.25 2.25V14.25m16.5 0h-3m-3 0h-3m-3 0H3m16.5 0L19 9.5a1.5 1.5 0 0 0-1.5-1.5h-3a1.5 1.5 0 0 0-1.5 1.5v4.75" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-foreground">Free shipping</p>
                        <p class="text-xs text-muted-foreground">On orders over $35</p>
                    </div>
                </div>
                <div class="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 0 0-3.7-3.7 48.656 48.656 0 0 0-7.324 0 4.006 4.006 0 0 0-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 0 0 3.7 3.7 48.656 48.656 0 0 0 7.324 0 4.006 4.006 0 0 0 3.7-3.7c.017-.22.032-.441.046-.662M7.5 12l-3 3m3-3l3 3" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-foreground">30-day returns</p>
                        <p class="text-xs text-muted-foreground">No questions asked</p>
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
                    class="hidden text-sm font-medium text-brand hover:underline sm:inline"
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
                                                <span class="text-[7px] font-bold uppercase tracking-widest {{ $item['pastel']['text'] }}">Paperback</span>
                                                <span class="{{ $item['pastel']['text'] }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <h3 class="font-serif text-sm leading-tight {{ $item['pastel']['text'] }} line-clamp-3">
                                                    {{ $itemModel->title }}
                                                </h3>
                                                <p class="text-[10px] mt-1 opacity-80 {{ $item['pastel']['text'] }}">by {{ $itemModel->author }}</p>
                                            </div>
                                            <div class="text-[7px] font-semibold tracking-widest uppercase opacity-60 {{ $item['pastel']['text'] }}">Original Manual</div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Card text details -->
                                <div class="mt-3">
                                    <p class="text-[10px] font-semibold text-muted-foreground uppercase tracking-wide">{{ $item['category'] }}</p>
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
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            Get
                                        </a>
                                    @else
                                        <form action="{{ route('checkout.start', ['book' => $itemModel]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="inline-flex h-8 items-center justify-center rounded-full bg-primary hover:bg-primary/90 text-primary-foreground text-xs font-semibold px-4 transition-colors cursor-pointer border-none">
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
