import * as React from "react";
import { cva, type VariantProps } from "class-variance-authority";
import { cn } from "@/lib/utils";

const badgeVariants = cva(
    "inline-flex items-center rounded-full font-semibold transition-colors",
    {
        variants: {
            variant: {
                default: "bg-muted text-foreground",
                brand: "bg-brand/10 text-brand",
                success: "bg-emerald-500/10 text-emerald-700 border border-emerald-500/20",
                destructive: "bg-destructive/10 text-destructive",
                outline: "border border-border text-muted-foreground",
                category: "border border-border bg-card text-muted-foreground",
                "category-active": "border-foreground bg-foreground text-background font-semibold",
                owned: "bg-emerald-600 text-white font-bold tracking-widest shadow-md",
            },
            size: {
                default: "px-2.5 py-0.5 text-xs",
                sm: "px-2 py-0.5 text-[10px]",
                xs: "px-2 py-0.5 text-[8px]",
                pill: "px-4 py-1.5 text-xs",
            },
        },
        defaultVariants: {
            variant: "default",
            size: "default",
        },
    },
);

export interface BadgeProps
    extends React.HTMLAttributes<HTMLDivElement>,
        VariantProps<typeof badgeVariants> {}

function Badge({ className, variant, size, ...props }: BadgeProps) {
    return (
        <div
            className={cn(badgeVariants({ variant, size }), className)}
            {...props}
        />
    );
}

export { Badge, badgeVariants };
