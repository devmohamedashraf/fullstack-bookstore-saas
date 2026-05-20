import { type ClassValue, clsx } from "clsx";
import { twMerge } from "tailwind-merge";

export function cn(...inputs: ClassValue[]): string {
    return twMerge(clsx(inputs));
}

/**
 * Format a price in minor units (cents) to a display string.
 */
export function formatPrice(minorUnits: number): string {
    return (minorUnits / 100).toFixed(2);
}
