import * as React from "react";
import { Link, usePage } from "@inertiajs/react";
import type { SharedProps } from "@/types";

export default function Footer() {
    const { props } = usePage<SharedProps>();
    const { auth } = props;
    const user = auth.user;

    return (
        <footer className="border-t border-border/50 bg-card/30 backdrop-blur-md">
            <div className="mx-auto max-w-6xl px-6 py-16">
                {/* 4-Column Grid */}
                <div className="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    
                    {/* Column 1: Brand & Tagline */}
                    <div className="flex flex-col items-start gap-4">
                        <Link href="/" className="transition-transform duration-200 active:scale-95">
                            <img src="/logo.svg" alt="Paperback Logo" className="h-6 w-auto" />
                        </Link>
                        <p className="mt-2 text-xs leading-relaxed text-muted-foreground/80 max-w-xs">
                            Carefully curated systems design manuals, architectural deep-dives, and production-grade guidebooks for modern software engineering teams.
                        </p>
                        
                        {/* Stripe Secure Indicator */}
                        <div className="mt-4 flex items-center gap-1.5 text-[9px] font-bold tracking-[0.15em] text-muted-foreground/60 uppercase select-none">
                            <svg className="size-3 text-muted-foreground/50 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2.5">
                                <rect x="5" y="11" width="14" height="11" rx="1.5" ry="1.5" />
                                <path d="M8 11V7a4 4 0 018 0v4" />
                            </svg>
                            <span>Secured by Stripe</span>
                        </div>
                    </div>

                    {/* Column 2: Explore Catalog */}
                    <div className="flex flex-col gap-4">
                        <span className="text-[10px] font-bold tracking-[0.2em] text-muted-foreground/60 uppercase">
                            Explore
                        </span>
                        <nav className="flex flex-col gap-2.5 text-xs font-medium text-muted-foreground">
                            <Link href="/" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                Browse Books
                            </Link>
                            <Link href="/cart" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                Shopping Cart
                            </Link>
                        </nav>
                    </div>

                    {/* Column 3: Your Space */}
                    <div className="flex flex-col gap-4">
                        <span className="text-[10px] font-bold tracking-[0.2em] text-muted-foreground/60 uppercase">
                            Account
                        </span>
                        <nav className="flex flex-col gap-2.5 text-xs font-medium text-muted-foreground">
                            {user ? (
                                <>
                                    <Link href="/library" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                        Personal Library
                                    </Link>
                                    <Link href="/account/orders" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                        Order History
                                    </Link>
                                    <Link href="/account" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                        Account Settings
                                    </Link>
                                    {user.is_admin && (
                                        <a href="/admin" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200 font-semibold text-foreground/95">
                                            Admin Panel
                                        </a>
                                    )}
                                </>
                            ) : (
                                <>
                                    <Link href="/login" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                        Sign In
                                    </Link>
                                    <Link href="/register" className="hover:text-foreground hover:translate-x-0.5 transition-all duration-200">
                                        Create Account
                                    </Link>
                                </>
                            )}
                        </nav>
                    </div>

                    {/* Column 4: Our Guarantee */}
                    <div className="flex flex-col gap-4">
                        <span className="text-[10px] font-bold tracking-[0.2em] text-muted-foreground/60 uppercase">
                            Our Promise
                        </span>
                        <div className="flex flex-col gap-3.5 text-xs text-muted-foreground/80 leading-normal">
                            <div>
                                <span className="block font-semibold text-foreground/90">Lifetime Free Updates</span>
                                <span className="text-[11px] mt-0.5 block text-muted-foreground/75">Buy a publication once, download future revisions forever.</span>
                            </div>
                            <div>
                                <span className="block font-semibold text-foreground/90">Multiple Formats</span>
                                <span className="text-[11px] mt-0.5 block text-muted-foreground/75">All guidebooks are DRM-free and include PDF, EPUB, and MOBI versions.</span>
                            </div>
                        </div>
                    </div>

                </div>

                {/* Divider & Copyright */}
                <div className="border-t border-border/40 mt-12 pt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between text-xs text-muted-foreground/75">
                    <p>&copy; {new Date().getFullYear()} Paperback Bookstore. Premium Developer Publications.</p>
                    
                    {/* Formats Info */}
                    <div className="flex items-center gap-2 text-[10px] font-semibold text-muted-foreground/60 uppercase tracking-widest">
                        <span>PDF</span>
                        <span className="text-muted-foreground/30 font-light select-none">•</span>
                        <span>EPUB</span>
                        <span className="text-muted-foreground/30 font-light select-none">•</span>
                        <span>MOBI</span>
                    </div>
                </div>
            </div>
        </footer>
    );
}
