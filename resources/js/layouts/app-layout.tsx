import { useState, useEffect, type PropsWithChildren } from "react";
import { Head, usePage } from "@inertiajs/react";
import type { SharedProps, Book } from "@/types";
import Header from "@/components/header";
import Footer from "@/components/footer";
import FlashMessages from "@/components/flash-messages";
import SearchDialog from "@/components/search-dialog";
import { Toaster } from "@/components/ui/sonner";
import { Agentation } from "agentation";

/* ─── Layout Component ─── */

interface AppLayoutProps extends PropsWithChildren {
    allBooks?: Book[];
}

export default function AppLayout({ children, allBooks: passedBooks }: AppLayoutProps) {
    const { books = [] } = usePage<SharedProps>().props;
    const allBooks = passedBooks ?? books;

    const [searchOpen, setSearchOpen] = useState(false);

    // Global ⌘K / Ctrl+K keyboard shortcut
    useEffect(() => {
        function handleGlobalKeydown(e: KeyboardEvent) {
            if ((e.metaKey || e.ctrlKey) && e.key === "k") {
                e.preventDefault();
                setSearchOpen((prev) => !prev);
            }
        }

        document.addEventListener("keydown", handleGlobalKeydown);

        return () => document.removeEventListener("keydown", handleGlobalKeydown);
    }, []);

    return (
        <div className="flex flex-col min-h-screen justify-between">
            <Head>
                <script
                    crossOrigin="anonymous"
                    src="//unpkg.com/react-scan/dist/auto.global.js"
                ></script>
            </Head>
            <Header onSearchClick={() => setSearchOpen(true)} />

            <SearchDialog
                open={searchOpen}
                onOpenChange={setSearchOpen}
                allBooks={allBooks}
            />

            <main className="flex-grow mx-auto max-w-6xl w-full px-6 pb-20 pt-8">
                <FlashMessages />
                {children}
            </main>

            <Footer />
            <Toaster />
            <Agentation />
        </div>
    );
}
