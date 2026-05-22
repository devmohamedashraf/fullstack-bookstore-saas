import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { cn } from "@/lib/utils";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    UserIcon as HugeUserIcon,
    ShoppingBag01Icon,
    Book02Icon
} from "@hugeicons/core-free-icons";
import type { SharedProps, User, Order } from "@/types";
import { usePage } from "@inertiajs/react";

interface OrdersProps {
    orders: Order[];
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
        month: "short",
        day: "numeric",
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

export default function Orders({ orders }: OrdersProps) {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

    return (
        <AppLayout>
            <Head title="Account — Orders" />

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
                        <div className="flex flex-col gap-8">
                            {/* Section Header */}
                            <div className="border-b border-border/40 pb-5 flex items-center justify-between">
                                <div>
                                    <h2 className="text-xl font-semibold text-foreground tracking-tight">Order History</h2>
                                    <p className="text-xs text-muted-foreground mt-1">
                                        View and manage your purchased developer guidebooks.
                                    </p>
                                </div>
                                <span className="text-xs font-semibold text-muted-foreground/80 bg-muted/40 px-2.5 py-1 rounded-full tabular-nums border border-border/20">
                                    {orders.length} {orders.length === 1 ? 'order' : 'orders'}
                                </span>
                            </div>

                            {orders.length === 0 ? (
                                <div className="flex flex-col items-center justify-center py-16 text-center border border-dashed border-border/40 rounded-xl bg-card/20 backdrop-blur-xs">
                                    <HugeiconsIcon icon={ShoppingBag01Icon} size={28} className="text-muted-foreground" strokeWidth={1.5} />
                                    <p className="text-sm font-semibold text-foreground mt-4">
                                        No orders yet
                                    </p>
                                    <p className="text-xs text-muted-foreground mt-1 max-w-xs leading-relaxed">
                                        Browse our catalog of handpicked manuals and purchase your first guidebook.
                                    </p>
                                    <Link
                                        href="/"
                                        className="inline-flex items-center mt-5 px-4 py-2 text-xs font-semibold rounded-lg bg-secondary text-secondary-foreground hover:bg-secondary/90 transition-all shadow-xs"
                                    >
                                        Browse Catalog
                                    </Link>
                                </div>
                            ) : (
                                <div className="space-y-10">
                                    {orders.map((order) => (
                                        <div key={order.id} className="py-6 border-b border-border/30 last:border-b-0 space-y-4">
                                            {/* Order Header: Clean columns, clear typographic hierarchy */}
                                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                                <div>
                                                    <div className="flex items-center gap-3">
                                                        <Link
                                                            href={`/account/orders/${order.id}`}
                                                            className="font-mono text-sm font-bold text-foreground hover:text-primary transition-colors hover:underline"
                                                        >
                                                            Order #{order.id.slice(0, 8)}
                                                        </Link>
                                                        <span className={cn(
                                                            "inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded-full border capitalize",
                                                            statusColor(order.status)
                                                        )}>
                                                            {order.status}
                                                        </span>
                                                    </div>
                                                    <p className="text-xs text-muted-foreground mt-1">
                                                        Placed on {formatDate(order.created_at ?? "")} •{" "}
                                                        <Link
                                                            href={`/account/orders/${order.id}`}
                                                            className="font-semibold text-primary hover:text-primary-hover hover:underline transition-colors cursor-pointer"
                                                        >
                                                            View Receipt
                                                        </Link>
                                                    </p>
                                                </div>

                                                <div className="flex items-center gap-4 sm:gap-6">
                                                    <div className="sm:text-right">
                                                        <p className="text-[10px] text-muted-foreground/60 uppercase tracking-wider font-bold">Total Paid</p>
                                                        <p className="text-base font-extrabold text-foreground tabular-nums mt-0.5">
                                                            ${(order.amount_minor_units / 100).toFixed(2)}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            {/* Order Items */}
                                            <div className="mt-3 divide-y divide-border/10 border-t border-border/10">
                                                {order.items.map((item) => (
                                                    <div
                                                        key={item.id}
                                                        className="flex items-center justify-between gap-4 py-3 group/item"
                                                    >
                                                        <div className="flex items-center gap-4 min-w-0">
                                                            {/* Flat minimal book cover thumb */}
                                                            <div className="w-12 aspect-[2/3] shrink-0 rounded border border-border/20 overflow-hidden bg-muted">
                                                                {item.book?.cover_image_url ? (
                                                                    <img
                                                                        src={item.book.cover_image_url}
                                                                        alt={item.book?.title ? `Cover of ${item.book.title}` : 'Book Cover'}
                                                                        className="w-full h-full object-cover"
                                                                    />
                                                                ) : (
                                                                    <div className={cn("w-full h-full flex items-center justify-center", getPastelTheme(item.book?.id ?? 0).bg)}>
                                                                        <span className={getPastelTheme(item.book?.id ?? 0).text}>
                                                                            <HugeiconsIcon icon={Book02Icon} size={14} strokeWidth={2} />
                                                                        </span>
                                                                    </div>
                                                                )}
                                                            </div>
                                                            {/* Book details */}
                                                            <div className="min-w-0">
                                                                <h4 className="text-sm font-semibold text-foreground truncate group-hover/item:text-primary transition-colors duration-200">
                                                                    <Link href={`/books/${item.book?.slug}`}>
                                                                        {item.book?.title ?? "Unknown Book"}
                                                                    </Link>
                                                                </h4>
                                                                <p className="text-xs text-muted-foreground mt-0.5 truncate">
                                                                    by {item.book?.author ?? "Unknown Author"}
                                                                </p>
                                                            </div>
                                                        </div>

                                                        {/* Price only */}
                                                        <div className="shrink-0 text-right">
                                                            <span className="text-xs font-semibold text-foreground/80 tabular-nums">
                                                                ${(item.price_minor_units / 100).toFixed(2)}
                                                            </span>
                                                        </div>
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
