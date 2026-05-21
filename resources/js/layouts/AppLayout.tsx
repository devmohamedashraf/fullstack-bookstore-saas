import { useState, type PropsWithChildren } from "react";
import { usePage } from "@inertiajs/react";
import type { SharedProps, Book } from "@/types";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import FlashMessages from "@/components/FlashMessages";
import SearchDialog from "@/components/SearchDialog";

/* ─── Layout Component ─── */

interface AppLayoutProps extends PropsWithChildren {
    allBooks?: Book[];
}

export default function AppLayout({ children, allBooks: passedBooks }: AppLayoutProps) {
    const { books = [] } = usePage<SharedProps>().props;
    const allBooks = passedBooks ?? books;

    const [searchOpen, setSearchOpen] = useState(false);

    return (
        <div className="flex flex-col min-h-screen justify-between">
            {/* Header */}
            <Header onSearchClick={() => setSearchOpen(true)} />

            {/* Search Dialog */}
            <SearchDialog
                open={searchOpen}
                onOpenChange={setSearchOpen}
                allBooks={allBooks}
            />

            {/* Main Content */}
            <main className="flex-grow mx-auto max-w-6xl w-full px-6 pb-20 pt-8">
                <FlashMessages />
                {children}
            </main>

            {/* Footer */}
            <Footer />
        </div>
    );
}
