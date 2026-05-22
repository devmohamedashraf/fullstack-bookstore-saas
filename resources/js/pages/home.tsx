import { useState, useMemo } from "react";
import { Head, Link, router } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import BookCard from "@/components/book-card";
import BookCover from "@/components/book-cover";
import { Button } from "@/components/ui/button";
import { formatPrice, cn } from "@/lib/utils";
import type { BookData, Book } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    Search01Icon,
    FavouriteIcon,
    ShoppingBasket01Icon,
    Download01Icon,
    Book02Icon,
    AlertCircleIcon,
} from "@hugeicons/core-free-icons";

/* ─── Props ─── */

interface HomeProps {
    books: Book[];
    processedBooks: BookData[];
    categories: string[];
}

/* ─── Page Component ─── */

function Home({ books, processedBooks, categories }: HomeProps) {
    const [searchQuery, setSearchQuery] = useState("");
    const [activeCategory, setActiveCategory] = useState("All");

    const allCategories = useMemo(() => ["All", ...categories], [categories]);

    const featuredBook = processedBooks.length > 0 ? processedBooks[0] : null;

    const filteredBooks = useMemo(() => {
        return processedBooks.filter((bd) => {
            const q = searchQuery.toLowerCase().trim();
            const matchesQ =
                !q ||
                bd.model.title.toLowerCase().includes(q) ||
                bd.model.author.toLowerCase().includes(q) ||
                bd.category.toLowerCase().includes(q);
            const matchesCat = activeCategory === "All" || bd.category === activeCategory;
            return matchesQ && matchesCat;
        });
    }, [processedBooks, searchQuery, activeCategory]);

    const trending = ["Kubernetes", "Refactoring", "API Design", "Laravel"];

    function handleFeaturedBuy(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        if (featuredBook) {
            router.post(`/checkout/${featuredBook.model.id}`);
        }
    }

    return (
        <>
            <Head title="Paperback - Premium Developer Publications" />

            {/* 1. Hero Section */}
            <section className="py-12 md:py-16">
                <p className="text-sm font-medium text-primary">
                    A quiet corner of the internet for developers
                </p>
                <h1 className="mt-3 max-w-3xl text-balance text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl text-foreground font-sans">
                    Find your next favorite guidebook.
                </h1>
                <p className="mt-4 max-w-xl text-pretty leading-relaxed text-muted-foreground text-sm md:text-base">
                    Handpicked systems design, architectural deep-dives, and production-grade developer manuals — delivered instantly to your library.
                </p>

                {/* Search bar */}
                <div className="mt-8 flex max-w-xl items-center gap-2 rounded-full border border-border bg-card p-1.5 shadow-sm focus-within:border-foreground/30 focus-within:ring-1 focus-within:ring-border">
                    <div className="flex flex-1 items-center gap-2 pl-3">
                        <HugeiconsIcon icon={Search01Icon} size={16} strokeWidth={2.2} className="text-muted-foreground shrink-0" />
                        <input
                            type="search"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Filter these shelves by title, author, or keyword..."
                            className="h-10 w-full bg-transparent text-sm placeholder:text-muted-foreground focus:outline-none border-none outline-none p-0 focus:ring-0"
                        />
                    </div>
                </div>

                {/* Trending pills */}
                <div className="mt-5 flex flex-wrap items-center gap-2 text-xs">
                    <span className="text-muted-foreground">Trending</span>
                    {trending.map((term) => (
                        <button
                            key={term}
                            type="button"
                            onClick={() => setSearchQuery(term)}
                            className="rounded-full border border-border bg-card px-3 py-1 text-foreground transition-colors hover:border-foreground/40 cursor-pointer"
                        >
                            {term}
                        </button>
                    ))}
                </div>
            </section>

            {/* 2. Editor's Pick */}
            {featuredBook && !searchQuery && activeCategory === "All" && (
                <section aria-labelledby="featured-heading" className="mt-8 md:mt-12">
                    <div className="mb-8">
                        <div className="flex items-center gap-2">
                            <span className="flex h-5 w-5 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <HugeiconsIcon icon={FavouriteIcon} size={12} strokeWidth={2} className="fill-current" />
                            </span>
                            <span className="text-[11px] font-semibold text-primary">
                                Editor&apos;s pick
                            </span>
                        </div>
                        <h2 id="featured-heading" className="mt-3 text-2xl font-semibold tracking-tight md:text-3xl text-foreground">
                            Featured Publication
                        </h2>
                        <p className="mt-1.5 text-sm text-muted-foreground">
                            Our handpicked handbook for high-performance systems and development.
                        </p>
                    </div>

                    <article className="relative grid gap-6 md:grid-cols-[minmax(220px,280px)_1fr] md:gap-8 lg:gap-10">
                        {/* Left: Book Cover */}
                        <Link href={`/books/${featuredBook.model.slug}`} className="relative group/cover">
                            <div className="relative aspect-[2/3] w-full max-w-[260px] transition-transform duration-300 group-hover/cover:scale-[1.02] group-hover/cover:-translate-y-1">
                                <div className="absolute inset-3 translate-x-1 translate-y-2 rounded-md bg-foreground/5" />
                                <div className="relative aspect-[2/3] overflow-hidden rounded-md ring-1 ring-border/50">
                                    <BookCover
                                        book={featuredBook.model}
                                        pastel={featuredBook.pastel}
                                        className="w-full h-full"
                                    />
                                </div>
                                {featuredBook.hasPurchased && (
                                    <div className="absolute -top-2 -right-2 bg-emerald-600 text-white font-bold text-[8px] tracking-widest px-2.5 py-1 rounded-full shadow-md">
                                        Owned
                                    </div>
                                )}
                            </div>
                        </Link>

                        {/* Right: Content & CTA */}
                        <div className="flex flex-col justify-center">
                            <p className="text-[10px] font-bold text-muted-foreground/70">
                                {featuredBook.category}
                            </p>
                            <h3 className="mt-3 text-3xl font-bold leading-[1.1] tracking-tight md:text-[2.8rem] lg:text-[3.2rem] text-foreground">
                                <Link href={`/books/${featuredBook.model.slug}`} className="hover:text-primary transition-colors">
                                    {featuredBook.model.title}
                                </Link>
                            </h3>
                            <p className="mt-3 text-base text-muted-foreground">
                                by <span className="text-foreground font-semibold">{featuredBook.model.author}</span>
                            </p>

                            <div className="mt-4 h-px w-12 bg-border/60" />

                            <p className="mt-4 max-w-lg text-[15px] leading-relaxed text-muted-foreground">
                                {featuredBook.model.description ?? "Discover this comprehensive blueprint containing detailed system designs, advanced architectures, and modern frameworks designed explicitly for modern professionals."}
                            </p>

                            {/* Price & CTA Section */}
                            <div className="mt-8 pt-6 border-t border-border/60 max-w-lg flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                                <div className="space-y-1">
                                    <span className="text-xs font-semibold text-muted-foreground/80">Digital Edition</span>
                                    <div className="flex items-baseline gap-2.5">
                                        <span className="text-3xl font-extrabold tracking-tight text-foreground font-sans">
                                            ${formatPrice(featuredBook.model.price_minor_units)}
                                        </span>
                                        {featuredBook.oldPrice && (
                                            <>
                                                <span className="text-base text-muted-foreground/50 line-through font-sans">
                                                    ${formatPrice(featuredBook.oldPrice)}
                                                </span>
                                                <span className="rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-bold text-primary font-sans">
                                                    Save {Math.round(((featuredBook.oldPrice - featuredBook.model.price_minor_units) / featuredBook.oldPrice) * 100)}%
                                                </span>
                                            </>
                                        )}
                                    </div>
                                    <p className="text-[11px] text-muted-foreground/75 font-sans leading-normal">
                                        PDF, EPUB, MOBI formats • Lifetime updates
                                    </p>
                                </div>

                                <div className="shrink-0">
                                    {featuredBook.hasPurchased ? (
                                        <Button size="lg" className="w-full sm:w-auto gap-2 font-medium" variant="outline" render={<a href={featuredBook.downloadUrl} />}>
                                            <HugeiconsIcon icon={Download01Icon} size={16} strokeWidth={2} />
                                            Download Manual
                                        </Button>
                                    ) : (
                                        <form onSubmit={handleFeaturedBuy} className="w-full sm:w-auto">
                                            <Button type="submit" size="lg" className="w-full sm:w-auto gap-2 font-medium transition-all duration-200 active:translate-y-px hover:-translate-y-[1px]">
                                                <HugeiconsIcon icon={ShoppingBasket01Icon} size={16} strokeWidth={2} />
                                                Buy Now
                                            </Button>
                                        </form>
                                    )}
                                </div>
                            </div>
                        </div>
                    </article>
                </section>
            )}

            {/* 3. Category Tabs */}
            <section id="browse" className="mt-16 border-t border-border pt-12">
                <div className="flex items-end justify-between gap-4">
                    <div>
                        <h2 className="text-2xl font-semibold tracking-tight md:text-3xl text-foreground">
                            Browse the shelves
                        </h2>
                        <p className="mt-1.5 text-sm text-muted-foreground">
                            Curated picks updated every week.
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={() => setActiveCategory("All")}
                        className="hidden text-sm font-medium text-primary hover:underline sm:inline cursor-pointer"
                    >
                        View all
                    </button>
                </div>

                <div className="mt-6 -mx-6 overflow-x-auto px-6">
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
            </section>

            {/* 4. Books Grid */}
            <div className="mt-8">
                {filteredBooks.length > 0 ? (
                    <ul className="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
                        {filteredBooks.map((bd) => (
                            <BookCard key={bd.model.id} bookData={bd} />
                        ))}
                    </ul>
                ) : processedBooks.length > 0 ? (
                    <div className="mt-10 rounded-2xl border border-border bg-card p-12 text-center">
                        <HugeiconsIcon
                            icon={AlertCircleIcon}
                            size={32}
                            strokeWidth={2}
                            className="mx-auto text-muted-foreground mb-3"
                        />
                        <p className="text-base font-semibold text-foreground">
                            No matches found for your criteria.
                        </p>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Try typing a different keyword or resetting your category tab filter.
                        </p>
                        <Button
                            onClick={() => {
                                setSearchQuery("");
                                setActiveCategory("All");
                            }}
                            className="mt-4"
                            size="sm"
                            variant="secondary"
                        >
                            Reset All Filters
                        </Button>
                    </div>
                ) : (
                    <div className="col-span-full text-center py-20 border border-border bg-card rounded-2xl font-sans">
                        <HugeiconsIcon
                            icon={Book02Icon}
                            size={40}
                            strokeWidth={1.8}
                            className="text-muted-foreground mx-auto mb-4"
                        />
                        <h3 className="text-base font-bold text-foreground mb-1">
                            No publications found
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

Home.layout = (page: React.ReactNode) => {
    const books = (page as any)?.props?.books;
    return <AppLayout allBooks={books}>{page}</AppLayout>;
};

export default Home;
