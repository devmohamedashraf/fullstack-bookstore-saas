import * as React from "react";
import { Slot } from "@radix-ui/react-slot";
import { cva, type VariantProps } from "class-variance-authority";
import { cn } from "@/lib/utils";

const buttonVariants = cva(
    "inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-semibold transition-all duration-150 ease-out active:scale-[0.97] cursor-pointer disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0",
    {
        variants: {
            variant: {
                default:
                    "bg-primary text-primary-foreground hover:bg-primary/90 shadow-sm border-none",
                destructive:
                    "bg-destructive text-white hover:bg-destructive/90 shadow-sm border-none",
                outline:
                    "border border-border bg-card text-foreground hover:bg-muted hover:text-foreground",
                secondary:
                    "bg-secondary text-secondary-foreground hover:bg-secondary/80 border-none",
                ghost: "hover:bg-muted hover:text-foreground border-none bg-transparent",
                link: "text-brand underline-offset-4 hover:underline border-none bg-transparent",
                brand: "bg-brand text-brand-foreground hover:bg-brand/90 shadow-sm border-none",
                success:
                    "bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm border-none",
            },
            size: {
                default: "h-11 px-6 rounded-full",
                sm: "h-8 px-3.5 text-xs rounded-full",
                lg: "h-12 px-8 rounded-full",
                icon: "h-11 w-11 rounded-full",
                "icon-sm": "h-9 w-9 rounded-full",
                "icon-xs": "h-8 w-8 rounded-full",
            },
        },
        defaultVariants: {
            variant: "default",
            size: "default",
        },
    },
);

export interface ButtonProps
    extends React.ButtonHTMLAttributes<HTMLButtonElement>,
        VariantProps<typeof buttonVariants> {
    asChild?: boolean;
}

const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
    ({ className, variant, size, asChild = false, ...props }, ref) => {
        const Comp = asChild ? Slot : "button";
        return (
            <Comp
                className={cn(buttonVariants({ variant, size, className }))}
                ref={ref}
                {...props}
            />
        );
    },
);
Button.displayName = "Button";

export { Button, buttonVariants };
