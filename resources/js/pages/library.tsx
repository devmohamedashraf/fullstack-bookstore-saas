import { useState, useMemo } from "react";
import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import BookCard from "@/components/book-card";
import { Button } from "@/components/ui/button";
import { cn } from "@/lib/utils";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { HugeiconsIcon } from "@hugeicons/react";
import { ArrowDown01Icon } from "@hugeicons/core-free-icons";
import type { BookData, Book } from "@/types";

/* ─── Icon Components ─── */

const SearchIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" className="text-muted-foreground shrink-0 transition-colors group-focus-within:text-primary">
        <path d="M17.5 17.5L22 22" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
        <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" strokeWidth="2.2" strokeLinejoin="round" />
    </svg>
);

const FilterIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none" className="text-current">
        <path d="M3 6H21M6 12H18M10 18H14" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
);

const BookAlertIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="40" height="40" fill="none" className="text-muted-foreground mx-auto mb-4">
        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="1.8" strokeLinejoin="round" />
        <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" strokeWidth="1.8" strokeLinejoin="round" />
    </svg>
);

/* ─── Props ─── */

interface LibraryProps {
    books: Book[];
    processedBooks: BookData[];
    categories: string[];
}

type SortOption = "newest" | "price_asc" | "price_desc" | "rating";

/* ─── Page Component ─── */

function Library({ books, processedBooks, categories }: LibraryProps) {
    const [searchQuery, setSearchQuery] = useState("");
    const [activeCategory, setActiveCategory] = useState("All");
    const [sortBy, setSortBy] = useState<SortOption>("newest");

    const allCategories = useMemo(() => ["All", ...categories], [categories]);

    // Client-side filtering and sorting
    const filteredAndSortedBooks = useMemo(() => {
        // 1. Filter
        const filtered = processedBooks.filter((bd) => {
            const q = searchQuery.toLowerCase().trim();
            const matchesQ =
                !q ||
                bd.model.title.toLowerCase().includes(q) ||
                bd.model.author.toLowerCase().includes(q) ||
                bd.category.toLowerCase().includes(q) ||
                (bd.model.description && bd.model.description.toLowerCase().includes(q));
            
            const matchesCat = activeCategory === "All" || bd.category === activeCategory;
            return matchesQ && matchesCat;
        });

        // 2. Sort
        return [...filtered].sort((a, b) => {
            switch (sortBy) {
                case "price_asc":
                    return a.model.price_minor_units - b.model.price_minor_units;
                case "price_desc":
                    return b.model.price_minor_units - a.model.price_minor_units;
                case "rating":
                    return b.rating - a.rating;
                case "newest":
                default:
                    // Since processedBooks is already pre-sorted by newest-first, we preserve original array indices
                    const indexA = processedBooks.findIndex((x) => x.model.id === a.model.id);
                    const indexB = processedBooks.findIndex((x) => x.model.id === b.model.id);
                    return indexA - indexB;
            }
        });
    }, [processedBooks, searchQuery, activeCategory, sortBy]);

    return (
        <>
            <Head title="Library - Browse Manuals & Guides" />

            {/* 1. Header Section */}
            <section className="py-12 md:py-16">
                <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-3">
                            <span className="text-xs font-bold uppercase tracking-wider text-primary">
                                Catalog Exploration
                            </span>
                            <span className="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-semibold text-primary">
                                {processedBooks.length} Guidebooks
                            </span>
                        </div>
                        <h1 className="mt-3 text-4xl font-semibold leading-[1.05] tracking-tight md:text-5xl text-foreground font-sans">
                            The Library
                        </h1>
                        <p className="mt-3 max-w-xl text-pretty leading-relaxed text-muted-foreground text-sm">
                            Browse and discover our catalog of production-grade software engineering manuals, architectural deep-dives, and systems design guidebooks.
                        </p>
                    </div>
                </div>

                {/* Search and Filters Controls */}
                <div className="mt-8 flex flex-col md:flex-row gap-4 items-stretch md:items-center justify-between">
                    {/* Borderless spacious search input */}
                    <div className="flex flex-1 max-w-xl items-center gap-2 rounded-full border border-border bg-card p-1.5 shadow-sm focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-border group transition-all duration-200">
                        <div className="flex flex-1 items-center gap-2 pl-3">
                            <SearchIcon />
                            <input
                                type="search"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Search by title, author, description, or keyword..."
                                className="h-10 w-full bg-transparent text-sm placeholder:text-muted-foreground focus:outline-none border-none outline-none p-0 focus:ring-0"
                            />
                        </div>
                    </div>

                    {/* Sorting dropdown */}
                    <div className="flex items-center gap-2 shrink-0">
                        <label htmlFor="sort-select" className="text-xs font-medium text-muted-foreground flex items-center gap-1.5">
                            <FilterIcon />
                            Sort by
                        </label>
                        <Select value={sortBy} onValueChange={(val: string | null) => { if (val) setSortBy(val as SortOption); }}>
                            <SelectTrigger
                                id="sort-select"
                                className="h-10 rounded-full border border-border bg-card pl-4 pr-3.5 text-xs text-foreground font-medium hover:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-primary/20 cursor-pointer w-[160px] flex items-center justify-between gap-1"
                            >
                                <SelectValue placeholder="Sort by" />
                                <HugeiconsIcon icon={ArrowDown01Icon} size={12} strokeWidth={1.5} className="text-muted-foreground" />
                            </SelectTrigger>
                            <SelectContent align="end">
                                <SelectItem value="newest">Newest First</SelectItem>
                                <SelectItem value="price_asc">Price: Low to High</SelectItem>
                                <SelectItem value="price_desc">Price: High to Low</SelectItem>
                                <SelectItem value="rating">Rating: High to Low</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                {/* Categories Horizontal Bar */}
                <div className="mt-6 border-t border-border/50 pt-5">
                    <div className="-mx-6 overflow-x-auto px-6">
                        <div role="tablist" className="flex gap-2 pb-1">
                            {allCategories.map((cat) => (
                                <button
                                    key={cat}
                                    type="button"
                                    role="tab"
                                    aria-selected={activeCategory === cat}
                                    onClick={() => setActiveCategory(cat)}
                                    className={cn(
                                        "shrink-0 rounded-full border px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer",
                                        activeCategory === cat
                                            ? "border-foreground bg-foreground text-background font-semibold"
                                            : "border-border bg-card text-muted-foreground hover:border-foreground/30 hover:text-foreground"
                                    )}
                                >
                                    {cat}
                                </button>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* 2. Catalog Grid */}
            <div className="pb-16">
                {filteredAndSortedBooks.length > 0 ? (
                    <ul className="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
                        {filteredAndSortedBooks.map((bd) => (
                            <BookCard key={bd.model.id} bookData={bd} />
                        ))}
                    </ul>
                ) : processedBooks.length > 0 ? (
                    <div className="mt-4 rounded-2xl border border-border bg-card p-12 text-center shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="none" className="mx-auto text-muted-foreground mb-3">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2" />
                            <path d="M12 8V12" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                            <circle cx="12" cy="16" r="1" fill="currentColor" />
                        </svg>
                        <p className="text-base font-semibold text-foreground">
                            No books match your criteria.
                        </p>
                        <p className="mt-1 text-sm text-muted-foreground max-w-md mx-auto">
                            We couldn't find anything matching your search queries or category filters. Try clearing your search or switching categories.
                        </p>
                        <Button
                            onClick={() => {
                                setSearchQuery("");
                                setActiveCategory("All");
                                setSortBy("newest");
                            }}
                            className="mt-5"
                            size="sm"
                            variant="secondary"
                        >
                            Reset Filters
                        </Button>
                    </div>
                ) : (
                    <div className="text-center py-20 border border-border bg-card rounded-2xl font-sans">
                        <BookAlertIcon />
                        <h3 className="text-base font-bold text-foreground mb-1">
                            No publications available
                        </h3>
                        <p className="text-xs text-muted-foreground">
                            Please check back later or seed the catalog.
                        </p>
                    </div>
                )}
            </div>
        </>
    );
}

Library.layout = (page: React.ReactNode) => {
    const books = (page as any)?.props?.books;
    return <AppLayout allBooks={books}>{page}</AppLayout>;
};

export default Library;
