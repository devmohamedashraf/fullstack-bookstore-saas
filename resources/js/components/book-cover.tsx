import type { Book, PastelTheme } from "@/types";
import { cn } from "@/lib/utils";

interface BookCoverProps {
    book: Book;
    pastel: PastelTheme;
    className?: string;
    showOwned?: boolean;
}

const BookIcon = () => (
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        width="14"
        height="14"
        fill="none"
    >
        <path
            d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinejoin="round"
        />
        <path
            d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinejoin="round"
        />
    </svg>
);

export default function BookCover({
    book,
    pastel,
    className = "",
    showOwned = false,
}: BookCoverProps) {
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
                    className={cn("w-full h-full flex flex-col justify-between p-4", pastel.bg)}
                >
                    <div className="flex items-center justify-between">
                        <span
                            className={cn("text-[7px] font-bold tracking-widest", pastel.text)}
                        >
                            Paperback
                        </span>
                        <span className={cn(pastel.text)}>
                            <BookIcon />
                        </span>
                    </div>
                    <div className="my-auto py-2">
                        <h3
                            className={cn("text-sm font-semibold leading-tight line-clamp-3", pastel.text)}
                        >
                            {book.title}
                        </h3>
                        <p
                            className={cn("text-[10px] mt-1 opacity-80", pastel.text)}
                        >
                            by {book.author}
                        </p>
                    </div>
                    <div
                        className={cn("text-[7px] font-semibold tracking-widest opacity-60", pastel.text)}
                    >
                        Original Manual
                    </div>
                </div>
            )}

            {showOwned && (
                <div className="absolute top-2 left-2 bg-emerald-600 text-white font-bold text-[8px] tracking-widest px-2 py-0.5 rounded-full shadow-sm">
                    Purchased
                </div>
            )}
        </div>
    );
}
