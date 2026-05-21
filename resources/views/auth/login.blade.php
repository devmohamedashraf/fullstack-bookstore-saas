@extends('layouts.app')

@section('title', 'Sign In - Paperback')

@section('content')
<div class="max-w-md mx-auto py-12 md:py-16">
    <div class="bg-card border border-border rounded-2xl p-8 md:p-10 shadow-xs">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold tracking-tight text-foreground font-sans">Welcome Back</h2>
            <p class="text-xs text-muted-foreground mt-2">Sign in to access your digital publication library</p>
        </div>

        <!-- Form -->
        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[10px] font-bold tracking-wider text-muted-foreground/90">Email Address</label>
                <div class="relative flex items-center">
                    <span class="absolute left-4 text-muted-foreground/60">
                        <!-- Hugeicons: mail-02 -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                            <path d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z" stroke="currentColor" stroke-width="2" />
                            <path d="M6 8L10.2686 11.5571C11.2504 12.3753 12.7496 12.3753 13.7314 11.5571L18 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                           class="w-full rounded-xl border border-border bg-background pl-11 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 transition-all focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                           placeholder="you@example.com">
                </div>
                @error('email')
                    <span class="text-destructive text-xs mt-1 font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-[10px] font-bold tracking-wider text-muted-foreground/90">Password</label>
                <div class="relative flex items-center">
                    <span class="absolute left-4 text-muted-foreground/60">
                        <!-- Hugeicons: lock-02 -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
                            <path d="M6 10V8C6 4.68629 8.68629 2 12 2C15.3137 2 18 4.68629 18 8V10" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M4 14C4 11.1716 4 9.75736 4.87868 8.87868C5.75736 8 7.17157 8 10 8H14C16.8284 8 18.2426 8 19.1213 8.87868C20 9.75736 20 11.1716 20 14C20 16.8284 20 18.2426 19.1213 19.1213C18.2426 20 16.8284 20 14 20H10C7.17157 20 5.75736 20 4.87868 19.1213C4 18.2426 4 16.8284 4 14Z" stroke="currentColor" stroke-width="2" />
                            <path d="M12 13V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <input type="password" name="password" id="password" required autocomplete="current-password"
                           class="w-full rounded-xl border border-border bg-background pl-11 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 transition-all focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border" 
                           placeholder="••••••••">
                </div>
                @error('password')
                    <span class="text-destructive text-xs mt-1 font-semibold">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember me Custom Checkbox -->
            <div class="flex items-center" x-data="{ checked: {{ old('remember') ? 'true' : 'false' }} }">
                <input id="remember" name="remember" type="checkbox" class="hidden" x-model="checked">
                <button 
                    type="button"
                    @click="checked = !checked"
                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border transition-all duration-150 ease-out cursor-pointer"
                    :class="checked ? 'bg-primary border-primary text-primary-foreground scale-95' : 'bg-background border-border hover:border-muted-foreground/60'"
                >
                    <!-- Hugeicons: tick-01 -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" x-show="checked">
                        <path d="M5 12L10 17L20 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <span @click="checked = !checked" class="ml-2.5 block text-xs font-semibold text-muted-foreground/90 hover:text-foreground cursor-pointer select-none transition-colors">
                    Remember my session
                </span>
            </div>

            <!-- Submit -->
            <button 
                type="submit" 
                class="inline-flex w-full h-11 items-center justify-center rounded-xl bg-secondary text-sm font-semibold text-secondary-foreground hover:bg-secondary/95 transition-all duration-150 ease-out active:scale-[0.98] cursor-pointer border-none shadow-sm"
            >
                Sign In
            </button>
        </form>

        <!-- Footer / Redirect -->
        <div class="text-center mt-8 pt-6 border-t border-border/60">
            <p class="text-xs text-muted-foreground">
                New to Paperback?
                <a href="{{ route('register') }}" class="font-bold text-primary hover:underline ml-1">Create an account</a>
            </p>
        </div>
    </div>
</div>
@endsection
