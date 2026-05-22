export interface User {
    id: number;
    name: string;
    email: string;
    initials: string;
    is_admin: boolean;
}

export interface Book {
    id: string;
    title: string;
    author: string;
    slug: string;
    description: string | null;
    price_minor_units: number;
    cover_image_path: string | null;
    cover_image_url: string | null;
}

export interface PastelTheme {
    bg: string;
    text: string;
    badge: string;
    icon: string;
}

export interface BookData {
    model: Book;
    category: string;
    pastel: PastelTheme;
    rating: number;
    reviews: number;
    oldPrice: number | null;
    hasPurchased: boolean;
    downloadUrl: string;
    isFavorite: boolean;
    isInCart?: boolean;
    pages?: number;
    publisher?: string;
    language?: string;
    isbn?: string;
}

export interface Order {
    id: string;
    user_id: number;
    stripe_checkout_session_id: string;
    amount_minor_units: number;
    status: string;
    created_at: string;
    updated_at: string;
    items: OrderItem[];
    user: User;
}

export interface OrderItem {
    id: string;
    order_id: string;
    book_id: string;
    price_minor_units: number;
    book: Book;
}

export interface FlashMessages {
    success?: string;
    error?: string;
    info?: string;
}

export interface CartItemData {
    id: number;
    quantity: number;
    book: Book & {
        category?: string;
        pastel?: PastelTheme;
    };
}

export interface SharedProps extends Record<string, any> {
    auth: {
        user: User | null;
    };
    flash: FlashMessages;
    csrfToken: string;
    cartCount: number;
    books?: Book[];
}
