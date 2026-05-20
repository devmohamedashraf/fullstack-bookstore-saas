@extends('layouts.app')

@section('title', 'Purchase Complete - Paperback')

@section('content')
<div class="max-w-2xl mx-auto py-12 md:py-16">
    <div class="bg-card border border-border rounded-2xl p-8 md:p-12 text-center shadow-xs">

        @if($isUnlocked)
            <!-- Success Icon -->
            <div class="w-16 h-16 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>

            <h1 class="font-serif text-3xl text-foreground tracking-tight mb-3">Thank You for Your Purchase!</h1>
            <p class="text-muted-foreground max-w-md mx-auto mb-8 text-sm leading-relaxed">
                Your payment was captured successfully and your digital ebook entitlement has been unlocked.
            </p>
        @else
            <!-- Processing Icon -->
            <div class="w-16 h-16 bg-primary/5 border border-primary/20 rounded-full flex items-center justify-center mx-auto mb-6 text-foreground animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7 animate-spin">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </div>

            <h1 class="font-serif text-3xl text-foreground tracking-tight mb-3">Securing Your Order...</h1>
            <p class="text-muted-foreground max-w-md mx-auto mb-8 text-sm leading-relaxed">
                We are securing your digital copy. This page will refresh automatically once your purchase is verified.
            </p>
        @endif

        <!-- Order details summary card -->
        <div class="border border-border bg-background/50 rounded-xl p-6 text-left mb-8 flex flex-col gap-3">
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground border-b border-border pb-2 mb-1">Receipt Summary</h3>
            <div class="flex justify-between text-sm">
                <span class="text-muted-foreground">Order ID:</span>
                <span class="font-mono text-foreground text-xs select-all">{{ $order->id }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-muted-foreground">Item:</span>
                <span class="font-semibold text-foreground">{{ $book->title }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-muted-foreground">Author:</span>
                <span class="font-semibold text-foreground">{{ $book->author }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-muted-foreground">Total Paid:</span>
                <span class="font-bold text-foreground">${{ number_format($order->amount_minor_units / 100, 2) }}</span>
            </div>
            <div class="flex justify-between text-sm items-center mt-1 border-t border-border/60 pt-3">
                <span class="text-muted-foreground">Status:</span>
                @if($isUnlocked || $order->status === 'completed')
                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-semibold uppercase tracking-widest bg-emerald-500/10 text-emerald-700 border border-emerald-500/20">Completed</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-semibold uppercase tracking-widest bg-muted text-muted-foreground border border-border">Pending</span>
                @endif
            </div>
        </div>

        <!-- Action Button -->
        <div class="flex flex-col gap-3">
            @if($isUnlocked)
                <a href="{{ $downloadUrl }}"
                   class="inline-flex w-full h-11 items-center justify-center gap-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition-colors border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Download Secure Ebook (PDF/EPUB)
                </a>
            @else
                <button onclick="window.location.reload();"
                        class="inline-flex w-full h-11 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground hover:bg-primary/95 transition-colors cursor-pointer border-none">
                    Refresh Page
                </button>
            @endif

            <a href="{{ route('home') }}" class="text-sm font-semibold text-muted-foreground hover:text-brand transition-colors mt-4 block">
                Return to Bookstore Home
            </a>
        </div>
    </div>
</div>

@if(! $isUnlocked)
    <!-- Instant Webhook Polling Script -->
    <script>
        setTimeout(function() {
            window.location.reload();
        }, 4000); // Poll and reload page every 4 seconds until fulfilled
    </script>
@endif
@endsection
