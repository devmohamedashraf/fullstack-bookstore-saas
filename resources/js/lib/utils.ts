import { type ClassValue, clsx } from "clsx";
import { twMerge } from "tailwind-merge";

export function cn(...inputs: ClassValue[]): string {
    return twMerge(clsx(inputs));
}

/**
 * Format a price to a display string.
 */
export function formatPrice(price: number): string {
    return Number(price).toFixed(2);
}
