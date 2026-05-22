import { useState } from "react";
import { Head, Link, router, usePage } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import BookCard from "@/components/book-card";
import BookCover from "@/components/book-cover";
import { Button } from "@/components/ui/button";
import { formatPrice, cn } from "@/lib/utils";
import type { Book, BookData, SharedProps } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    Download01Icon,
    Shield01Icon,
    FavouriteIcon,
    Share01Icon,
    ArrowRight01Icon,
    ShoppingBasket01Icon,
    Loading03Icon,
} from "@hugeicons/core-free-icons";

/* ─── Props ─── */

interface ShowProps {
    book: Book;
    bookData: BookData;
    related: BookData[];
    isInCart: boolean;
}

/* ─── Page Component ─── */

function Show({ book, bookData, related, isInCart }: ShowProps) {
    const { isFavorite } = bookData;
    const { auth } = usePage<SharedProps>().props;

    const [isAddingToCart, setIsAddingToCart] = useState(false);
    const [isBuying, setIsBuying] = useState(false);
    const [isTogglingFavorite, setIsTogglingFavorite] = useState(false);

    function handleAddToCart() {
        if (!auth.user) {
            router.visit("/login");
            return;
        }
        setIsAddingToCart(true);
        router.post(`/cart/${book.id}`, {}, { 
            preserveScroll: true,
            onFinish: () => setIsAddingToCart(false),
        });
    }

    function handleBuy(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        setIsBuying(true);
        router.post(`/checkout/${book.id}`, {}, {
            onFinish: () => setIsBuying(false),
        });
    }

    function handleToggleFavorite() {
        setIsTogglingFavorite(true);
        router.post(`/favorites/${book.id}/toggle`, {}, { 
            preserveState: true, 
            preserveScroll: true,
            onFinish: () => setIsTogglingFavorite(false),
        });
    }

    return (
        <>
            <Head title={`${book.title} - Paperback Digital Bookstore`} />

            <div className="mx-auto max-w-6xl">
                {/* Breadcrumb */}
                <nav aria-label="Breadcrumb" className="flex items-center gap-1.5 text-xs md:text-sm text-muted-foreground">
                    <Link href="/" className="hover:text-foreground transition-colors">
                        Home
                    </Link>
                    <HugeiconsIcon icon={ArrowRight01Icon} size={12} strokeWidth={2.5} className="text-muted-foreground/60 shrink-0" />
                    <Link href="/#browse" className="hover:text-foreground transition-colors">
                        {bookData.category}
                    </Link>
                    <HugeiconsIcon icon={ArrowRight01Icon} size={12} strokeWidth={2.5} className="text-muted-foreground/60 shrink-0" />
                    <span className="truncate text-foreground font-medium">{book.title}</span>
                </nav>

                {/* Two-Column Layout */}
                <div className="mt-8 grid gap-8 md:grid-cols-[340px_1fr]">
                    {/* Left: Book Cover */}
                    <div className="md:sticky md:top-28 md:self-start">
                        <div className="relative mx-auto aspect-[2/3] w-full max-w-[340px] overflow-hidden rounded-lg bg-muted shadow-xs ring-1 ring-border/50">
                            <BookCover
                                book={book}
                                pastel={bookData.pastel}
                                className="w-full h-full"
                            />
                            {bookData.hasPurchased && (
                                <div className="absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[10px] tracking-widest px-3 py-1 rounded-full shadow-md">
                                    Owned
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Right: Details */}
                    <div className="flex flex-col">
                        <p className="text-xs tracking-wider text-primary font-semibold">{bookData.category}</p>
                        <h1 className="mt-2 text-3xl font-bold leading-[1.1] tracking-tight md:text-5xl text-foreground">
                            {book.title}
                        </h1>
                        <p className="mt-2 text-base text-muted-foreground">
                            by <span className="text-foreground font-medium">{book.author}</span>
                        </p>

                        {/* Price */}
                        <div className="mt-6 flex items-end gap-3">
                            <span className="text-3xl font-semibold tracking-tight text-foreground">
                                ${formatPrice(book.price_minor_units)}
                            </span>
                            {bookData.oldPrice && (
                                <>
                                    <span className="text-base text-muted-foreground line-through">
                                        ${formatPrice(bookData.oldPrice)}
                                    </span>
                                    <span className="rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-semibold text-primary">
                                        Save {Math.round(((bookData.oldPrice - book.price_minor_units) / bookData.oldPrice) * 100)}%
                                    </span>
                                </>
                            )}
                        </div>

                        {/* Description */}
                        <p className="mt-6 max-w-xl text-sm md:text-base leading-relaxed text-muted-foreground/90 text-pretty">
                            {book.description ?? "Discover this comprehensive blueprint containing detailed system designs, advanced architectures, and modern frameworks designed explicitly for modern professionals."}
                        </p>

                        {/* Actions */}
                        <div className="mt-8 flex flex-wrap items-center gap-3">
                            {bookData.hasPurchased ? (
                                <Button
                                    render={<a href={bookData.downloadUrl} />}
                                    size="lg"
                                    className="font-semibold transition-all active:scale-95 gap-2 h-9 rounded-full"
                                >
                                    <HugeiconsIcon icon={Download01Icon} size={16} strokeWidth={2} />
                                    Download Ebook
                                </Button>
                            ) : (
                                <>
                                    {isInCart ? (
                                        <Button
                                            variant="secondary"
                                            render={<Link href="/cart" />}
                                            className="font-semibold transition-all active:scale-95 gap-2 h-9 rounded-full"
                                            size="lg"
                                        >
                                            <HugeiconsIcon icon={ShoppingBasket01Icon} size={16} strokeWidth={2} />
                                            Go to Cart
                                        </Button>
                                    ) : (
                                        <Button
                                            onClick={handleAddToCart}
                                            variant="default"
                                            disabled={isAddingToCart}
                                            className="font-semibold transition-all active:scale-95 gap-2 h-9 rounded-full"
                                            size="lg"
                                        >
                                            {isAddingToCart ? (
                                                <>
                                                    <HugeiconsIcon
                                                        icon={Loading03Icon}
                                                        size={16}
                                                        strokeWidth={2}
                                                        className="animate-spin text-current shrink-0"
                                                    />
                                                    Adding...
                                                </>
                                            ) : (
                                                <>
                                                    <HugeiconsIcon icon={ShoppingBasket01Icon} size={16} strokeWidth={2} />
                                                    Add to Cart
                                                </>
                                            )}
                                        </Button>
                                    )}
                                    <form onSubmit={handleBuy} className="inline-flex">
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            size="lg"
                                            disabled={isBuying}
                                            className="rounded-full"
                                        >
                                            {isBuying ? (
                                                <>
                                                    <HugeiconsIcon
                                                        icon={Loading03Icon}
                                                        size={16}
                                                        strokeWidth={2}
                                                        className="animate-spin text-current shrink-0"
                                                    />
                                                    Processing...
                                                </>
                                            ) : (
                                                "Buy Now"
                                            )}
                                        </Button>
                                    </form>
                                </>
                            )}

                            <Button
                                variant="outline"
                                size="icon-lg"
                                aria-label={isFavorite ? "Remove from wishlist" : "Save to wishlist"}
                                disabled={isTogglingFavorite}
                                onClick={handleToggleFavorite}
                                className={cn(
                                    "h-9 w-9 rounded-full",
                                    isFavorite ? "text-rose-500 border-rose-200/50" : ""
                                )}
                            >
                                {isTogglingFavorite ? (
                                    <HugeiconsIcon
                                        icon={Loading03Icon}
                                        size={18}
                                        strokeWidth={2}
                                        className="animate-spin text-rose-500 shrink-0"
                                    />
                                ) : (
                                    <HugeiconsIcon
                                        icon={FavouriteIcon}
                                        size={18}
                                        strokeWidth={2}
                                        className={cn("transition-colors", isFavorite ? "text-rose-500" : "")}
                                    />
                                )}
                            </Button>
                            <Button variant="outline" size="icon-lg" aria-label="Share" className="h-9 w-9 rounded-full">
                                <HugeiconsIcon icon={Share01Icon} size={18} strokeWidth={2} />
                            </Button>
                        </div>

                        {/* Digital Product Features */}
                        <div className="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-8 border-t border-border/40 pt-6">
                            <div className="flex gap-3">
                                <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary/[0.04] text-primary dark:bg-primary/[0.08]">
                                    <HugeiconsIcon icon={Download01Icon} size={16} strokeWidth={2} />
                                </div>
                                <div>
                                    <h4 className="text-sm font-semibold text-foreground">Instant Delivery</h4>
                                    <p className="mt-1 text-xs text-muted-foreground leading-normal">
                                        Access your PDF, EPUB, and source files immediately after completing your purchase.
                                    </p>
                                </div>
                            </div>
                            <div className="flex gap-3">
                                <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary/[0.04] text-primary dark:bg-primary/[0.08]">
                                    <HugeiconsIcon icon={Shield01Icon} size={16} strokeWidth={2} />
                                </div>
                                <div>
                                    <h4 className="text-sm font-semibold text-foreground">Lifetime Access</h4>
                                    <p className="mt-1 text-xs text-muted-foreground leading-normal">
                                        Yours forever. Receive free version updates and new formats directly in your library.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {/* Product Specs */}
                        <section className="mt-10 border-t border-border pt-8">
                            <h2 className="text-base font-semibold text-foreground">Product details</h2>
                            <dl className="mt-4 grid gap-x-8 gap-y-3.5 text-sm sm:grid-cols-2">
                                <div className="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                                    <dt className="text-muted-foreground">Pages</dt>
                                    <dd className="font-medium text-foreground">{bookData.pages}</dd>
                                </div>
                                <div className="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                                    <dt className="text-muted-foreground">Publisher</dt>
                                    <dd className="font-medium text-foreground">{bookData.publisher}</dd>
                                </div>
                                <div className="flex justify-between gap-4 border-b border-border/60 pb-3.5 sm:border-0 sm:pb-0">
                                    <dt className="text-muted-foreground">Language</dt>
                                    <dd className="font-medium text-foreground">{bookData.language}</dd>
                                </div>
                                <div className="flex justify-between gap-4">
                                    <dt className="text-muted-foreground">ISBN</dt>
                                    <dd className="font-medium text-foreground tabular-nums">{bookData.isbn}</dd>
                                </div>
                            </dl>
                        </section>
                    </div>
                </div>

                {/* Related Books */}
                {related.length > 0 && (
                    <section className="mt-20 border-t border-border pt-12">
                        <div className="flex items-end justify-between gap-4">
                            <div>
                                <h2 className="text-2xl font-semibold tracking-tight md:text-3xl text-foreground">
                                    More in {bookData.category}
                                </h2>
                                <p className="mt-1.5 text-sm text-muted-foreground">
                                    You might also like these.
                                </p>
                            </div>
                            <Link
                                href="/#browse"
                                className="hidden text-sm font-medium text-primary hover:underline sm:inline"
                            >
                                View all
                            </Link>
                        </div>
                        <div className="mt-8">
                            <ul className="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
                                {related.map((item) => (
                                    <BookCard key={item.model.id} bookData={item} />
                                ))}
                            </ul>
                        </div>
                    </section>
                )}
            </div>
        </>
    );
}

Show.layout = (page: React.ReactNode) => <AppLayout>{page}</AppLayout>;

export default Show;
