import { useState, useRef, useEffect, type PropsWithChildren } from "react";
import { Link, usePage, router } from "@inertiajs/react";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogFooter,
    DialogTitle,
} from "@/components/ui/dialog";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import type { SharedProps, Book } from "@/types";

/* ─── SVG Icons (matching Hugeicons used in Blade) ─── */

const BookLogo = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" className="text-brand-foreground">
        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
        <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
        <path d="M11 6H15" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
        <path d="M11 10H15" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
    </svg>
);

const SearchIcon = ({ size = 16 }: { size?: number }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width={size} height={size} fill="none">
        <path d="M17.5 17.5L22 22" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
        <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" strokeWidth="2.2" strokeLinejoin="round" />
    </svg>
);

const ChevronDown = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" className="text-muted-foreground">
        <path d="M18 9L12 15L6 9" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
);

const HomeIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 21V12.5M12 21H18C19.6569 21 21 19.6569 21 18V10.1569C21 9.17295 20.5188 8.25191 19.7111 7.6946L14.7111 4.24629C13.1118 3.1423 10.8882 3.1423 9.28889 4.24629L4.28889 7.6946C3.48119 8.25191 3 9.17295 3 10.1569V18C3 19.6569 4.34315 21 6 21H12Z" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const SettingsIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round"/>
    </svg>
);

const LogoutIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 15L15 12M15 12L12 9M15 12H4M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 21 12 21" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const ArrowRightIcon = ({ size = 16 }: { size?: number }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width={size} height={size} fill="none">
        <path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const CloseIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const TickIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="text-emerald-600 shrink-0">
        <path d="M4 12L9 17L20 6M9 12L14 7" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const AlertCircleIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="shrink-0">
        <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2" />
        <path d="M12 8V12" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
        <circle cx="12" cy="16" r="1" fill="currentColor" />
    </svg>
);

const InfoIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="text-muted-foreground shrink-0">
        <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2" />
        <path d="M12 16V12" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
        <circle cx="12" cy="8" r="1" fill="currentColor"/>
    </svg>
);

const BookIconSmall = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="2" />
    </svg>
);

/* ─── Layout Component ─── */

interface AppLayoutProps extends PropsWithChildren {
    allBooks?: Book[];
}

export default function AppLayout({ children, allBooks: passedBooks }: AppLayoutProps) {
    const { auth, flash, books = [] } = usePage<SharedProps>().props;
    const allBooks = passedBooks ?? books;
    const user = auth.user;

    const [searchOpen, setSearchOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState("");
    const searchInputRef = useRef<HTMLInputElement>(null);

    useEffect(() => {
        if (searchOpen && searchInputRef.current) {
            searchInputRef.current.focus();
        }
    }, [searchOpen]);

    const filteredBooks = searchQuery.trim()
        ? allBooks.filter((book) => {
              const q = searchQuery.toLowerCase().trim();
              return (
                  book.title.toLowerCase().includes(q) ||
                  book.author.toLowerCase().includes(q)
              );
          })
        : [];

    function handleLogout(e: React.MouseEvent) {
        e.preventDefault();
        router.post("/logout");
    }

    return (
        <div className="flex flex-col min-h-screen justify-between">
            {/* ─── Header ─── */}
            <header className="sticky top-0 z-30 border-b border-border/60 bg-background/80 backdrop-blur-md">
                <div className="mx-auto flex max-w-6xl items-center justify-between gap-3 px-6 py-3">
                    {/* Logo */}
                    <Link
                        href="/"
                        className="flex items-center gap-2 group transition-transform duration-200 active:scale-95"
                    >
                        <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-brand-foreground transition-all duration-300 group-hover:scale-105 group-hover:shadow-md">
                            <BookLogo />
                        </span>
                        <span className="text-base font-bold tracking-tight text-foreground bg-clip-text">
                            Paperback
                        </span>
                    </Link>

                    {/* Navigation Actions */}
                    <div className="flex items-center gap-3">
                        {/* Search button */}
                        <button
                            onClick={() => {
                                setSearchOpen(true);
                                setSearchQuery("");
                            }}
                            className="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-card text-muted-foreground transition-all duration-150 ease-out hover:bg-muted hover:text-foreground active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand/20"
                            title="Search books..."
                        >
                            <SearchIcon />
                        </button>

                        {user ? (
                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <button className="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-border bg-card hover:bg-muted transition-all duration-150 ease-out active:scale-[0.97] cursor-pointer focus:outline-none">
                                        <span className="flex h-6 w-6 items-center justify-center rounded-full bg-brand/10 text-[10px] font-bold tracking-wider text-brand">
                                            {user.initials}
                                        </span>
                                        <span className="hidden md:inline text-xs font-semibold text-foreground/90 max-w-[120px] truncate">
                                            {user.name}
                                        </span>
                                        <ChevronDown />
                                    </button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end">
                                    <DropdownMenuLabel>
                                        <p className="text-xs text-muted-foreground">Signed in as</p>
                                        <p className="text-xs font-bold text-foreground truncate mt-0.5">{user.email}</p>
                                    </DropdownMenuLabel>
                                    <div className="p-1">
                                        <DropdownMenuItem asChild>
                                            <Link href="/">
                                                <HomeIcon />
                                                Browse Publications
                                            </Link>
                                        </DropdownMenuItem>
                                        {user.email === "admin@example.com" && (
                                            <DropdownMenuItem asChild>
                                                <a href="/admin" className="text-foreground">
                                                    <SettingsIcon />
                                                    Admin Panel
                                                </a>
                                            </DropdownMenuItem>
                                        )}
                                        <DropdownMenuItem
                                            onClick={handleLogout}
                                            className="text-destructive hover:text-destructive hover:bg-destructive/10 font-semibold"
                                        >
                                            <LogoutIcon />
                                            Sign Out
                                        </DropdownMenuItem>
                                    </div>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        ) : (
                            <>
                                <Link
                                    href="/login"
                                    className="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-semibold text-muted-foreground hover:bg-muted hover:text-foreground transition-all duration-150 active:scale-95"
                                >
                                    Sign In
                                </Link>
                                <Link
                                    href="/register"
                                    className="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-semibold text-primary-foreground hover:bg-primary/95 transition-all duration-150 active:scale-95"
                                >
                                    Get Started
                                </Link>
                            </>
                        )}
                    </div>
                </div>

                {/* Secondary Nav */}
                <nav className="mx-auto max-w-6xl px-6 border-t border-border/50">
                    <ul className="flex items-center gap-6 text-sm">
                        <li className="relative">
                            <Link
                                href="/"
                                className="inline-flex items-center py-3.5 font-medium transition-colors text-foreground text-sm"
                            >
                                Browse
                            </Link>
                            <span
                                aria-hidden="true"
                                className="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-brand"
                            />
                        </li>
                    </ul>
                </nav>
            </header>

            {/* ─── Search Dialog ─── */}
            <Dialog open={searchOpen} onOpenChange={setSearchOpen}>
                <DialogContent className="flex flex-col max-h-[480px]">
                    <DialogTitle className="sr-only">Search books</DialogTitle>
                    <DialogHeader>
                        <SearchIcon size={18} />
                        <input
                            ref={searchInputRef}
                            type="search"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Type to search books or authors..."
                            className="flex-1 bg-transparent text-base text-foreground placeholder:text-muted-foreground focus:outline-none border-none outline-none p-0 focus:ring-0"
                        />
                        <kbd className="hidden sm:inline-block px-2 py-0.5 text-[10px] font-medium text-muted-foreground bg-muted border border-border/60 rounded">
                            ESC
                        </kbd>
                        <button
                            onClick={() => setSearchOpen(false)}
                            className="text-muted-foreground hover:text-foreground p-1 rounded-md hover:bg-muted transition-colors cursor-pointer"
                        >
                            <CloseIcon />
                        </button>
                    </DialogHeader>

                    <div className="flex-1 overflow-y-auto p-4 min-h-[160px]">
                        {!searchQuery && (
                            <div className="flex flex-col items-center justify-center py-10 text-center text-muted-foreground">
                                <SearchIcon size={28} />
                                <p className="text-xs mt-2">
                                    Search across our premium digital publications catalog.
                                </p>
                            </div>
                        )}

                        {searchQuery && filteredBooks.length > 0 && (
                            <div className="space-y-1.5">
                                {filteredBooks.map((book) => (
                                    <Link
                                        key={book.id}
                                        href={`/books/${book.slug}`}
                                        className="flex items-center gap-4 p-3 rounded-xl hover:bg-muted/70 transition-all border border-transparent hover:border-border/40 group active:scale-[0.99]"
                                        onClick={() => setSearchOpen(false)}
                                    >
                                        <div className="flex h-12 w-10 shrink-0 items-center justify-center rounded-lg bg-brand/5 text-brand group-hover:bg-brand/10 transition-colors">
                                            <BookIconSmall />
                                        </div>
                                        <div className="flex-1 min-w-0">
                                            <h4 className="text-sm font-semibold text-foreground truncate group-hover:text-brand transition-colors">
                                                {book.title}
                                            </h4>
                                            <p className="text-xs text-muted-foreground truncate mt-0.5">
                                                by {book.author}
                                            </p>
                                        </div>
                                        <div className="text-xs font-bold text-foreground px-2.5 py-1 bg-muted rounded-full shrink-0">
                                            ${(book.price_minor_units / 100).toFixed(2)}
                                        </div>
                                        <ArrowRightIcon />
                                    </Link>
                                ))}
                            </div>
                        )}

                        {searchQuery && filteredBooks.length === 0 && (
                            <div className="flex flex-col items-center justify-center py-10 text-center">
                                <AlertCircleIcon />
                                <p className="text-sm font-semibold text-foreground mt-2">
                                    No matches found
                                </p>
                                <p className="text-xs text-muted-foreground mt-0.5">
                                    Please check spelling or try another title/author.
                                </p>
                            </div>
                        )}
                    </div>

                    <DialogFooter>
                        <span>
                            {searchQuery
                                ? `Found ${filteredBooks.length} match(es)`
                                : `Catalog containing ${allBooks.length} books ready.`}
                        </span>
                        <button
                            onClick={() => setSearchOpen(false)}
                            className="text-brand hover:underline flex items-center gap-1 cursor-pointer"
                        >
                            Close
                            <ArrowRightIcon size={12} />
                        </button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>

            {/* ─── Main Content ─── */}
            <main className="flex-grow mx-auto max-w-6xl w-full px-6 pb-20 pt-8">
                {/* Flash Messages */}
                {flash.success && (
                    <div className="mb-8 p-4 border border-emerald-600/30 bg-emerald-500/10 text-emerald-800 rounded-xl text-sm flex items-center gap-3">
                        <TickIcon />
                        <span className="font-medium">{flash.success}</span>
                    </div>
                )}
                {flash.error && (
                    <div className="mb-8 p-4 border border-red-600/30 bg-red-500/10 text-red-800 rounded-xl text-sm flex items-center gap-3">
                        <span className="text-red-600"><AlertCircleIcon /></span>
                        <span className="font-medium">{flash.error}</span>
                    </div>
                )}
                {flash.info && (
                    <div className="mb-8 p-4 border border-border bg-muted text-muted-foreground rounded-xl text-sm flex items-center gap-3">
                        <InfoIcon />
                        <span className="font-medium">{flash.info}</span>
                    </div>
                )}

                {children}
            </main>

            {/* ─── Footer ─── */}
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
        </div>
    );
}
