import * as React from "react";
import { Link, usePage, router } from "@inertiajs/react";
import { cn } from "@/lib/utils";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { Button } from "@/components/ui/button";
import type { SharedProps } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    Search01Icon,
    ArrowDown01Icon,
    Home01Icon,
    DashboardBrowsingIcon,
    Logout01Icon,
    UserIcon as HugeUserIcon,
    ShoppingBag01Icon,
    Book02Icon,
    ShoppingBasket01Icon,
} from "@hugeicons/core-free-icons";

interface HeaderProps {
    onSearchClick: () => void;
}

export default function Header({ onSearchClick }: HeaderProps) {
    const { props, url } = usePage<SharedProps>();
    const { auth, cartCount = 0 } = props;
    const user = auth.user;
    const isMac = typeof window !== "undefined" && window.navigator.platform.toUpperCase().indexOf("MAC") >= 0;

    function handleLogout(e: React.MouseEvent) {
        e.preventDefault();
        router.post("/logout");
    }

    return (
        <header className="sticky top-0 z-30 border-b border-border/60 bg-background/80 backdrop-blur-md">
            <div className="mx-auto flex max-w-6xl items-center justify-between gap-3 px-6 py-3">
                {/* Logo */}
                <Link
                    href="/"
                    className="flex items-center"
                >
                    <img src="/logo.svg" alt="Paperback Logo" className="h-7 w-auto" />
                </Link>

                {/* Navigation Actions */}
                <div className="flex items-center gap-2">
                    {/* Search button with shortcut hint */}
                    <Button
                        onClick={onSearchClick}
                        className="flex h-[38px] items-center gap-2 rounded-full border border-border bg-card pl-3 pr-2 text-muted-foreground transition-colors duration-150 hover:bg-muted hover:text-foreground cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/20!"
                        title="Search books..."
                    >
                        <HugeiconsIcon icon={Search01Icon} size={14} strokeWidth={1.5} />
                        <span className="hidden sm:inline text-xs text-muted-foreground/60">Search...</span>
                        <kbd className="hidden sm:inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[10px] font-medium text-muted-foreground/50 bg-muted border border-border/50 rounded ml-1">
                            {isMac ? "⌘" : "Ctrl"}K
                        </kbd>
                    </Button>

                    {/* Cart Button — only visible for logged-in users */}
                    {user && (
                        <Link
                            href="/cart"
                            className="relative flex h-[38px] w-[38px] items-center justify-center rounded-full border border-border bg-card text-muted-foreground transition-colors duration-150 hover:bg-muted hover:text-foreground cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/20"
                            title="Shopping Cart"
                        >
                            <HugeiconsIcon icon={ShoppingBasket01Icon} size={16} strokeWidth={1.5} />
                            {cartCount > 0 && (
                                <span className="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[9px] font-bold text-primary-foreground">
                                    {cartCount}
                                </span>
                            )}
                        </Link>
                    )}

                    {user ? (
                        <DropdownMenu>
                            <DropdownMenuTrigger
                                render={
                                    <Button
                                        variant="outline"
                                        className="h-auto gap-2 pl-1 pr-2.5 py-1 rounded-full"
                                    />
                                }
                            >
                                <Avatar className="size-7">
                                    <AvatarFallback className="bg-primary/10 text-primary text-[10px] font-bold">
                                        {user.initials}
                                    </AvatarFallback>
                                </Avatar>
                                <span className="hidden md:inline text-xs font-semibold text-foreground/90 max-w-[120px] truncate">
                                    {user.name}
                                </span>
                                <HugeiconsIcon icon={ArrowDown01Icon} size={12} className="text-muted-foreground" strokeWidth={1.5} />
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" className="w-52">
                                {/* Profile Header */}
                                <DropdownMenuGroup>
                                    <DropdownMenuLabel className="px-3 py-2.5 bg-muted/40 font-normal flex flex-col gap-0.5 select-none shrink-0 rounded-t-2xl rounded-b-xl">
                                        <p className="text-[10px] uppercase tracking-wider font-semibold text-muted-foreground/80 leading-tight">Signed in as</p>
                                        <p className="text-xs font-bold text-foreground truncate mt-0.5">{user.email}</p>
                                    </DropdownMenuLabel>
                                </DropdownMenuGroup>

                                {/* Navigation & Danger Zone */}
                                <DropdownMenuGroup className="p-1 flex flex-col gap-0.5">
                                    <DropdownMenuItem
                                        render={<Link href="/" />}
                                        className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all cursor-pointer"
                                    >
                                        <HugeiconsIcon icon={Home01Icon} size={14} strokeWidth={1.5} />
                                        Home
                                    </DropdownMenuItem>
                                    <DropdownMenuItem
                                        render={<Link href="/library" />}
                                        className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all cursor-pointer"
                                    >
                                        <HugeiconsIcon icon={Book02Icon} size={20} strokeWidth={1.5} />
                                        Library
                                    </DropdownMenuItem>
                                    <DropdownMenuItem
                                        render={<Link href="/account" />}
                                        className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all cursor-pointer"
                                    >
                                        <HugeiconsIcon icon={HugeUserIcon} size={14} strokeWidth={1.5} />
                                        Account
                                    </DropdownMenuItem>
                                    <DropdownMenuItem
                                        render={<Link href="/account/orders" />}
                                        className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all cursor-pointer"
                                    >
                                        <HugeiconsIcon icon={ShoppingBag01Icon} size={14} strokeWidth={1.5} />
                                        My Orders
                                    </DropdownMenuItem>

                                    {user.is_admin && (
                                        <DropdownMenuItem
                                            render={<a href="/admin" />}
                                            className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-foreground hover:bg-muted rounded-xl transition-all cursor-pointer"
                                        >
                                            <HugeiconsIcon icon={DashboardBrowsingIcon} size={14} strokeWidth={1.5} />
                                            Admin Panel
                                        </DropdownMenuItem>
                                    )}

                                    <DropdownMenuItem
                                        onClick={handleLogout}
                                        className="flex items-center gap-2 px-2.5 py-1.5 text-xs font-semibold text-destructive hover:bg-destructive/10 rounded-xl transition-all border-none bg-transparent cursor-pointer w-full"
                                        variant="destructive"
                                    >
                                        <HugeiconsIcon icon={Logout01Icon} size={14} strokeWidth={1.5} />
                                        Sign Out
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    ) : (
                        <>
                            <Button
                                variant="ghost"
                                size="lg"
                                className="rounded-full"
                                render={<Link href="/login" />}
                            >
                                Sign In
                            </Button>
                            <Button
                                variant="secondary"
                                size="lg"
                                className="rounded-full"
                                render={<Link href="/register" />}
                            >
                                Get Started
                            </Button>
                        </>
                    )}
                </div>
            </div>

            {/* Secondary Nav */}
            <nav className="mx-auto max-w-6xl px-6 ">
                <ul className="flex items-center gap-6 text-sm">
                    <li className="relative">
                        <Link
                            href="/"
                            className={cn(
                                "inline-flex items-center py-3.5 font-medium transition-colors text-sm",
                                url === "/" ? "text-foreground font-semibold" : "text-muted-foreground hover:text-foreground"
                            )}
                        >
                            Home
                        </Link>
                        {url === "/" && (
                            <span
                                aria-hidden="true"
                                className="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-primary"
                            />
                        )}
                    </li>
                    <li className="relative">
                        <Link
                            href="/library"
                            className={cn(
                                "inline-flex items-center py-3.5 font-medium transition-colors text-sm",
                                url.startsWith("/library") ? "text-foreground font-semibold" : "text-muted-foreground hover:text-foreground"
                            )}
                        >
                            Library
                        </Link>
                        {url.startsWith("/library") && (
                            <span
                                aria-hidden="true"
                                className="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-primary"
                            />
                        )}
                    </li>
                </ul>
            </nav>
        </header>
    );
}
