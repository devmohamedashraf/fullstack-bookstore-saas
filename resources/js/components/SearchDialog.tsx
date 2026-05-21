import * as React from "react"
import { Link } from "@inertiajs/react"
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogFooter,
    DialogTitle,
} from "@/components/ui/dialog"
import { Input } from "@/components/ui/input"
import {
    SearchIcon,
    CloseIcon,
    AlertCircleIcon,
    BookIconSmall,
    ArrowRightIcon,
} from "@/components/icons"
import type { Book } from "@/types"

interface SearchDialogProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    allBooks: Book[]
}

const SearchSkeleton = () => (
    <div className="space-y-1.5 animate-pulse">
        {[1, 2, 3].map((n) => (
            <div key={n} className="flex items-center gap-4 p-3 rounded-xl border border-transparent">
                <div className="flex h-12 w-10 shrink-0 items-center justify-center rounded-lg bg-muted/60" />
                <div className="flex-1 min-w-0">
                    <div className="h-4 bg-muted/60 rounded w-2/3" />
                    <div className="h-3 bg-muted/60 rounded w-1/3 mt-2" />
                </div>
                <div className="h-6 w-12 bg-muted/60 rounded-full shrink-0" />
                <div className="h-4 w-4 bg-muted/60 rounded shrink-0" />
            </div>
        ))}
    </div>
)

export default function SearchDialog({ open, onOpenChange, allBooks }: SearchDialogProps) {
    const [searchQuery, setSearchQuery] = React.useState("")
    const [isSearching, setIsSearching] = React.useState(false)
    const [filteredBooks, setFilteredBooks] = React.useState<Book[]>([])
    const searchInputRef = React.useRef<HTMLInputElement>(null)

    React.useEffect(() => {
        if (open) {
            setSearchQuery("")
            setFilteredBooks([])
            setIsSearching(false)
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
            return
        }

        setIsSearching(true)
        const timer = setTimeout(() => {
            const results = allBooks.filter((book) => {
                const q = query.toLowerCase()
                return (
                    book.title.toLowerCase().includes(q) ||
                    book.author.toLowerCase().includes(q)
                )
            })
            setFilteredBooks(results)
            setIsSearching(false)
        }, 300) // 300ms realistic debounce

        return () => clearTimeout(timer)
    }, [searchQuery, allBooks])

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent
                showCloseButton={false}
                className="fixed! top-20! left-1/2! -translate-x-1/2! -translate-y-0! gap-0! p-0! w-full! overflow-hidden! rounded-2xl! border! border-border! bg-card! shadow-2xl! flex! flex-col! max-w-2xl!  max-h-[480px]!"
            >
                <DialogTitle className="sr-only">Search books</DialogTitle>
                <DialogHeader className="flex-row! items-center! gap-3! border-b! border-border/60! px-5! py-4! shrink-0!">
                    <SearchIcon size={18} />
                    <Input
                        ref={searchInputRef}
                        type="search"
                        value={searchQuery}
                        onChange={(e) => setSearchQuery(e.target.value)}
                        placeholder="Type to search books or authors..."
                        className="flex-1 bg-transparent! border-none! shadow-none! ring-0! outline-none! p-0! h-auto! focus-visible:ring-0! focus-visible:border-none! text-base text-foreground placeholder:text-muted-foreground"
                    />
                    <kbd className="hidden sm:inline-block px-2 py-0.5 text-[10px] font-medium text-muted-foreground bg-muted border border-border/60 rounded">
                        ESC
                    </kbd>
                    <button
                        onClick={() => onOpenChange(false)}
                        className="text-muted-foreground hover:text-foreground p-1 rounded-md hover:bg-muted transition-colors cursor-pointer"
                    >
                        <CloseIcon />
                    </button>
                </DialogHeader>

                <div className="flex-1 overflow-y-auto p-4 min-h-[160px]">
                    {isSearching ? (
                        <SearchSkeleton />
                    ) : (
                        <>
                            {!searchQuery && (
                                <div className="flex flex-col items-center justify-center py-10 text-center text-muted-foreground">
                                    <SearchIcon size={28} />
                                    <p className="text-xs mt-2">
                                        Search across our premium digital publications catalog.
                                    </p>
                                </div>
                            )}

                            {searchQuery && filteredBooks.length > 0 && (
                                <div className="space-y-1.5">
                                    {filteredBooks.map((book) => (
                                        <Link
                                            key={book.id}
                                            href={`/books/${book.slug}`}
                                            className="flex items-center gap-4 p-3 rounded-xl hover:bg-muted/70 transition-all border border-transparent hover:border-border/40 group active:scale-[0.99]"
                                            onClick={() => onOpenChange(false)}
                                        >
                                            <div className="flex h-12 w-10 shrink-0 items-center justify-center rounded-lg bg-brand/5 text-brand group-hover:bg-brand/10 transition-colors">
                                                <BookIconSmall />
                                            </div>
                                            <div className="flex-1 min-w-0">
                                                <h4 className="text-sm font-semibold text-foreground truncate group-hover:text-brand transition-colors">
                                                    {book.title}
                                                </h4>
                                                <p className="text-xs text-muted-foreground truncate mt-0.5">
                                                    by {book.author}
                                                </p>
                                            </div>
                                            <div className="text-xs font-bold text-foreground px-2.5 py-1 bg-muted rounded-full shrink-0">
                                                ${(book.price_minor_units / 100).toFixed(2)}
                                            </div>
                                            <ArrowRightIcon />
                                        </Link>
                                    ))}
                                </div>
                            )}

                            {searchQuery && filteredBooks.length === 0 && (
                                <div className="flex flex-col items-center justify-center py-10 text-center">
                                    <AlertCircleIcon />
                                    <p className="text-sm font-semibold text-foreground mt-2">
                                        No matches found
                                    </p>
                                    <p className="text-xs text-muted-foreground mt-0.5">
                                        Please check spelling or try another title/author.
                                    </p>
                                </div>
                            )}
                        </>
                    )}
                </div>

                <DialogFooter className="-mx-0! -mb-0! rounded-b-2xl! flex-row! justify-between! items-center! gap-0! px-5! py-3! bg-muted/40! text-[11px]! text-muted-foreground! border-t! border-border/60! shrink-0!">
                    <span>
                        {isSearching
                            ? "Searching catalog..."
                            : searchQuery
                            ? `Found ${filteredBooks.length} match(es)`
                            : `Catalog containing ${allBooks.length} books ready.`}
                    </span>
                    <button
                        onClick={() => onOpenChange(false)}
                        className="text-brand hover:underline flex items-center gap-1 cursor-pointer"
                    >
                        Close
                        <ArrowRightIcon size={12} />
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    )
}
