import { useEffect } from "react";
import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import { Button } from "@/components/ui/button";
import type { Order, Book } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import { Tick02Icon, Download01Icon, Loading03Icon } from "@hugeicons/core-free-icons";

/* ─── Props ─── */

interface SuccessProps {
    order: Order;
    book: Book | null;
    isUnlocked: boolean;
    downloadUrl: string | null;
}

/* ─── Page ─── */

function Success({ order, book, isUnlocked, downloadUrl }: SuccessProps) {
    useEffect(() => {
        if (!isUnlocked) {
            const timer = setTimeout(() => {
                window.location.reload();
            }, 4000);
            return () => clearTimeout(timer);
        }
    }, [isUnlocked]);

    return (
        <>
            <Head title="Receipt - Purchase Complete" />

            <div className="relative min-h-[70vh] flex items-center justify-center py-12 px-4 md:px-6">
                {/* Subtle luxury ambient blur effect */}
                <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[550px] h-[550px] bg-emerald-500/[0.02] rounded-full blur-[120px] pointer-events-none" />

                {/* Completely borderless, wider elegant content layout */}
                <div className="relative w-full max-w-[540px] py-4">
                    
                    {/* Status Header */}
                    <div className="text-center mb-8">
                        {isUnlocked ? (
                            <>
                                <div className="inline-flex items-center justify-center w-16 h-16 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 rounded-full mb-6 animate-scale-up">
                                    <HugeiconsIcon icon={Tick02Icon} size={28} strokeWidth={2.5} />
                                </div>
                                <h1 className="text-3xl font-bold tracking-tight text-foreground font-sans">
                                    Purchase Successful
                                </h1>
                                <p className="text-sm text-muted-foreground mt-2.5 max-w-md mx-auto leading-relaxed">
                                    Your order has been verified and your digital copy is now ready in your permanent library.
                                </p>
                            </>
                        ) : (
                            <>
                                <div className="inline-flex items-center justify-center w-16 h-16 bg-primary/5 border border-primary/20 text-primary rounded-full mb-6">
                                    <HugeiconsIcon
                                        icon={Loading03Icon}
                                        size={28}
                                        strokeWidth={2}
                                        className="animate-spin text-current shrink-0"
                                    />
                                </div>
                                <h1 className="text-3xl font-bold tracking-tight text-foreground font-sans">
                                    Verifying Your Payment
                                </h1>
                                <p className="text-sm text-muted-foreground mt-2.5 max-w-md mx-auto leading-relaxed">
                                    We are securing your digital credentials. This page will refresh automatically.
                                </p>
                            </>
                        )}
                    </div>

                    {/* Luxurious Receipt Summary Block */}
                    <div className="space-y-4 mb-8 bg-white dark:bg-zinc-900 border border-border rounded-2xl p-4 md:p-8 text-sm shadow-xs">
                        <div className="flex items-center justify-between border-b border-border/60 pb-4 mb-2">
                            <span className="text-xs font-bold tracking-widest uppercase text-muted-foreground/80">
                                Receipt Summary
                            </span>
                            <span className="text-xs font-mono text-muted-foreground/60 select-none">
                                {new Date().toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })}
                            </span>
                        </div>

                        {/* Order ID */}
                        <div className="flex items-baseline justify-between gap-3">
                            <span className="text-xs text-muted-foreground shrink-0">Order Reference</span>
                            <div className="flex-1 border-b border-dotted border-border/80" />
                            <span className="font-mono text-foreground text-xs select-all shrink-0">
                                {order.id}
                            </span>
                        </div>

                        {/* Title */}
                        {book && (
                            <>
                                <div className="flex items-baseline justify-between gap-3">
                                    <span className="text-xs text-muted-foreground shrink-0">Publication</span>
                                    <div className="flex-1 border-b border-dotted border-border/80" />
                                    <span className="font-semibold text-foreground text-right truncate max-w-[220px]" title={book.title}>
                                        {book.title}
                                    </span>
                                </div>
                                <div className="flex items-baseline justify-between gap-3">
                                    <span className="text-xs text-muted-foreground shrink-0">Author</span>
                                    <div className="flex-1 border-b border-dotted border-border/80" />
                                    <span className="text-foreground text-right truncate max-w-[220px]">
                                        {book.author}
                                    </span>
                                </div>
                            </>
                        )}

                        {/* Price Paid */}
                        <div className="flex items-baseline justify-between gap-3 pt-1">
                            <span className="text-xs text-muted-foreground shrink-0">Amount Charged</span>
                            <div className="flex-1 border-b border-dotted border-border/80" />
                            <span className="font-bold text-foreground text-base shrink-0">
                                ${order.total.toFixed(2)}
                            </span>
                        </div>
                    </div>

                    {/* Highly Polished Shadcn Buttons & Actions */}
                    <div className="flex flex-col gap-3">
                        {isUnlocked && downloadUrl ? (
                            <Button 
                                variant="default" 
                                size="lg" 
                                className="w-full h-12 rounded-xl text-sm font-semibold tracking-wide cursor-pointer active:scale-[0.98] transition-all flex items-center justify-center gap-2" 
                                render={<Link href={`/account/orders/${order.id}`} />}
                            >
                                <HugeiconsIcon icon={Download01Icon} size={15} strokeWidth={2} className="mr-0.5" />
                                Go to Order & Download Ebook
                            </Button>
                        ) : (
                            <Button
                                onClick={() => window.location.reload()}
                                size="lg"
                                className="w-full h-12 rounded-xl text-sm font-semibold tracking-wide cursor-pointer active:scale-[0.98] transition-all flex items-center justify-center gap-2"
                                variant="default"
                            >
                                <HugeiconsIcon icon={Loading03Icon} size={15} className="animate-spin" />
                                Refresh Status
                            </Button>
                        )}

                        <Button 
                            variant="outline" 
                            size="lg" 
                            className="w-full h-12 rounded-xl text-sm font-semibold tracking-wide cursor-pointer active:scale-[0.98] transition-all" 
                            render={<Link href="/" />}
                        >
                            Return to Bookstore Home
                        </Button>
                    </div>
                </div>
            </div>
        </>
    );
}

Success.layout = (page: React.ReactNode) => <AppLayout>{page}</AppLayout>;

export default Success;
