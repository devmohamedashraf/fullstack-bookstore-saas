import { useEffect } from "react";
import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/AppLayout";
import { Button } from "@/components/ui/button";
import type { Order, Book } from "@/types";

/* ─── Icons ─── */

const SuccessIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-7 h-7">
        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>
);

const SpinnerIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-7 h-7 animate-spin">
        <path strokeLinecap="round" strokeLinejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
    </svg>
);

const DownloadIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-4 h-4">
        <path strokeLinecap="round" strokeLinejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
    </svg>
);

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
                                <SuccessIcon />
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
                            <div className="w-16 h-16 bg-primary/5 border border-primary/20 rounded-full flex items-center justify-center mx-auto mb-6 text-foreground animate-pulse">
                                <SpinnerIcon />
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
                            <Button variant="success" className="w-full rounded-full" asChild>
                                <a href={downloadUrl}>
                                    <DownloadIcon />
                                    Download Secure Ebook (PDF/EPUB)
                                </a>
                            </Button>
                        ) : (
                            <Button
                                onClick={() => window.location.reload()}
                                className="w-full rounded-full"
                            >
                                Refresh Page
                            </Button>
                        )}

                        <Link
                            href="/"
                            className="text-sm font-semibold text-muted-foreground hover:text-brand transition-colors mt-4 block"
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
