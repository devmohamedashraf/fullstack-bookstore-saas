import * as React from "react"
import { Link } from "@inertiajs/react"
import { cn } from "@/lib/utils"
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogFooter,
    DialogTitle,
} from "@/components/ui/dialog"
import {
    Search01Icon,
    Cancel01Icon,
    AlertCircleIcon,
    Clock01Icon,
} from "@hugeicons/core-free-icons"
import type { Book } from "@/types"
import { HugeiconsIcon } from "@hugeicons/react"
import { Book02Icon } from "@hugeicons/core-free-icons"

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
    { bg: "bg-[#faf6f0]", text: "text-[#8b3a2b]", badge: "bg-[#8b3a2b]/10 text-[#8b3a2b]", icon: "text-[#8b3a2b]" }, // warm cream & rust
    { bg: "bg-[#f4ebe8]", text: "text-[#4a3b32]", badge: "bg-[#4a3b32]/10 text-[#4a3b32]", icon: "text-[#4a3b32]" }, // soft terracotta
    { bg: "bg-[#eef3f0]", text: "text-[#2e4a3e]", badge: "bg-[#2e4a3e]/10 text-[#2e4a3e]", icon: "text-[#2e4a3e]" }, // sage green
    { bg: "bg-[#f0f4f8]", text: "text-[#2b4c7e]", badge: "bg-[#2b4c7e]/10 text-[#2b4c7e]", icon: "text-[#2b4c7e]" }, // soft ice blue
    { bg: "bg-[#f9f3eb]", text: "text-[#6e4b1f]", badge: "bg-[#6e4b1f]/10 text-[#6e4b1f]", icon: "text-[#6e4b1f]" }, // warm sand
];

function getPastelTheme(id: string | number): PastelTheme {
    const crcVal = crc32(String(id));
    return PASTELS[crcVal % PASTELS.length];
}

interface SearchDialogProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    allBooks: Book[]
}

const RECENT_SEARCHES_KEY = "paperback_recent_searches"
const MAX_RECENT = 3

function getRecentSearches(): string[] {
    try {
        const stored = localStorage.getItem(RECENT_SEARCHES_KEY)
        return stored ? JSON.parse(stored) : []
    } catch {
        return []
    }
}

function saveRecentSearch(query: string): void {
    try {
        const recent = getRecentSearches().filter((s) => s !== query)
        recent.unshift(query)
        localStorage.setItem(
            RECENT_SEARCHES_KEY,
            JSON.stringify(recent.slice(0, MAX_RECENT))
        )
    } catch {
        // localStorage not available
    }
}

const SearchSkeleton = () => (
    <div className="space-y-0.5 animate-pulse">
        {[1, 2, 3].map((n) => (
            <div
                key={n}
                className="flex items-center gap-4 px-3 py-2.5"
                style={{ animationDelay: `${n * 80}ms` }}
            >
                <div className="h-10 w-7 shrink-0 rounded bg-muted/70" />
                <div className="flex-1 min-w-0">
                    <div className="h-3.5 bg-muted/70 rounded w-3/5" />
                    <div className="h-2.5 bg-muted/50 rounded w-2/5 mt-1.5" />
                </div>
                <div className="h-4 w-10 bg-muted/60 rounded shrink-0" />
            </div>
        ))}
    </div>
)

export default function SearchDialog({ open, onOpenChange, allBooks }: SearchDialogProps) {
    const [searchQuery, setSearchQuery] = React.useState("")
    const [isSearching, setIsSearching] = React.useState(false)
    const [filteredBooks, setFilteredBooks] = React.useState<Book[]>([])
    const [highlightedIndex, setHighlightedIndex] = React.useState(-1)
    const [recentSearches, setRecentSearches] = React.useState<string[]>([])
    const searchInputRef = React.useRef<HTMLInputElement>(null)
    const resultsRef = React.useRef<HTMLDivElement>(null)

    React.useEffect(() => {
        if (open) {
            setSearchQuery("")
            setFilteredBooks([])
            setIsSearching(false)
            setHighlightedIndex(-1)
            setRecentSearches(getRecentSearches())
            setTimeout(() => {
                searchInputRef.current?.focus()
            }, 50)
        }
    }, [open])

    React.useEffect(() => {
        const query = searchQuery.trim()
        if (!query) {
            setFilteredBooks([])
            setIsSearching(false)
            setHighlightedIndex(-1)
            return
        }

        setIsSearching(true)
        setHighlightedIndex(-1)
        const timer = setTimeout(() => {
            const searchTerms = query.toLowerCase().split(/\s+/).filter(Boolean)
            const results = allBooks.filter((book) => {
                const titleLower = book.title.toLowerCase()
                const authorLower = book.author.toLowerCase()
                return searchTerms.every(
                    (term) => titleLower.includes(term) || authorLower.includes(term)
                )
            })
            setFilteredBooks(results)
            setIsSearching(false)
            if (query.length >= 2) {
                saveRecentSearch(query)
            }
        }, 300)

        return () => clearTimeout(timer)
    }, [searchQuery, allBooks])

    function handleKeyDown(e: React.KeyboardEvent) {
        if (filteredBooks.length === 0) {
            return
        }

        if (e.key === "ArrowDown") {
            e.preventDefault()
            setHighlightedIndex((prev) =>
                prev < filteredBooks.length - 1 ? prev + 1 : 0
            )
        } else if (e.key === "ArrowUp") {
            e.preventDefault()
            setHighlightedIndex((prev) =>
                prev > 0 ? prev - 1 : filteredBooks.length - 1
            )
        } else if (e.key === "Enter" && highlightedIndex >= 0) {
            e.preventDefault()
            const book = filteredBooks[highlightedIndex]
            if (book) {
                onOpenChange(false)
                window.location.href = `/books/${book.slug}`
            }
        }
    }

    React.useEffect(() => {
        if (highlightedIndex >= 0 && resultsRef.current) {
            const item = resultsRef.current.querySelector(
                `[data-result-index="${highlightedIndex}"]`
            )
            item?.scrollIntoView({ block: "nearest" })
        }
    }, [highlightedIndex])

    function handleClearAll() {
        try {
            localStorage.removeItem(RECENT_SEARCHES_KEY)
            setRecentSearches([])
        } catch {}
    }

    function handleRemoveItem(term: string, e: React.MouseEvent) {
        e.stopPropagation()
        try {
            const updated = recentSearches.filter((s) => s !== term)
            localStorage.setItem(RECENT_SEARCHES_KEY, JSON.stringify(updated))
            setRecentSearches(updated)
        } catch {}
    }

    const isMac = typeof navigator !== "undefined" && /Mac/.test(navigator.userAgent)

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent
                showCloseButton={false}
                className="fixed! top-[12vh]! left-1/2! -translate-x-1/2! -translate-y-0! gap-0! p-0! w-full! overflow-hidden! rounded-2xl! border! border-border/40! bg-background! shadow-2xl! flex! flex-col! max-w-2xl! max-h-[min(480px,70vh)]!"
            >
                <DialogTitle className="sr-only">Search books</DialogTitle>

                {/* Search Input Bar */}
                <DialogHeader
                    onClick={() => searchInputRef.current?.focus()}
                    className="flex-row! items-center! gap-3! border-b! border-border/30! px-5! py-3.5! shrink-0! cursor-text"
                >
                    <span className="text-muted-foreground select-none pointer-events-none">
                        <HugeiconsIcon icon={Search01Icon} size={18} strokeWidth={1.5} />
                    </span>
                    <input
                        ref={searchInputRef}
                        type="text"
                        value={searchQuery}
                        onChange={(e) => setSearchQuery(e.target.value)}
                        onKeyDown={handleKeyDown}
                        placeholder="Search books, authors..."
                        className="flex-1 bg-transparent border-0 outline-hidden p-0 h-auto text-sm text-foreground placeholder:text-muted-foreground/70 cursor-text focus:ring-0 focus:outline-hidden"
                    />
                    {searchQuery && (
                        <span className="text-[10px] font-semibold text-primary bg-primary/10 px-2 py-0.5 rounded-full tabular-nums select-none">
                            {isSearching ? "…" : filteredBooks.length}
                        </span>
                    )}
                    <button
                        onClick={(e) => {
                            e.stopPropagation();
                            onOpenChange(false);
                        }}
                        className="text-muted-foreground hover:text-foreground p-1.5 rounded-lg hover:bg-muted/85 transition-all cursor-pointer focus:outline-hidden"
                        aria-label="Close search"
                    >
                        <HugeiconsIcon icon={Cancel01Icon} size={16} strokeWidth={1.5} />
                    </button>
                </DialogHeader>

                {/* Results Area */}
                <div ref={resultsRef} className="flex-1 overflow-y-auto p-3 min-h-[140px]">
                    {isSearching ? (
                        <SearchSkeleton />
                    ) : (
                        <>
                            {/* Empty state — no query typed */}
                            {!searchQuery && (
                                <div className="p-3 space-y-6 select-none">
                                    {/* Introduction & Search Description */}
                                    <div className="px-2">
                                        <h3 className="text-sm font-semibold text-foreground">
                                            Search Paperback Catalog
                                        </h3>
                                        <p className="text-xs text-muted-foreground mt-1.5 leading-relaxed">
                                            Find handpicked systems design guidebooks, architectural deep-dives, and production-grade developer manuals.
                                        </p>
                                    </div>

                                    {/* Improved Popular Keywords: Simple, inline, elegant dot-separated list */}
                                    <div className="px-2">
                                        <div className="flex flex-wrap items-center gap-y-2 gap-x-2 text-xs text-muted-foreground">
                                            <span className="font-medium text-muted-foreground/60">Try searching:</span>
                                            {["Laravel", "Refactoring", "Kubernetes", "API Design", "TypeScript"].map((keyword, idx, arr) => (
                                                <React.Fragment key={keyword}>
                                                    <button
                                                        onClick={() => setSearchQuery(keyword)}
                                                        className="font-medium text-foreground/80 hover:text-primary hover:underline transition-colors cursor-pointer focus:outline-hidden"
                                                    >
                                                        {keyword}
                                                    </button>
                                                    {idx < arr.length - 1 && (
                                                        <span className="text-muted-foreground/35 select-none" aria-hidden="true">•</span>
                                                    )}
                                                </React.Fragment>
                                            ))}
                                        </div>
                                    </div>

                                    {/* Recent Searches (Flat, minimal list) */}
                                    {recentSearches.length > 0 && (
                                        <div className="border-t border-border/30 pt-4 px-2 space-y-2">
                                            <div className="flex items-center justify-between">
                                                <span className="text-[11px] font-bold uppercase tracking-wider text-muted-foreground/50">
                                                    Recent Searches
                                                </span>
                                                <button
                                                    onClick={handleClearAll}
                                                    className="text-[10px] font-medium text-muted-foreground/60 hover:text-primary hover:underline transition-colors cursor-pointer focus:outline-hidden"
                                                >
                                                    Clear history
                                                </button>
                                            </div>
                                            <div className="space-y-0.5">
                                                {recentSearches.map((term) => (
                                                    <div
                                                        key={term}
                                                        onClick={() => setSearchQuery(term)}
                                                        className="flex items-center justify-between w-full py-1.5 rounded-md text-left text-sm text-muted-foreground hover:text-foreground hover:bg-muted/45 transition-colors cursor-pointer group/item"
                                                    >
                                                        <div className="flex items-center gap-2 min-w-0">
                                                            <span className="text-muted-foreground/45 group-hover/item:text-primary transition-colors flex items-center shrink-0">
                                                                <HugeiconsIcon icon={Clock01Icon} size={13} strokeWidth={1.5} />
                                                            </span>
                                                            <span className="truncate">{term}</span>
                                                        </div>
                                                        <button
                                                            onClick={(e) => handleRemoveItem(term, e)}
                                                            className="p-1 rounded text-muted-foreground/30 hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus:outline-hidden [&_svg]:size-3"
                                                            aria-label="Remove search from history"
                                                        >
                                                            <HugeiconsIcon icon={Cancel01Icon} size={16} strokeWidth={1.5} />
                                                        </button>
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    )}
                                </div>
                            )}

                            {/* Results list */}
                            {searchQuery && filteredBooks.length > 0 && (
                                <div className="space-y-0.5">
                                    {filteredBooks.map((book, index) => (
                                        <Link
                                            key={book.id}
                                            href={`/books/${book.slug}`}
                                            data-result-index={index}
                                            className={cn(
                                                "flex items-center gap-4 px-3 py-2.5 rounded-lg transition-all duration-200 cursor-pointer group",
                                                highlightedIndex === index ? "bg-muted/65 text-foreground" : "hover:bg-muted/30"
                                            )}
                                            onMouseEnter={() => setHighlightedIndex(index)}
                                            onClick={() => onOpenChange(false)}
                                        >
                                            {(() => {
                                                const pastel = getPastelTheme(book.id);
                                                return book.cover_image_url ? (
                                                    <img
                                                        src={book.cover_image_url}
                                                        alt=""
                                                        className="h-10 w-7 shrink-0 rounded object-cover border border-border/30 grayscale contrast-125 transition-all duration-300 group-hover:grayscale-0"
                                                    />
                                                ) : (
                                                    <div className={cn("flex h-10 w-7 shrink-0 items-center justify-center rounded border border-border/20 transition-all duration-300 group-hover:scale-105", pastel.bg, pastel.text)}>
                                                        <HugeiconsIcon icon={Book02Icon} strokeWidth={2.5} className="size-4 shrink-0" />
                                                    </div>
                                                );
                                            })()}
                                            <div className="flex-1 min-w-0">
                                                <h4 className={cn(
                                                    "text-sm font-semibold truncate transition-colors duration-200",
                                                    highlightedIndex === index ? "text-primary" : "text-foreground group-hover:text-primary"
                                                )}>
                                                    {book.title}
                                                </h4>
                                                <p className="text-xs text-muted-foreground/80 truncate mt-0.5 transition-colors duration-200 group-hover:text-muted-foreground">
                                                    by {book.author}
                                                </p>
                                            </div>
                                            <div className="flex items-center gap-3 shrink-0 select-none">
                                                <span className="text-xs font-semibold text-foreground/85 tabular-nums transition-colors duration-200 group-hover:text-foreground">
                                                    ${(book.price_minor_units / 100).toFixed(2)}
                                                </span>
                                            </div>
                                        </Link>
                                    ))}
                                </div>
                            )}

                            {/* No results */}
                            {searchQuery && filteredBooks.length === 0 && (
                                <div className="flex flex-col items-center justify-center py-10 text-center">
                                    <HugeiconsIcon icon={AlertCircleIcon} size={16} strokeWidth={1.5} className="shrink-0" />
                                    <p className="text-sm font-semibold text-foreground mt-2">
                                        No matches found
                                    </p>
                                    <p className="text-xs text-muted-foreground mt-0.5">
                                        Try a different title or author name.
                                    </p>
                                </div>
                            )}
                        </>
                    )}
                </div>

                {/* Footer */}
                <DialogFooter className="-mx-0! -mb-0! rounded-b-2xl! flex-row! justify-between! items-center! gap-0! px-4! py-2.5! bg-muted/30! text-[11px]! text-muted-foreground! border-t! border-border/50! shrink-0!">
                    <div className="flex items-center gap-3">
                        <span className="flex items-center gap-1">
                            <kbd className="px-1 py-px text-[9px] font-medium bg-muted border border-border/50 rounded">↑</kbd>
                            <kbd className="px-1 py-px text-[9px] font-medium bg-muted border border-border/50 rounded">↓</kbd>
                            <span className="ml-0.5">navigate</span>
                        </span>
                        <span className="flex items-center gap-1">
                            <kbd className="px-1.5 py-px text-[9px] font-medium bg-muted border border-border/50 rounded">↵</kbd>
                            <span className="ml-0.5">open</span>
                        </span>
                    </div>
                    <span className="tabular-nums">
                        {isSearching
                            ? "Searching..."
                            : searchQuery
                            ? `${filteredBooks.length} result${filteredBooks.length !== 1 ? "s" : ""}`
                            : `${allBooks.length} books`}
                    </span>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    )
}
