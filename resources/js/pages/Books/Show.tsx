import { Head, Link, router } from "@inertiajs/react";
import AppLayout from "@/layouts/AppLayout";
import BookCard from "@/components/BookCard";
import BookCover from "@/components/BookCover";
import { Button } from "@/components/ui/button";
import { formatPrice } from "@/lib/utils";
import type { Book, BookData } from "@/types";

/* ─── Icons ─── */

const StarIcon = ({ filled }: { filled: boolean }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
         className={`h-4 w-4 ${filled ? "text-brand" : "text-border"}`}>
        <path fillRule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clipRule="evenodd" />
    </svg>
);

const DownloadIcon = ({ size = 16 }: { size?: number }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width={size} height={size} fill="none">
        <path d="M12 15L12 3M12 15L8 11M12 15L16 11" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
        <path d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const ShieldIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
        <path d="M12 22C12 22 20 18 20 12V5L12 2L4 5V12C4 18 12 22 12 22Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round"/>
        <path d="M9 12L11 14L15 10" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const HeartIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none">
        <path d="M19.4672 11.4968L12 18.7362L4.53277 11.4968C3.12591 10.1331 3.1259 7.92218 4.53277 6.55848C5.93963 5.19478 8.22415 5.19478 9.63102 6.55848L12 8.85413L14.369 6.55848C15.7758 5.19478 18.0604 5.19478 19.4672 6.55848C20.8741 7.92218 20.8741 10.1331 19.4672 11.4968Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round"/>
    </svg>
);

const ShareIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none">
        <circle cx="18" cy="5" r="3" stroke="currentColor" strokeWidth="2"/>
        <circle cx="6" cy="12" r="3" stroke="currentColor" strokeWidth="2"/>
        <circle cx="18" cy="19" r="3" stroke="currentColor" strokeWidth="2"/>
        <path d="M8.59 13.51L15.41 17.49M15.41 6.51L8.59 10.49" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

const ChevronRight = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" className="text-muted-foreground/60 shrink-0">
        <path d="M9 6L15 12L9 18" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
);

/* ─── Props ─── */

interface ShowProps {
    book: Book;
    bookData: BookData;
    related: BookData[];
}

/* ─── Page Component ─── */

function Show({ book, bookData, related }: ShowProps) {
    function handleBuy(e: React.FormEvent) {
        e.preventDefault();
        router.post(`/checkout/${book.id}`);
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
                    <ChevronRight />
                    <Link href="/#browse" className="hover:text-foreground transition-colors">
                        {bookData.category}
                    </Link>
                    <ChevronRight />
                    <span className="truncate text-foreground font-medium">{book.title}</span>
                </nav>

                {/* Two-Column Layout */}
                <div className="mt-8 grid gap-10 md:grid-cols-[340px_1fr] md:gap-16">
                    {/* Left: Book Cover */}
                    <div className="md:sticky md:top-28 md:self-start">
                        <div className="relative mx-auto aspect-[2/3] w-full max-w-[340px] overflow-hidden rounded-xl bg-muted shadow-md ring-1 ring-border">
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
                        <p className="text-xs tracking-wider text-brand font-semibold">{bookData.category}</p>
                        <h1 className="mt-2 text-3xl font-bold leading-[1.1] tracking-tight md:text-5xl text-foreground">
                            {book.title}
                        </h1>
                        <p className="mt-2 text-base text-muted-foreground">
                            by <span className="text-foreground font-medium">{book.author}</span>
                        </p>

                        {/* Rating */}
                        <div className="mt-4 flex items-center gap-2 text-sm text-muted-foreground">
                            <div className="flex items-center" aria-label={`Rated ${bookData.rating.toFixed(1)} out of 5`}>
                                {[0, 1, 2, 3, 4].map((i) => (
                                    <StarIcon key={i} filled={i < Math.round(bookData.rating)} />
                                ))}
                            </div>
                            <span className="font-medium text-foreground">{bookData.rating.toFixed(1)}</span>
                            <span>· {bookData.reviews.toLocaleString()} reviews</span>
                        </div>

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
                                    <span className="rounded-full bg-brand/10 px-2.5 py-0.5 text-xs font-semibold text-brand">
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
                                <Button variant="success" asChild>
                                    <a href={bookData.downloadUrl}>
                                        <DownloadIcon />
                                        Download Ebook
                                    </a>
                                </Button>
                            ) : (
                                <form onSubmit={handleBuy} className="inline">
                                    <Button type="submit">Buy now</Button>
                                </form>
                            )}

                            <Button variant="outline" size="icon" aria-label="Save to wishlist">
                                <HeartIcon />
                            </Button>
                            <Button variant="outline" size="icon" aria-label="Share">
                                <ShareIcon />
                            </Button>
                        </div>

                        {/* Digital Product Features */}
                        <div className="mt-8 grid gap-4 sm:grid-cols-2">
                            <div className="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                                <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                    <DownloadIcon size={20} />
                                </div>
                                <div>
                                    <p className="text-sm font-medium text-foreground">Instant download</p>
                                    <p className="text-xs text-muted-foreground">Access immediately after purchase</p>
                                </div>
                            </div>
                            <div className="flex items-center gap-3.5 rounded-xl border border-border bg-card p-4 transition-all duration-300 hover:shadow-xs">
                                <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                    <ShieldIcon />
                                </div>
                                <div>
                                    <p className="text-sm font-medium text-foreground">Lifetime access</p>
                                    <p className="text-xs text-muted-foreground">Yours forever, no expiration</p>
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
                                className="hidden text-sm font-medium text-brand hover:underline sm:inline"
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
