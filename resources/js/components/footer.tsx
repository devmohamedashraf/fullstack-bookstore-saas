import * as React from "react";
import { Link, usePage } from "@inertiajs/react";
import type { SharedProps } from "@/types";

export default function Footer() {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

    return (
        <footer className="border-t border-border/60 bg-card">
            <div className="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <Link href="/" className="transition-transform duration-200 active:scale-95">
                        <img src="/logo.svg" alt="Paperback Logo" className="h-6 w-auto" />
                    </Link>
                    <span className="text-xs text-muted-foreground sm:ml-3">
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
