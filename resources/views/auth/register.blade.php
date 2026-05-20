@extends('layouts.app')

@section('title', 'Create Account - Paperback')

@section('content')
<div class="max-w-md mx-auto py-12 md:py-16">
    <div class="bg-card border border-border rounded-2xl p-8 md:p-10 shadow-xs">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="font-serif text-3xl tracking-tight text-foreground">Create Account</h2>
            <p class="text-sm text-muted-foreground mt-2">Start building your premium developer manual library</p>
        </div>

        <!-- Form -->
        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <!-- Name -->
            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Full Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                       class="w-full rounded-full border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                       placeholder="Jane Doe">
                @error('name')
                    <span class="text-destructive text-xs mt-1 font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full rounded-full border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                       placeholder="jane@example.com">
                @error('email')
                    <span class="text-destructive text-xs mt-1 font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Password</label>
                <input type="password" name="password" id="password" required autocomplete="new-password"
                       class="w-full rounded-full border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                       placeholder="••••••••">
                @error('password')
                    <span class="text-destructive text-xs mt-1 font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="flex flex-col gap-1.5">
                <label for="password-confirm" class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password-confirm" required autocomplete="new-password"
                       class="w-full rounded-full border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                       placeholder="••••••••">
            </div>

            <!-- Submit -->
            <button type="submit" class="inline-flex w-full h-11 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground hover:bg-primary/95 transition-colors cursor-pointer border-none mt-2">
                Register
            </button>
        </form>

        <!-- Footer / Redirect -->
        <div class="text-center mt-8 pt-6 border-t border-border/60">
            <p class="text-sm text-muted-foreground">
                Already registered?
                <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline ml-1">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
