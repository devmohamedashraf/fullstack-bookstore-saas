import { Head, Link } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Separator } from "@/components/ui/separator";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { cn } from "@/lib/utils";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    UserIcon as HugeUserIcon,
    ShoppingBag01Icon,
    PackageIcon as HugePackageIcon,
    Book02Icon,
} from "@hugeicons/core-free-icons";
import type { SharedProps, User, Order } from "@/types";
import { usePage } from "@inertiajs/react";

interface OrdersProps {
    orders: Order[];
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
            return "bg-muted text-muted-foreground";
    }
}

export default function Orders({ orders }: OrdersProps) {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

    return (
        <AppLayout>
            <Head title="Account — Orders" />

            <div className="max-w-4xl mx-auto">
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
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <HugeiconsIcon icon={HugePackageIcon} size={18} strokeWidth={1.5} />
                                    Order History
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                {orders.length === 0 ? (
                                    <div className="flex flex-col items-center justify-center py-12 text-center">
                                        <HugeiconsIcon icon={ShoppingBag01Icon} size={32} strokeWidth={1.5} />
                                        <p className="text-sm font-semibold text-foreground mt-3">
                                            No orders yet
                                        </p>
                                        <p className="text-xs text-muted-foreground mt-1 max-w-xs">
                                            Browse our catalog and purchase your first book to see it here.
                                        </p>
                                        <Link
                                            href="/"
                                            className="inline-flex items-center mt-4 px-4 py-2 text-sm font-medium rounded-lg bg-secondary text-secondary-foreground hover:bg-secondary/90 transition-colors"
                                        >
                                            Browse Books
                                        </Link>
                                    </div>
                                ) : (
                                    <div className="space-y-4">
                                        {orders.map((order) => (
                                            <div
                                                key={order.id}
                                                className="rounded-xl border border-border/60 overflow-hidden"
                                            >
                                                {/* Order header */}
                                                <div className="flex items-center justify-between gap-4 px-4 py-3 bg-muted/30">
                                                    <div className="flex items-center gap-4 text-xs text-muted-foreground">
                                                        <span>
                                                            <span className="font-medium text-foreground">Order</span>{" "}
                                                            <span className="font-mono">#{order.id.slice(0, 8)}</span>
                                                        </span>
                                                        <span>{formatDate(order.created_at ?? "")}</span>
                                                    </div>
                                                    <div className="flex items-center gap-3">
                                                        <span className="text-sm font-bold text-foreground tabular-nums">
                                                            ${(order.amount_minor_units / 100).toFixed(2)}
                                                        </span>
                                                        <span className={cn(
                                                            "inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded-full border capitalize",
                                                            statusColor(order.status)
                                                        )}>
                                                            {order.status}
                                                        </span>
                                                    </div>
                                                </div>

                                                {/* Order items */}
                                                <div className="divide-y divide-border/40">
                                                    {order.items.map((item) => (
                                                        <div key={item.id} className="flex items-center gap-3 px-4 py-3">
                                                            <div className="flex h-10 w-8 shrink-0 items-center justify-center rounded-md bg-primary/5 text-primary">
                                                                <HugeiconsIcon icon={Book02Icon} size={20} strokeWidth={1.5} />
                                                            </div>
                                                            <div className="flex-1 min-w-0">
                                                                <p className="text-sm font-medium text-foreground truncate">
                                                                    {item.book?.title ?? "Unknown Book"}
                                                                </p>
                                                                <p className="text-xs text-muted-foreground">
                                                                    {item.book?.author ?? "Unknown Author"}
                                                                </p>
                                                            </div>
                                                            <span className="text-xs font-semibold text-foreground/80 tabular-nums">
                                                                ${(item.price_minor_units / 100).toFixed(2)}
                                                            </span>
                                                        </div>
                                                    ))}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
