import * as React from "react";
import { Link, usePage } from "@inertiajs/react";
import type { SharedProps } from "@/types";

export default function Footer() {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

    return (
        <footer className="border-t border-border/60 bg-card">
            <div className="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center">
                <div className="flex items-center gap-2">
                    <span className="flex h-8 w-8 items-center justify-center rounded-md bg-brand text-brand-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none" className="text-brand-foreground">
                            <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="2.2" strokeLinejoin="round" />
                            <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" strokeWidth="2.2" strokeLinejoin="round" />
                        </svg>
                    </span>
                    <span className="text-sm font-semibold text-foreground">
                        Paperback
                    </span>
                    <span className="ml-3 text-xs text-muted-foreground">
                        &copy; {new Date().getFullYear()} Paperback Bookstore. Premium Developer Publications. Secured via Stripe.
                    </span>
                </div>
                <nav className="flex items-center gap-5 text-sm text-muted-foreground">
                    <Link href="/" className="hover:text-foreground transition-colors">
                        Browse
                    </Link>
                    {user ? (
                        <Link href="/" className="hover:text-foreground transition-colors">
                            Library
                        </Link>
                    ) : (
                        <>
                            <Link href="/login" className="hover:text-foreground transition-colors">
                                Sign In
                            </Link>
                            <Link href="/register" className="hover:text-foreground transition-colors">
                                Register
                            </Link>
                        </>
                    )}
                </nav>
            </div>
        </footer>
    );
}
