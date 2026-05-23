import { useState } from "react";
import { Link, router } from "@inertiajs/react";
import BookCover from "@/components/book-cover";
import { Button } from "@/components/ui/button";
import { formatPrice, cn } from "@/lib/utils";
import type { BookData } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    Download01Icon,
    FavouriteIcon,
    Loading03Icon,
    ShoppingBasket01Icon,
    ShoppingBasketDone01Icon,
} from "@hugeicons/core-free-icons";

interface BookCardProps {
    bookData: BookData;
}

export default function BookCard({ bookData }: BookCardProps) {
    const { model: book, category, pastel, oldPrice, hasPurchased, downloadUrl, isFavorite, isInCart } = bookData;

    const [isAddingToCart, setIsAddingToCart] = useState(false);
    const [isTogglingFavorite, setIsTogglingFavorite] = useState(false);

    function handleAddToCart(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        setIsAddingToCart(true);
        router.post(`/cart/${book.id}`, {}, {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => setIsAddingToCart(false),
        });
    }

    function handleToggleFavorite(e: React.MouseEvent) {
        e.preventDefault();
        e.stopPropagation();
        setIsTogglingFavorite(true);
        router.post(`/favorites/${book.id}/toggle`, {}, {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => setIsTogglingFavorite(false),
        });
    }

    return (
        <li className="group flex flex-col justify-between h-full">
            <Link
                href={`/books/${book.slug}`}
                className="block group/cover"
            >
                {/* Book Cover */}
                <div className="relative aspect-[2/3] overflow-hidden rounded-md bg-muted ring-1 ring-border transition-all duration-300 group-hover:shadow-xs group-hover:-translate-y-0.5">
                    <BookCover
                        book={book}
                        pastel={pastel}
                        showOwned={hasPurchased}
                        className="w-full h-full"
                    />

                    {/* Favorite heart button */}
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        aria-label={isFavorite ? `Remove ${book.title} from favorites` : `Save ${book.title} to favorites`}
                        onClick={handleToggleFavorite}
                        disabled={isTogglingFavorite}
                        className={cn(
                            "absolute right-2 top-2 rounded-full border-0 ring-1 ring-border/50 shadow-xs  cursor-pointer disabled:opacity-100",
                            isFavorite
                                ? "opacity-100 text-rose-500 "
                                : "text-foreground/70 hover:text-rose-500 opacity-0 group-hover:opacity-100"
                        )}
                    >
                        {isTogglingFavorite ? (
                            <HugeiconsIcon
                                icon={Loading03Icon}
                                size={14}
                                strokeWidth={2}
                                className="animate-spin text-rose-500"
                            />
                        ) : (
                            <HugeiconsIcon
                                icon={FavouriteIcon}
                                size={14}
                                strokeWidth={2}
                                className={cn("transition-colors", isFavorite ? "text-rose-500 [&_path]:fill-rose-500" : "")}
                            />
                        )}
                    </Button>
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
                        ${formatPrice(book.price)}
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
                            variant="outline"
                            size="sm"
                            disabled
                            className="cursor-default"
                        >
                            <HugeiconsIcon icon={Download01Icon} size={12} strokeWidth={2} />
                            Owned
                        </Button>
                    ) : isInCart ? (
                        <Button
                            variant="outline"
                            size="sm"
                            render={<Link href="/cart" />}
                            className="gap-1.5 transition-all duration-200"
                        >
                            <HugeiconsIcon icon={ShoppingBasketDone01Icon} size={12} strokeWidth={2} className="shrink-0 text-primary" />
                            In Cart
                        </Button>
                    ) : (
                        <form onSubmit={handleAddToCart}>
                            <Button type="submit" size="sm" variant="secondary" disabled={isAddingToCart}>
                                {isAddingToCart ? (
                                    <>
                                        <HugeiconsIcon
                                            icon={Loading03Icon}
                                            size={12}
                                            strokeWidth={2}
                                            className="animate-spin text-current shrink-0"
                                        />
                                        Adding
                                    </>
                                ) : (
                                    <>
                                        <HugeiconsIcon icon={ShoppingBasket01Icon} size={12} strokeWidth={2} className="shrink-0" />
                                        Add
                                    </>
                                )}
                            </Button>
                        </form>
                    )}
                </div>
            </div>
        </li>
    );
}
