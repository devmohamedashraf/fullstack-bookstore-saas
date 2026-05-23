import type { Book, PastelTheme } from "@/types";
import { cn } from "@/lib/utils";
import { HugeiconsIcon } from "@hugeicons/react";
import { Book02Icon } from "@hugeicons/core-free-icons";

interface BookCoverProps {
    book: Book;
    pastel: PastelTheme;
    className?: string;
    showOwned?: boolean;
    size?: "sm" | "md" | "lg";
}

export default function BookCover({
    book,
    pastel,
    className = "",
    showOwned = false,
    size = "md",
}: BookCoverProps) {
    const isSmall = size === "sm";

    return (
        <div className={cn("relative", className)}>
            {book.cover_image_url ? (
                <img
                    src={book.cover_image_url}
                    alt={`Cover of ${book.title}`}
                    className="w-full h-full object-cover"
                />
            ) : (
                <div
                    className={cn(
                        "w-full h-full flex flex-col justify-between select-none",
                        isSmall ? "p-2.5" : "p-4",
                        pastel.bg
                    )}
                >
                    <div className="flex items-center justify-between">
                        {!isSmall && (
                            <span
                                className={cn("text-[7px] font-bold tracking-widest", pastel.text)}
                            >
                                Scribe
                            </span>
                        )}
                        <span className={cn(pastel.text)}>
                            <HugeiconsIcon icon={Book02Icon} size={isSmall ? 11 : 14} strokeWidth={2} />
                        </span>
                    </div>
                    <div className={cn("my-auto", isSmall ? "py-1" : "py-2")}>
                        <h3
                            className={cn(
                                "font-semibold leading-tight line-clamp-3",
                                isSmall ? "text-[9px]" : "text-sm",
                                pastel.text
                            )}
                        >
                            {book.title}
                        </h3>
                        <p
                            className={cn(
                                "opacity-80 truncate",
                                isSmall ? "text-[8px] mt-0.5" : "text-[10px] mt-1",
                                pastel.text
                            )}
                        >
                            by {book.author}
                        </p>
                    </div>
                    {!isSmall && (
                        <div
                            className={cn("text-[7px] font-semibold tracking-widest opacity-60", pastel.text)}
                        >
                            Original Manual
                        </div>
                    )}
                </div>
            )}

            {showOwned && (
                <div className={cn(
                    "absolute backdrop-blur-sm bg-emerald-500/90 text-white font-semibold tracking-wide rounded-full ring-1 ring-white/20",
                    isSmall ? "top-1.5 left-1.5 text-[7px] px-1.5 py-1" : "top-2.5 left-2.5 text-[9px] px-2.5 py-1"
                )}>
                    Owned
                </div>
            )}
        </div>
    );
}
