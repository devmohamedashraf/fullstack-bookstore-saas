import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { cn } from "@/lib/utils";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    UserIcon as HugeUserIcon,
    ShoppingBag01Icon,
    ArrowLeft01Icon,
    Download01Icon,
    InformationCircleIcon,
    Book02Icon
} from "@hugeicons/core-free-icons";
import type { SharedProps, Order } from "@/types";
import { usePage } from "@inertiajs/react";
import { Button } from "@/components/ui/button";
import { Alert, AlertTitle, AlertDescription } from "@/components/ui/alert";

interface OrderDetailProps {
    order: Order;
    downloadUrls: Record<string, string>;
}

function crc32(str: string): number {
    let makeTable = () => {
        let c;
        let table = [];
        for (let n = 0; n < 256; n++) {
            c = n;
            for (let k = 0; k < 8; k++) {
                c = ((c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1));
            }
            table[n] = c;
        }
        return table;
    };
    
    let table = makeTable();
    let crc = 0 ^ (-1);
    for (let i = 0; i < str.length; i++) {
        crc = (crc >>> 8) ^ table[(crc ^ str.charCodeAt(i)) & 0xFF];
    }
    return (crc ^ (-1)) >>> 0;
}

interface PastelTheme {
    bg: string;
    text: string;
    badge: string;
    icon: string;
}

const PASTELS: PastelTheme[] = [
    { bg: "bg-[#faf6f0]", text: "text-[#8b3a2b]", badge: "bg-[#8b3a2b]/10 text-[#8b3a2b]", icon: "text-[#8b3a2b]" },
    { bg: "bg-[#f4ebe8]", text: "text-[#4a3b32]", badge: "bg-[#4a3b32]/10 text-[#4a3b32]", icon: "text-[#4a3b32]" },
    { bg: "bg-[#eef3f0]", text: "text-[#2e4a3e]", badge: "bg-[#2e4a3e]/10 text-[#2e4a3e]", icon: "text-[#2e4a3e]" },
    { bg: "bg-[#f0f4f8]", text: "text-[#2b4c7e]", badge: "bg-[#2b4c7e]/10 text-[#2b4c7e]", icon: "text-[#2b4c7e]" },
    { bg: "bg-[#f9f3eb]", text: "text-[#6e4b1f]", badge: "bg-[#6e4b1f]/10 text-[#6e4b1f]", icon: "text-[#6e4b1f]" },
];

function getPastelTheme(id: string | number): PastelTheme {
    const crcVal = crc32(String(id));
    return PASTELS[crcVal % PASTELS.length];
}

function formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
}

function statusColor(status: string): string {
    switch (status) {
        case "completed":
            return "bg-emerald-500/10 text-emerald-700 border-emerald-500/20";
        case "pending":
            return "bg-amber-500/10 text-amber-700 border-amber-500/20";
        case "failed":
            return "bg-red-500/10 text-red-700 border-red-500/20";
        default:
            return "bg-muted text-muted-foreground border-border/50";
    }
}

export default function OrderDetail({ order, downloadUrls }: OrderDetailProps) {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

    const isCompleted = order.status === "completed";

    return (
        <AppLayout>
            <Head title={`Order #${order.id.slice(0, 8)} — Account`} />

            <div className="max-w-6xl mx-auto">
                {/* Page header */}
                <div className="mb-8">
                    <h1 className="text-2xl font-bold text-foreground tracking-tight">Account</h1>
                    <p className="text-sm text-muted-foreground mt-1">
                        Manage your profile and view your orders.
                    </p>
                </div>

                <div className="flex flex-col md:flex-row gap-8">
                    {/* Sidebar Navigation */}
                    <nav className="md:w-56 shrink-0">
                        {user && (
                            <div className="flex items-center gap-3 mb-6">
                                <Avatar className="size-10">
                                    <AvatarFallback className="bg-primary/10 text-primary text-sm font-bold">
                                        {user.initials}
                                    </AvatarFallback>
                                </Avatar>
                                <div className="min-w-0">
                                    <p className="text-sm font-semibold text-foreground truncate">{user.name}</p>
                                    <p className="text-xs text-muted-foreground truncate">{user.email}</p>
                                </div>
                            </div>
                        )}
                        <div className="space-y-1">
                            <Link
                                href="/account"
                                className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 transition-colors"
                            >
                                <HugeiconsIcon icon={HugeUserIcon} size={14} strokeWidth={1.5} />
                                Profile
                            </Link>
                            <Link
                                href="/account/orders"
                                className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium bg-muted text-foreground"
                            >
                                <HugeiconsIcon icon={ShoppingBag01Icon} size={14} strokeWidth={1.5} />
                                Orders
                            </Link>
                        </div>
                    </nav>

                    {/* Main Content */}
                    <div className="flex-1 min-w-0">
                        <div className="flex flex-col gap-6">
                            {/* Breadcrumbs & Navigation */}
                            <div className="flex items-center justify-between">
                                <Link
                                    href="/account/orders"
                                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground hover:text-primary transition-colors py-1"
                                >
                                    <HugeiconsIcon icon={ArrowLeft01Icon} size={14} strokeWidth={2} />
                                    Back to Order History
                                </Link>
                            </div>

                            {/* Section Header */}
                            <div className="pb-6 border-b border-border/10">
                                <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
                                    <div>
                                        <span className="text-[10px] font-bold uppercase tracking-widest text-primary">Receipt</span>
                                        <h2 className="text-3xl font-extrabold text-foreground tracking-tight mt-1">
                                            Order Details
                                        </h2>
                                        <p className="text-xs text-muted-foreground mt-1 font-mono">
                                            ID: #{order.id.slice(0, 8)}
                                        </p>
                                    </div>
                                    
                                    <div className="flex items-center gap-3">
                                        <span className={cn(
                                            "inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full border capitalize",
                                            statusColor(order.status)
                                        )}>
                                            {order.status}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {/* Flat Typographic Metadata Row */}
                            <div className="grid grid-cols-2 sm:grid-cols-4 gap-6 py-6 border-b border-border/10 text-sm">
                                <div>
                                    <span className="block text-[10px] text-muted-foreground/60 uppercase tracking-widest font-semibold">Date Placed</span>
                                    <span className="font-semibold text-foreground mt-1 block">{formatDate(order.created_at ?? "")}</span>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-muted-foreground/60 uppercase tracking-widest font-semibold">Total Amount</span>
                                    <span className="font-bold text-foreground mt-1 block text-lg tabular-nums">
                                        ${(order.total).toFixed(2)}
                                    </span>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-muted-foreground/60 uppercase tracking-widest font-semibold">Method</span>
                                    <span className="font-semibold text-foreground mt-1 block">Stripe Checkout</span>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-muted-foreground/60 uppercase tracking-widest font-semibold">Items Count</span>
                                    <span className="font-semibold text-foreground mt-1 block">{order.items.length} {order.items.length === 1 ? 'Book' : 'Books'}</span>
                                </div>
                            </div>

                            {!isCompleted && (
                                <Alert variant="default" className="border-amber-500/30 bg-amber-500/5">
                                    <AlertTitle className="text-amber-800 text-xs font-semibold">Payment Required</AlertTitle>
                                    <AlertDescription className="text-amber-700/80 text-xs">
                                        Your order is still pending. PDF downloads will be available once your payment is confirmed.
                                    </AlertDescription>
                                </Alert>
                            )}

                            {/* Book Items List */}
                            <div className="mt-8">
                                <h3 className="text-xs font-bold uppercase tracking-widest text-muted-foreground mb-4">
                                    Purchased Items
                                </h3>

                                <div className="divide-y divide-border/10">
                                    {order.items.map((item) => {
                                        const pastel = getPastelTheme(item.book.id);
                                        const downloadUrl = downloadUrls[item.book.id];

                                        return (
                                            <div
                                                key={item.id}
                                                className="py-4 first:pt-2 last:pb-2 flex items-center justify-between gap-4"
                                            >
                                                {/* Left details */}
                                                <div className="flex items-center gap-4 min-w-0">
                                                    {/* Flat minimal book cover thumb */}
                                                    <div className="w-14 aspect-[2/3] shrink-0 rounded border border-border/20 overflow-hidden bg-muted">
                                                        {item.book.cover_image_url ? (
                                                            <img
                                                                src={item.book.cover_image_url}
                                                                alt={`Cover of ${item.book.title}`}
                                                                className="w-full h-full object-cover"
                                                            />
                                                        ) : (
                                                            <div className={cn("w-full h-full flex items-center justify-center", pastel.bg)}>
                                                                <span className={pastel.text}>
                                                                    <HugeiconsIcon icon={Book02Icon} size={16} strokeWidth={2} />
                                                                </span>
                                                            </div>
                                                        )}
                                                    </div>
                                                    
                                                    <div className="min-w-0">
                                                        <h4 className="text-sm font-semibold text-foreground truncate">
                                                            <Link href={`/books/${item.book.slug}`} className="hover:underline">
                                                                {item.book.title}
                                                            </Link>
                                                        </h4>
                                                        <p className="text-xs text-muted-foreground mt-0.5">
                                                            by {item.book.author}
                                                        </p>
                                                    </div>
                                                </div>

                                                {/* Right Actions & Price */}
                                                <div className="flex items-center gap-6 shrink-0">
                                                    <span className="text-sm font-semibold text-foreground tabular-nums">
                                                        ${(item.price_at_purchase).toFixed(2)}
                                                    </span>

                                                    {isCompleted && downloadUrl ? (
                                                        <Button
                                                            variant="default"
                                                            render={<a href={downloadUrl} download />}
                                                            size="sm"
                                                            className="cursor-pointer"
                                                        >
                                                            <HugeiconsIcon icon={Download01Icon} size={14} />
                                                            Download PDF
                                                        </Button>
                                                    ) : (
                                                        <span className="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-medium text-muted-foreground bg-muted rounded border border-border/20 cursor-not-allowed" title="Download only available for paid completed orders.">
                                                            <HugeiconsIcon icon={InformationCircleIcon} size={12} />
                                                            Unavailable
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
