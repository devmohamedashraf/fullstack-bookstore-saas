import * as React from "react";
import { usePage } from "@inertiajs/react";
import type { SharedProps } from "@/types";
import { HugeiconsIcon } from "@hugeicons/react";
import { Tick02Icon, AlertCircleIcon, InformationCircleIcon } from "@hugeicons/core-free-icons";

export default function FlashMessages() {
    const { flash } = usePage<SharedProps>().props;

    if (!flash) {
        return null;
    }

    return (
        <>
            {flash.success && (
                <div className="mb-8 p-4 border border-emerald-600/30 bg-emerald-500/10 text-emerald-800 rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <HugeiconsIcon icon={Tick02Icon} size={16} strokeWidth={1.5} className="text-emerald-600 shrink-0" />
                    <span className="font-medium">{flash.success}</span>
                </div>
            )}
            {flash.error && (
                <div className="mb-8 p-4 border border-red-600/30 bg-red-500/10 text-red-800 rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <span className="text-red-600">
                        <HugeiconsIcon icon={AlertCircleIcon} size={16} strokeWidth={1.5} className="shrink-0" />
                    </span>
                    <span className="font-medium">{flash.error}</span>
                </div>
            )}
            {flash.info && (
                <div className="mb-8 p-4 border border-border bg-muted text-muted-foreground rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <HugeiconsIcon icon={InformationCircleIcon} size={16} strokeWidth={1.5} className="text-muted-foreground shrink-0" />
                    <span className="font-medium">{flash.info}</span>
                </div>
            )}
        </>
    );
}
