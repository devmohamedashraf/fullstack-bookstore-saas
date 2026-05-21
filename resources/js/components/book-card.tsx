import { Link, router } from "@inertiajs/react";
import BookCover from "@/components/book-cover";
import { Button } from "@/components/ui/button";
import { formatPrice } from "@/lib/utils";
import type { BookData } from "@/types";

interface BookCardProps {
    bookData: BookData;
}

const DownloadIcon = () => (
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        width="12"
        height="12"
        fill="none"
    >
        <path
            d="M12 15L12 3M12 15L8 11M12 15L16 11"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
        />
        <path
            d="M3 16V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V16"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
        />
    </svg>
);

const HeartIcon = () => (
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        width="14"
        height="14"
        fill="none"
    >
        <path
            d="M19.4672 11.4968L12 18.7362L4.53277 11.4968C3.12591 10.1331 3.1259 7.92218 4.53277 6.55848C5.93963 5.19478 8.22415 5.19478 9.63102 6.55848L12 8.85413L14.369 6.55848C15.7758 5.19478 18.0604 5.19478 19.4672 6.55848C20.8741 7.92218 20.8741 10.1331 19.4672 11.4968Z"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinejoin="round"
        />
    </svg>
);

export default function BookCard({ bookData }: BookCardProps) {
    const { model: book, category, pastel, oldPrice, hasPurchased, downloadUrl } = bookData;

    function handleBuy(e: React.FormEvent) {
        e.preventDefault();
        router.post(`/checkout/${book.id}`);
    }

    return (
        <li className="group flex flex-col justify-between h-full">
            <Link
                href={`/books/${book.slug}`}
                className="block group/cover"
            >
                {/* Book Cover */}
                <div className="relative aspect-[2/3] overflow-hidden rounded-xl bg-muted ring-1 ring-border transition-all duration-300 group-hover:shadow-md group-hover:-translate-y-0.5">
                    <BookCover
                        book={book}
                        pastel={pastel}
                        showOwned={hasPurchased}
                        className="w-full h-full"
                    />

                    {/* Favorite heart button */}
                    <button
                        type="button"
                        aria-label={`Save ${book.title}`}
                        onClick={(e) => e.preventDefault()}
                        className="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background/90 text-foreground/70 opacity-0 backdrop-blur-sm transition-opacity hover:text-primary group-hover:opacity-100 shadow-xs cursor-pointer border border-border"
                    >
                        <HeartIcon />
                    </button>
                </div>

                {/* Card text details */}
                <div className="mt-3">
                    <p className="text-[10px] font-semibold text-muted-foreground tracking-wide">
                        {category}
                    </p>
                    <h3
                        className="mt-0.5 truncate text-sm font-medium text-foreground group-hover/cover:text-primary transition-colors"
                        title={book.title}
                    >
                        {book.title}
                    </h3>
                    <p className="truncate text-xs text-muted-foreground">
                        by {book.author}
                    </p>
                </div>
            </Link>

            {/* Price & Action */}
            <div className="mt-3 pt-3 border-t border-border/40 flex items-center justify-between gap-2">
                <div className="flex flex-col">
                    <span className="text-sm font-semibold text-foreground">
                        ${formatPrice(book.price_minor_units)}
                    </span>
                    {oldPrice && (
                        <span className="text-[10px] text-muted-foreground line-through">
                            ${formatPrice(oldPrice)}
                        </span>
                    )}
                </div>

                <div>
                    {hasPurchased ? (
                        <Button
                            variant="success"
                            size="sm"
                            render={<a href={downloadUrl} />}
                        >
                            <DownloadIcon />
                            Get
                        </Button>
                    ) : (
                        <form onSubmit={handleBuy}>
                            <Button type="submit" size="sm" variant="secondary">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    width="12"
                                    height="12"
                                    fill="none"
                                    className="shrink-0"
                                >
                                    <path
                                        d="M2 3H4.5L6.5 14H19L21 6H6"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <circle cx="9" cy="19" r="1.5" fill="currentColor"/>
                                    <circle cx="16.5" cy="19" r="1.5" fill="currentColor"/>
                                </svg>
                                Buy
                            </Button>
                        </form>
                    )}
                </div>
            </div>
        </li>
    );
}
