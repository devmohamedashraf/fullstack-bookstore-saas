import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";
import type { ComponentType } from "react";

createInertiaApp({
    title: (title) => title ? `${title}` : "Paperback - Premium Digital Bookstore",
    resolve: (name) => {
        const pages = import.meta.glob<{ default: ComponentType }>("./pages/**/*.tsx", {
            eager: true,
        });
        return pages[`./pages/${name}.tsx`];
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
