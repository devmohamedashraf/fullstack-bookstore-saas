import { useTheme } from "next-themes";
import { Toaster as Sonner, type ToasterProps } from "sonner";
import { HugeiconsIcon } from "@hugeicons/react";
import {
    CheckmarkCircle02Icon,
    InformationCircleIcon,
    Alert02Icon,
    MultiplicationSignCircleIcon,
    Loading03Icon,
} from "@hugeicons/core-free-icons";

const Toaster = ({ ...props }: ToasterProps) => {
    // Safely extract theme in case next-themes Provider is not wrapping the tree
    const context = useTheme();
    const theme = (context?.theme || "system") as ToasterProps["theme"];

    return (
        <Sonner
            theme={theme}
            className="toaster group"
            icons={{
                success: (
                    <HugeiconsIcon
                        icon={CheckmarkCircle02Icon}
                        strokeWidth={2}
                        className="size-4 text-emerald-500 shrink-0"
                    />
                ),
                info: (
                    <HugeiconsIcon
                        icon={InformationCircleIcon}
                        strokeWidth={2}
                        className="size-4 text-sky-500 shrink-0"
                    />
                ),
                warning: (
                    <HugeiconsIcon
                        icon={Alert02Icon}
                        strokeWidth={2}
                        className="size-4 text-amber-500 shrink-0"
                    />
                ),
                error: (
                    <HugeiconsIcon
                        icon={MultiplicationSignCircleIcon}
                        strokeWidth={2}
                        className="size-4 text-red-500 shrink-0"
                    />
                ),
                loading: (
                    <HugeiconsIcon
                        icon={Loading03Icon}
                        strokeWidth={2}
                        className="size-4 animate-spin text-primary shrink-0"
                    />
                ),
            }}
            toastOptions={{
                classNames: {
                    toast:
                        "group toast group-[.toaster]:bg-card group-[.toaster]:text-card-foreground group-[.toaster]:border-border group-[.toaster]:shadow-lg group-[.toaster]:rounded-xl group-[.toaster]:border group-[.toaster]:p-4 group-[.toaster]:flex group-[.toaster]:gap-3 group-[.toaster]:items-center group-[.toaster]:w-full",
                    title: "group-[.toast]:text-sm group-[.toast]:font-semibold group-[.toast]:text-foreground",
                    description: "group-[.toast]:text-muted-foreground group-[.toast]:text-xs",
                    actionButton:
                        "group-[.toast]:bg-primary group-[.toast]:text-primary-foreground group-[.toast]:font-medium group-[.toast]:rounded-lg",
                    cancelButton:
                        "group-[.toast]:bg-muted group-[.toast]:text-muted-foreground group-[.toast]:font-medium group-[.toast]:rounded-lg",
                },
            }}
            {...props}
        />
    );
};

export { Toaster };
