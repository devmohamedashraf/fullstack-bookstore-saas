import * as React from "react";
import { cn } from "@/lib/utils";

export interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
    icon?: React.ReactNode;
}

const Input = React.forwardRef<HTMLInputElement, InputProps>(
    ({ className, type, icon, ...props }, ref) => {
        if (icon) {
            return (
                <div className="relative flex items-center">
                    <span className="absolute left-4 text-muted-foreground/60">
                        {icon}
                    </span>
                    <input
                        type={type}
                        className={cn(
                            "w-full rounded-xl border border-border bg-background pl-11 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 transition-all focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border",
                            className,
                        )}
                        ref={ref}
                        {...props}
                    />
                </div>
            );
        }

        return (
            <input
                type={type}
                className={cn(
                    "w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 transition-all focus:border-foreground/30 focus:outline-none focus:ring-1 focus:ring-border",
                    className,
                )}
                ref={ref}
                {...props}
            />
        );
    },
);
Input.displayName = "Input";

export { Input };
