import { useMemo, useState } from "react";
import { Head, Link, router } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import BookCover from "@/components/book-cover";
import { Button } from "@/components/ui/button";
import { Separator } from "@/components/ui/separator";
import { formatPrice, cn } from "@/lib/utils";
import type { CartItemData, PastelTheme } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    ShoppingBasket01Icon,
    ArrowRight01Icon,
    LockIcon,
    AlertCircleIcon,
    CheckListIcon,
    BookOpenIcon,
    Delete02Icon,
    Cancel01Icon,
    Loading03Icon,
} from "@hugeicons/core-free-icons";

/* ─── Props ─── */

interface CartProps {
    cartItems: CartItemData[];
    purchasedBookIds: string[];
}

/* ─── Helpers ─── */

const defaultPastel: PastelTheme = {
    bg: "bg-[#f4ebe8]",
    text: "text-[#4a3b32]",
    badge: "bg-[#4a3b32]/10 text-[#4a3b32]",
    icon: "text-[#4a3b32]",
};

/* ─── Page Component ─── */

function Cart({ cartItems, purchasedBookIds }: CartProps) {
    const [isRemovingId, setIsRemovingId] = useState<string | null>(null);
    const [isClearingAll, setIsClearingAll] = useState(false);
    const [isCheckingOut, setIsCheckingOut] = useState(false);

    const ownedItems = useMemo(
        () => cartItems.filter((ci) => purchasedBookIds.includes(ci.book.id)),
        [cartItems, purchasedBookIds]
    );

    const checkoutItems = useMemo(
        () => cartItems.filter((ci) => !purchasedBookIds.includes(ci.book.id)),
        [cartItems, purchasedBookIds]
    );

    const subtotal = useMemo(
        () => checkoutItems.reduce((sum, ci) => sum + ci.book.price_minor_units, 0),
        [checkoutItems]
    );

    function handleRemove(bookId: string) {
        setIsRemovingId(bookId);
        router.delete(`/cart/${bookId}`, { 
            preserveScroll: true,
            onFinish: () => setIsRemovingId(null),
        });
    }

    function handleClearAll() {
        setIsClearingAll(true);
        router.delete("/cart", { 
            preserveScroll: true,
            onFinish: () => setIsClearingAll(false),
        });
    }

    function handleCheckout() {
        setIsCheckingOut(true);
        router.post("/cart/checkout", {}, {
            onFinish: () => setIsCheckingOut(false),
        });
    }

    /* ─── Empty State ─── */
    if (cartItems.length === 0) {
        return (
            <>
                <Head title="Cart — Paperback" />

                <div className="flex flex-col items-center justify-center text-center py-32 max-w-md mx-auto select-none">
                    <div className="relative mb-10">
                        <div className="absolute inset-0 rounded-full bg-primary/5 blur-2xl scale-150" />
                        <div className="relative flex h-20 w-20 items-center justify-center rounded-full bg-primary/8 text-primary/60">
                            <HugeiconsIcon icon={ShoppingBasket01Icon} size={36} strokeWidth={1.2} />
                        </div>
                    </div>
                    <h2 className="text-2xl font-semibold tracking-tight text-foreground font-sans">
                        Nothing here yet
                    </h2>
                    <p className="mt-3 text-sm leading-relaxed text-muted-foreground max-w-xs">
                        Your cart is empty. Browse our collection and add some books to get started.
                    </p>
                    <Button
                        variant="default"
                        render={<Link href="/" />}
                        className="mt-8 rounded-full font-medium px-8 h-11 gap-2 cursor-pointer"
                    >
                        Browse catalog
                        <HugeiconsIcon icon={ArrowRight01Icon} size={15} strokeWidth={2.2} />
                    </Button>
                </div>
            </>
        );
    }

    /* ─── Cart with Items ─── */
    return (
        <>
            <Head title="Cart — Paperback" />

            <div className="mx-auto max-w-6xl">
                {/* 1. Header Section */}
                <section className="pt-8 pb-6">
                    <div className="flex items-end justify-between gap-6">
                        <div>
                            <h1 className="text-3xl font-semibold leading-tight tracking-tight text-foreground font-sans">
                                Your Cart
                            </h1>
                            <p className="mt-1.5 text-sm text-muted-foreground">
                                {cartItems.length} {cartItems.length === 1 ? "item" : "items"}
                            </p>
                        </div>
                        <Button
                            variant="destructive"
                            size="sm"
                            disabled={isClearingAll}
                            onClick={handleClearAll}
                            className="h-8 rounded-full bg-destructive/5"
                        >
                            {isClearingAll ? (
                                <HugeiconsIcon
                                    icon={Loading03Icon}
                                    size={14}
                                    strokeWidth={2}
                                    className="animate-spin text-current shrink-0"
                                />
                            ) : (
                                <>
                                    <HugeiconsIcon icon={Delete02Icon} size={13} strokeWidth={1.5} />
                                    Clear all
                                </>
                            )}
                        </Button>
                    </div>
                </section>

                {/* Owned Warning */}
                {ownedItems.length > 0 && (
                    <div className="rounded-2xl border border-amber-500/15 bg-amber-500/5 p-4 flex gap-3 text-amber-800 dark:text-amber-300 text-xs leading-relaxed max-w-4xl mb-8">
                        <HugeiconsIcon
                            icon={AlertCircleIcon}
                            size={16}
                            className="shrink-0 mt-0.5 text-amber-500"
                            strokeWidth={2}
                        />
                        <div>
                            <span className="font-semibold block mb-0.5">Guidebooks already in your library</span>
                            <span>
                                You already own{" "}
                                <span className="font-semibold underline decoration-amber-500/30">
                                    {ownedItems.map((ci) => ci.book.title).join(", ")}
                                </span>
                                . To avoid duplicate charges, {ownedItems.length === 1 ? "this book" : "these books"} will be skipped during checkout.
                            </span>
                        </div>
                    </div>
                )}

                {/* Grid Layout: Items + Summary */}
                <div className="grid gap-12 lg:grid-cols-[1fr_360px] items-start">
                    
                    {/* Left Column: Cart Items */}
                    <div className="space-y-6">
                        {cartItems.map((ci, idx) => {
                            const isOwned = purchasedBookIds.includes(ci.book.id);
                            const pastel = ci.book.pastel || defaultPastel;

                            return (
                                <div key={ci.id}>
                                    <div
                                        className={cn(
                                            "flex gap-6 py-6 transition-opacity duration-200",
                                            isOwned && "opacity-60"
                                        )}
                                    >
                                        {/* Book Cover Container */}
                                        <Link
                                            href={`/books/${ci.book.slug}`}
                                            className="relative shrink-0 w-24 md:w-28 aspect-[2/3] overflow-hidden rounded-lg bg-muted shadow-xs ring-1 ring-border/50 transition-all duration-300 hover:scale-[1.02] active:scale-98"
                                        >
                                            <BookCover
                                                book={ci.book}
                                                pastel={pastel}
                                                size="sm"
                                                className="w-full h-full"
                                            />
                                        </Link>

                                        {/* Item Details */}
                                        <div className="flex-1 min-w-0 flex flex-col py-1">
                                            <div className="flex items-start justify-between gap-4">
                                                <div>
                                                    <span className="text-xs font-medium text-muted-foreground select-none mb-1.5 block">
                                                        {ci.book.category || "Guidebook"}
                                                    </span>
                                                    <h3 className="text-base md:text-lg font-semibold text-foreground leading-snug line-clamp-2 hover:text-primary transition-colors">
                                                        <Link href={`/books/${ci.book.slug}`}>
                                                            {ci.book.title}
                                                        </Link>
                                                    </h3>
                                                    <p className="text-sm text-muted-foreground mt-1">
                                                        by <span className="font-medium text-foreground/80">{ci.book.author}</span>
                                                    </p>
                                                </div>
                                                <span className="text-base md:text-lg font-semibold text-foreground tabular-nums shrink-0 select-none">
                                                    ${formatPrice(ci.book.price_minor_units)}
                                                </span>
                                            </div>

                                            {/* Subtitle / format info */}
                                            <div className="mt-auto flex items-center justify-between pt-4">
                                                <div className="flex items-center gap-2 text-xs text-muted-foreground select-none">
                                                    <span className="flex items-center gap-1.5">
                                                        <HugeiconsIcon icon={BookOpenIcon} size={14} className="text-muted-foreground/70" />
                                                        PDF & EPUB Included
                                                    </span>
                                                    {isOwned && (
                                                        <>
                                                            <span className="h-1 w-1 rounded-full bg-border mx-1" />
                                                            <span className="text-amber-600 dark:text-amber-400 font-medium">Already owned</span>
                                                        </>
                                                    )}
                                                </div>
                                                
                                                <button
                                                    type="button"
                                                    disabled={isRemovingId === ci.book.id}
                                                    onClick={() => handleRemove(ci.book.id)}
                                                    className="text-sm text-muted-foreground hover:text-destructive transition-colors cursor-pointer select-none font-medium flex items-center gap-1.5 disabled:opacity-50"
                                                >
                                                    {isRemovingId === ci.book.id ? (
                                                        <HugeiconsIcon
                                                            icon={Loading03Icon}
                                                            size={14}
                                                            strokeWidth={2}
                                                            className="animate-spin text-destructive shrink-0"
                                                        />
                                                    ) : (
                                                        <>
                                                            <HugeiconsIcon icon={Delete02Icon} size={14} />
                                                            Remove
                                                        </>
                                                    )}
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {idx < cartItems.length - 1 && (
                                        <Separator className="bg-border/30" />
                                    )}
                                </div>
                            );
                        })}
                    </div>

                    {/* Right Column: Sidebar Order Summary */}
                    <aside className="lg:sticky lg:top-28 space-y-3">
                        <h2 className="text-sm font-semibold text-foreground px-1">
                            Order summary
                        </h2>
                        <div className="rounded-xl bg-card p-4 ring-1 ring-border shadow-xs space-y-5">
                            <dl className="space-y-3 text-sm">
                                <div className="flex justify-between text-muted-foreground">
                                    <dt>
                                        Subtotal ({checkoutItems.length}{" "}
                                        {checkoutItems.length === 1 ? "item" : "items"})
                                    </dt>
                                    <dd className="font-medium text-foreground tabular-nums">
                                        ${formatPrice(subtotal)}
                                    </dd>
                                </div>
                                <div className="flex justify-between text-muted-foreground">
                                    <dt>Delivery</dt>
                                    <dd className="font-medium text-emerald-600 dark:text-emerald-400 select-none">
                                        Free
                                    </dd>
                                </div>
                            </dl>

                            <Separator className="bg-border/40" />

                            <div className="flex justify-between items-baseline">
                                <dt className="text-base font-semibold text-foreground">Total</dt>
                                <dd className="text-xl font-bold tracking-tight text-foreground tabular-nums">
                                    ${formatPrice(subtotal)}
                                </dd>
                            </div>

                            {/* Warning if all items in cart are owned */}
                            {checkoutItems.length === 0 && (
                                <div className="rounded-lg border border-destructive/15 bg-destructive/5 p-3 flex gap-2.5 text-destructive text-xs leading-relaxed">
                                    <HugeiconsIcon
                                        icon={AlertCircleIcon}
                                        size={15}
                                        className="shrink-0 mt-0.5 text-destructive"
                                        strokeWidth={2.5}
                                    />
                                    <span>
                                        All the guidebooks in your cart are already in your library. Please remove duplicates or add new titles to proceed.
                                    </span>
                                </div>
                            )}

                            {/* Checkout Button */}
                            <Button
                                onClick={handleCheckout}
                                disabled={checkoutItems.length === 0 || isCheckingOut}
                                className="w-full rounded-full font-medium h-11 text-sm gap-2"
                                size="default"
                            >
                                {isCheckingOut ? (
                                    <>
                                        <HugeiconsIcon
                                            icon={Loading03Icon}
                                            size={16}
                                            strokeWidth={2}
                                            className="animate-spin text-current shrink-0"
                                        />
                                        <span>Redirecting to Stripe...</span>
                                    </>
                                ) : (
                                    <>
                                        <span>Proceed to checkout</span>
                                        <HugeiconsIcon icon={ArrowRight01Icon} size={14} strokeWidth={2.2} />
                                    </>
                                )}
                            </Button>

                            {/* Benefits checklist */}
                            <div className="space-y-2.5 text-xs text-muted-foreground/75 select-none">
                                <div className="flex gap-2.5 items-center leading-normal">
                                    <HugeiconsIcon icon={CheckListIcon} size={13} className="text-primary/60 shrink-0" strokeWidth={2.5} />
                                    <span>Lifetime access & free updates forever</span>
                                </div>
                                <div className="flex gap-2.5 items-center leading-normal">
                                    <HugeiconsIcon icon={BookOpenIcon} size={13} className="text-primary/60 shrink-0" strokeWidth={2.5} />
                                    <span>DRM-free digital downloads</span>
                                </div>
                                <div className="flex gap-2.5 items-center leading-normal">
                                    <HugeiconsIcon icon={LockIcon} size={13} className="text-primary/60 shrink-0" strokeWidth={2.5} />
                                    <span>Secure checkout processed by Stripe</span>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </>
    );
}

Cart.layout = (page: React.ReactNode) => {
    return <AppLayout>{page}</AppLayout>;
};

export default Cart;
