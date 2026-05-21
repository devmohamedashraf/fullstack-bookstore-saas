import * as React from "react";
import { usePage } from "@inertiajs/react";
import type { SharedProps } from "@/types";
import { TickIcon, AlertCircleIcon, InfoIcon } from "@/components/icons";

export default function FlashMessages() {
    const { flash } = usePage<SharedProps>().props;

    if (!flash) {
        return null;
    }

    return (
        <>
            {flash.success && (
                <div className="mb-8 p-4 border border-emerald-600/30 bg-emerald-500/10 text-emerald-800 rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <TickIcon />
                    <span className="font-medium">{flash.success}</span>
                </div>
            )}
            {flash.error && (
                <div className="mb-8 p-4 border border-red-600/30 bg-red-500/10 text-red-800 rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <span className="text-red-600">
                        <AlertCircleIcon />
                    </span>
                    <span className="font-medium">{flash.error}</span>
                </div>
            )}
            {flash.info && (
                <div className="mb-8 p-4 border border-border bg-muted text-muted-foreground rounded-xl text-sm flex items-center gap-3 animate-in fade-in duration-200">
                    <InfoIcon />
                    <span className="font-medium">{flash.info}</span>
                </div>
            )}
        </>
    );
}
