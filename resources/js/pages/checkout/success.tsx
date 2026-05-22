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
            <Head title="Purchase Complete - Paperback" />

            <div className="max-w-2xl mx-auto py-12 md:py-16">
                <div className="bg-card border border-border rounded-2xl p-8 md:p-12 text-center shadow-xs">

                    {isUnlocked ? (
                        <>
                            <div className="w-16 h-16 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-600">
                                <HugeiconsIcon icon={Tick02Icon} size={28} strokeWidth={2.5} />
                            </div>
                            <h1 className="font-serif text-3xl text-foreground tracking-tight mb-3">
                                Thank You for Your Purchase!
                            </h1>
                            <p className="text-muted-foreground max-w-md mx-auto mb-8 text-sm leading-relaxed">
                                Your payment was captured successfully and your digital ebook entitlement has been unlocked.
                            </p>
                        </>
                    ) : (
                        <>
                            <div className="w-16 h-16 bg-primary/5 border border-primary/20 rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                                <HugeiconsIcon
                                    icon={Loading03Icon}
                                    size={28}
                                    strokeWidth={2}
                                    className="animate-spin text-current shrink-0"
                                />
                            </div>
                            <h1 className="font-serif text-3xl text-foreground tracking-tight mb-3">
                                Securing Your Order...
                            </h1>
                            <p className="text-muted-foreground max-w-md mx-auto mb-8 text-sm leading-relaxed">
                                We are securing your digital copy. This page will refresh automatically once your purchase is verified.
                            </p>
                        </>
                    )}

                    {/* Order details */}
                    <div className="border border-border bg-background/50 rounded-xl p-6 text-left mb-8 flex flex-col gap-3">
                        <h3 className="text-[10px] font-bold tracking-widest text-muted-foreground border-b border-border pb-2 mb-1">
                            Receipt Summary
                        </h3>
                        <div className="flex justify-between text-sm">
                            <span className="text-muted-foreground">Order ID:</span>
                            <span className="font-mono text-foreground text-xs select-all">{order.id}</span>
                        </div>
                        {book && (
                            <>
                                <div className="flex justify-between text-sm">
                                    <span className="text-muted-foreground">Item:</span>
                                    <span className="font-semibold text-foreground">{book.title}</span>
                                </div>
                                <div className="flex justify-between text-sm">
                                    <span className="text-muted-foreground">Author:</span>
                                    <span className="font-semibold text-foreground">{book.author}</span>
                                </div>
                            </>
                        )}
                        <div className="flex justify-between text-sm">
                            <span className="text-muted-foreground">Total Paid:</span>
                            <span className="font-bold text-foreground">
                                ${(order.amount_minor_units / 100).toFixed(2)}
                            </span>
                        </div>
                        <div className="flex justify-between text-sm items-center mt-1 border-t border-border/60 pt-3">
                            <span className="text-muted-foreground">Status:</span>
                            {isUnlocked || order.status === "completed" ? (
                                <span className="px-2.5 py-0.5 rounded-full text-[9px] font-semibold tracking-widest bg-emerald-500/10 text-emerald-700 border border-emerald-500/20">
                                    Completed
                                </span>
                            ) : (
                                <span className="px-2.5 py-0.5 rounded-full text-[9px] font-semibold tracking-widest bg-muted text-muted-foreground border border-border">
                                    Pending
                                </span>
                            )}
                        </div>
                    </div>

                    {/* Actions */}
                    <div className="flex flex-col gap-3">
                        {isUnlocked && downloadUrl ? (
                            <Button variant="default" className="w-full rounded-full bg-emerald-600 hover:bg-emerald-700 text-white border-0" render={<a href={downloadUrl} />}>
                                <HugeiconsIcon icon={Download01Icon} size={16} strokeWidth={1.5} className="mr-2" />
                                Download Secure Ebook (PDF/EPUB)
                            </Button>
                        ) : (
                            <Button
                                onClick={() => window.location.reload()}
                                className="w-full rounded-full"
                                variant="secondary"
                            >
                                Refresh Page
                            </Button>
                        )}

                        <Link
                            href="/"
                            className="text-sm font-semibold text-muted-foreground hover:text-primary transition-colors mt-4 block"
                        >
                            Return to Bookstore Home
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}

Success.layout = (page: React.ReactNode) => <AppLayout>{page}</AppLayout>;

export default Success;
