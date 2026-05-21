import * as React from "react";
import { Link, usePage, router } from "@inertiajs/react";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import type { SharedProps } from "@/types";
import {
    BookLogo,
    SearchIcon,
    ChevronDown,
    HomeIcon,
    SettingsIcon,
    LogoutIcon,
} from "@/components/icons";

interface HeaderProps {
    onSearchClick: () => void;
}

export default function Header({ onSearchClick }: HeaderProps) {
    const { auth } = usePage<SharedProps>().props;
    const user = auth.user;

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
                    className="flex items-center gap-2 group transition-transform duration-200 active:scale-95"
                >
                    <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-brand-foreground transition-all duration-300 group-hover:scale-105 group-hover:shadow-md">
                        <BookLogo />
                    </span>
                    <span className="text-base font-bold tracking-tight text-foreground bg-clip-text">
                        Paperback
                    </span>
                </Link>

                {/* Navigation Actions */}
                <div className="flex items-center gap-3">
                    {/* Search button */}
                    <button
                        onClick={onSearchClick}
                        className="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-card text-muted-foreground transition-all duration-150 ease-out hover:bg-muted hover:text-foreground active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand/20"
                        title="Search books..."
                    >
                        <SearchIcon />
                    </button>

                    {user ? (
                        <DropdownMenu>
                            <DropdownMenuTrigger
                                render={
                                    <button className="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-border bg-card hover:bg-muted transition-all duration-150 ease-out active:scale-[0.97] cursor-pointer focus:outline-none" />
                                }
                            >
                                <span className="flex h-6 w-6 items-center justify-center rounded-full bg-brand/10 text-[10px] font-bold tracking-wider text-brand">
                                    {user.initials}
                                </span>
                                <span className="hidden md:inline text-xs font-semibold text-foreground/90 max-w-[120px] truncate">
                                    {user.name}
                                </span>
                                <ChevronDown />
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" className="w-52!">
                                <DropdownMenuGroup>
                                    <DropdownMenuLabel className="px-4 py-3 border-b border-border/50 bg-muted/30 font-normal!">
                                        <p className="text-xs text-muted-foreground">Signed in as</p>
                                        <p className="text-xs font-bold text-foreground truncate mt-0.5">{user.email}</p>
                                    </DropdownMenuLabel>
                                </DropdownMenuGroup>
                                <div className="p-1">
                                    <DropdownMenuItem
                                        render={<Link href="/" />}
                                        className="flex items-center gap-2 px-3 py-2 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted rounded-xl transition-all focus:bg-muted focus:text-foreground cursor-pointer"
                                    >
                                        <HomeIcon />
                                        Browse Publications
                                    </DropdownMenuItem>
                                    {user.email === "admin@example.com" && (
                                        <DropdownMenuItem
                                            render={<a href="/admin" className="text-foreground" />}
                                            className="flex items-center gap-2 px-3 py-2 text-xs font-medium text-foreground hover:bg-muted rounded-xl transition-all focus:bg-muted focus:text-foreground cursor-pointer"
                                        >
                                            <SettingsIcon />
                                            Admin Panel
                                        </DropdownMenuItem>
                                    )}
                                    <DropdownMenuItem
                                        onClick={handleLogout}
                                        className="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-destructive hover:bg-destructive/10 hover:text-destructive rounded-xl transition-all focus:bg-destructive/10 focus:text-destructive cursor-pointer bg-transparent border-none w-full"
                                    >
                                        <LogoutIcon />
                                        Sign Out
                                    </DropdownMenuItem>
                                </div>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    ) : (
                        <>
                            <Link
                                href="/login"
                                className="inline-flex h-9 items-center justify-center rounded-full px-4 text-sm font-semibold text-muted-foreground hover:bg-muted hover:text-foreground transition-all duration-150 active:scale-95"
                            >
                                Sign In
                            </Link>
                            <Link
                                href="/register"
                                className="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-semibold text-primary-foreground hover:bg-primary/95 transition-all duration-150 active:scale-95"
                            >
                                Get Started
                            </Link>
                        </>
                    )}
                </div>
            </div>

            {/* Secondary Nav */}
            <nav className="mx-auto max-w-6xl px-6 border-t border-border/50">
                <ul className="flex items-center gap-6 text-sm">
                    <li className="relative">
                        <Link
                            href="/"
                            className="inline-flex items-center py-3.5 font-medium transition-colors text-foreground text-sm"
                        >
                            Browse
                        </Link>
                        <span
                            aria-hidden="true"
                            className="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] rounded-full bg-brand"
                        />
                    </li>
                </ul>
            </nav>
        </header>
    );
}
