import { useState } from "react";
import { Head, Link, useForm } from "@inertiajs/react";
import AppLayout from "@/layouts/AppLayout";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";

/* ─── Icons ─── */

const MailIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
        <path d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z" stroke="currentColor" strokeWidth="2" />
        <path d="M6 8L10.2686 11.5571C11.2504 12.3753 12.7496 12.3753 13.7314 11.5571L18 8" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
    </svg>
);

const LockIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
        <path d="M6 10V8C6 4.68629 8.68629 2 12 2C15.3137 2 18 4.68629 18 8V10" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
        <path d="M4 14C4 11.1716 4 9.75736 4.87868 8.87868C5.75736 8 7.17157 8 10 8H14C16.8284 8 18.2426 8 19.1213 8.87868C20 9.75736 20 11.1716 20 14C20 16.8284 20 18.2426 19.1213 19.1213C18.2426 20 16.8284 20 14 20H10C7.17157 20 5.75736 20 4.87868 19.1213C4 18.2426 4 16.8284 4 14Z" stroke="currentColor" strokeWidth="2" />
        <path d="M12 13V15" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
    </svg>
);

const CheckIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none">
        <path d="M5 12L10 17L20 7" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
);

/* ─── Page ─── */

function Login() {
    const { data, setData, post, processing, errors } = useForm({
        email: "",
        password: "",
        remember: false,
    });

    function handleSubmit(e: React.FormEvent) {
        e.preventDefault();
        post("/login");
    }

    return (
        <>
            <Head title="Sign In - Paperback" />

            <div className="max-w-md mx-auto py-12 md:py-16">
                <div className="bg-card border border-border rounded-2xl p-8 md:p-10 shadow-xs">
                    {/* Header */}
                    <div className="mb-8">
                        <h2 className="text-3xl font-bold tracking-tight text-foreground font-sans">
                            Welcome Back
                        </h2>
                        <p className="text-xs text-muted-foreground mt-2">
                            Sign in to access your digital publication library
                        </p>
                    </div>

                    {/* Form */}
                    <form onSubmit={handleSubmit} className="flex flex-col gap-5">
                        {/* Email */}
                        <div className="flex flex-col gap-1.5">
                            <Label htmlFor="email">Email Address</Label>
                            <Input
                                type="email"
                                id="email"
                                value={data.email}
                                onChange={(e) => setData("email", e.target.value)}
                                required
                                autoComplete="email"
                                autoFocus
                                placeholder="you@example.com"
                                icon={<MailIcon />}
                            />
                            {errors.email && (
                                <span className="text-destructive text-xs mt-1 font-semibold">
                                    {errors.email}
                                </span>
                            )}
                        </div>

                        {/* Password */}
                        <div className="flex flex-col gap-1.5">
                            <Label htmlFor="password">Password</Label>
                            <Input
                                type="password"
                                id="password"
                                value={data.password}
                                onChange={(e) => setData("password", e.target.value)}
                                required
                                autoComplete="current-password"
                                placeholder="••••••••"
                                icon={<LockIcon />}
                            />
                            {errors.password && (
                                <span className="text-destructive text-xs mt-1 font-semibold">
                                    {errors.password}
                                </span>
                            )}
                        </div>

                        {/* Remember checkbox */}
                        <div className="flex items-center">
                            <button
                                type="button"
                                onClick={() => setData("remember", !data.remember)}
                                className={`flex h-5 w-5 shrink-0 items-center justify-center rounded-md border transition-all duration-150 ease-out cursor-pointer ${
                                    data.remember
                                        ? "bg-primary border-primary text-primary-foreground scale-95"
                                        : "bg-background border-border hover:border-muted-foreground/60"
                                }`}
                            >
                                {data.remember && <CheckIcon />}
                            </button>
                            <span
                                onClick={() => setData("remember", !data.remember)}
                                className="ml-2.5 block text-xs font-semibold text-muted-foreground/90 hover:text-foreground cursor-pointer select-none transition-colors"
                            >
                                Remember my session
                            </span>
                        </div>

                        {/* Submit */}
                        <Button
                            type="submit"
                            disabled={processing}
                            className="w-full rounded-xl"
                        >
                            Sign In
                        </Button>
                    </form>

                    {/* Footer */}
                    <div className="text-center mt-8 pt-6 border-t border-border/60">
                        <p className="text-xs text-muted-foreground">
                            New to Paperback?
                            <Link href="/register" className="font-bold text-brand hover:underline ml-1">
                                Create an account
                            </Link>
                        </p>
                    </div>
                </div>
            </div>
        </>
    );
}

Login.layout = (page: React.ReactNode) => <AppLayout>{page}</AppLayout>;

export default Login;
