import { useState } from "react";
import { Head, Link, useForm } from "@inertiajs/react";
import { Button } from "@/components/ui/button";
import { cn } from "@/lib/utils";
import { HugeiconsIcon } from "@hugeicons/react";
import { ViewIcon, ViewOffIcon, Tick02Icon, Loading03Icon } from "@hugeicons/core-free-icons";

/* ─── Page ─── */

function Login() {
    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        email: "",
        password: "",
        remember: false,
    });

    function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        post("/login");
    }

    return (
        <>
            <Head title="Sign In - Paperback" />

            <div className="min-h-screen flex">
                {/* Left: Brand Panel */}
                <div className="hidden lg:flex lg:w-[45%] xl:w-[50%] bg-secondary text-secondary-foreground relative overflow-hidden">
                    {/* Subtle dot pattern */}
                    <div
                        className="absolute inset-0 opacity-[0.04]"
                        style={{
                            backgroundImage: "radial-gradient(circle, currentColor 1px, transparent 1px)",
                            backgroundSize: "32px 32px",
                        }}
                    />

                    {/* Warm accent glow */}
                    <div className="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-primary/10 blur-[120px]" />
                    <div className="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-primary/5 blur-[100px]" />

                    {/* Content */}
                    <div className="relative z-10 flex flex-col justify-between p-12 xl:p-16 w-full">
                        {/* Logo */}
                        <Link href="/" className="inline-flex items-center gap-2.5 w-fit">
                            <img src="/logo.svg" alt="Paperback" className="h-6 w-auto brightness-0 invert" />
                        </Link>

                        {/* Main copy */}
                        <div className="my-auto max-w-md">
                            <blockquote className="space-y-6">
                                <p className="text-[clamp(1.75rem,3vw,2.5rem)] font-semibold leading-[1.15] tracking-tight">
                                    &ldquo;The best engineers I know have a shelf of books that changed how they think.&rdquo;
                                </p>
                                <footer className="flex items-center gap-3">
                                    <div className="h-px w-8 bg-secondary-foreground/30" />
                                    <cite className="not-italic text-sm text-secondary-foreground/60 font-medium">
                                        Paperback — curated since 2024
                                    </cite>
                                </footer>
                            </blockquote>
                        </div>

                        {/* Bottom stats */}
                        <div className="flex items-center gap-8 text-xs text-secondary-foreground/40">
                            <div>
                                <span className="block text-lg font-bold text-secondary-foreground/70 tabular-nums">2,400+</span>
                                Engineers reading
                            </div>
                            <div className="h-8 w-px bg-secondary-foreground/10" />
                            <div>
                                <span className="block text-lg font-bold text-secondary-foreground/70 tabular-nums">150+</span>
                                Publications
                            </div>
                            <div className="h-8 w-px bg-secondary-foreground/10" />
                            <div>
                                <span className="block text-lg font-bold text-secondary-foreground/70 tabular-nums">4.9</span>
                                Avg rating
                            </div>
                        </div>
                    </div>
                </div>

                {/* Right: Form Panel */}
                <div className="flex-1 flex flex-col bg-background">
                    {/* Mobile header */}
                    <div className="flex items-center justify-between p-6 lg:hidden">
                        <Link href="/">
                            <img src="/logo.svg" alt="Paperback" className="h-6 w-auto" />
                        </Link>
                        <Link href="/register" className="text-xs font-semibold text-primary hover:underline">
                            Create account
                        </Link>
                    </div>

                    {/* Desktop top-right link */}
                    <div className="hidden lg:flex items-center justify-end p-8">
                        <p className="text-sm text-muted-foreground">
                            Don&apos;t have an account?{" "}
                            <Link href="/register" className="font-semibold text-foreground hover:text-primary transition-colors">
                                Sign up
                            </Link>
                        </p>
                    </div>

                    {/* Form — vertically centered */}
                    <div className="flex-1 flex items-center justify-center px-6 pb-12 lg:pb-0">
                        <div className="w-full max-w-sm">
                            <h1 className="text-2xl font-semibold tracking-tight text-foreground">
                                Sign in
                            </h1>
                            <p className="mt-2 text-sm text-muted-foreground">
                                Enter your credentials to continue
                            </p>

                            <form onSubmit={handleSubmit} className="mt-8 flex flex-col gap-5">
                                {/* Email */}
                                <div>
                                    <label htmlFor="login-email" className="block text-[13px] font-medium text-foreground mb-1.5">
                                        Email
                                    </label>
                                    <input
                                        type="email"
                                        id="login-email"
                                        value={data.email}
                                        onChange={(e) => setData("email", e.target.value)}
                                        required
                                        autoComplete="email"
                                        autoFocus
                                        placeholder="you@example.com"
                                        className={cn(
                                            "h-10 w-full rounded-lg border bg-card px-3 text-sm text-foreground transition-all duration-150",
                                            "placeholder:text-muted-foreground/40 focus:outline-none focus:ring-2 focus:ring-foreground/10 focus:border-foreground/25",
                                            errors.email ? "border-destructive focus:ring-destructive/20" : "border-border"
                                        )}
                                    />
                                    {errors.email && (
                                        <p className="mt-1.5 text-xs text-destructive font-medium">{errors.email}</p>
                                    )}
                                </div>

                                {/* Password */}
                                <div>
                                    <label htmlFor="login-password" className="block text-[13px] font-medium text-foreground mb-1.5">
                                        Password
                                    </label>
                                    <div className="relative">
                                        <input
                                            type={showPassword ? "text" : "password"}
                                            id="login-password"
                                            value={data.password}
                                            onChange={(e) => setData("password", e.target.value)}
                                            required
                                            autoComplete="current-password"
                                            placeholder="••••••••"
                                            className={cn(
                                                "h-10 w-full rounded-lg border bg-card pl-3 pr-10 text-sm text-foreground transition-all duration-150",
                                                "placeholder:text-muted-foreground/40 focus:outline-none focus:ring-2 focus:ring-foreground/10 focus:border-foreground/25",
                                                errors.password ? "border-destructive focus:ring-destructive/20" : "border-border"
                                            )}
                                        />
                                        <button
                                            type="button"
                                            onClick={() => setShowPassword(!showPassword)}
                                            className="absolute right-0 top-0 h-10 w-10 flex items-center justify-center text-muted-foreground/50 hover:text-muted-foreground transition-colors cursor-pointer"
                                            tabIndex={-1}
                                        >
                                            {showPassword ? (
                                                <HugeiconsIcon icon={ViewOffIcon} size={16} strokeWidth={1.5} />
                                            ) : (
                                                <HugeiconsIcon icon={ViewIcon} size={16} strokeWidth={1.5} />
                                            )}
                                        </button>
                                    </div>
                                    {errors.password && (
                                        <p className="mt-1.5 text-xs text-destructive font-medium">{errors.password}</p>
                                    )}
                                </div>

                                {/* Remember */}
                                <div className="flex items-center">
                                    <button
                                        type="button"
                                        onClick={() => setData("remember", !data.remember)}
                                        className={cn(
                                            "flex h-4 w-4 shrink-0 items-center justify-center rounded border transition-all duration-150 cursor-pointer",
                                            data.remember
                                                ? "bg-foreground border-foreground text-background"
                                                : "bg-card border-border hover:border-muted-foreground/50"
                                        )}
                                    >
                                        {data.remember && (
                                            <HugeiconsIcon icon={Tick02Icon} size={11} strokeWidth={3} />
                                        )}
                                    </button>
                                    <span
                                        onClick={() => setData("remember", !data.remember)}
                                        className="ml-2 text-[13px] text-muted-foreground hover:text-foreground cursor-pointer select-none transition-colors"
                                    >
                                        Remember me
                                    </span>
                                </div>

                                {/* Submit */}
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    className="w-full rounded-lg h-10"
                                    variant="secondary"
                                >
                                    {processing ? (
                                        <span className="flex items-center gap-2">
                                            <HugeiconsIcon
                                                icon={Loading03Icon}
                                                size={14}
                                                strokeWidth={2}
                                                className="animate-spin text-current shrink-0"
                                            />
                                            Signing in…
                                        </span>
                                    ) : (
                                        "Continue"
                                    )}
                                </Button>
                            </form>

                            {/* Mobile footer */}
                            <p className="mt-8 text-center text-sm text-muted-foreground lg:hidden">
                                Don&apos;t have an account?{" "}
                                <Link href="/register" className="font-semibold text-foreground hover:text-primary transition-colors">
                                    Sign up
                                </Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

// No AppLayout — standalone full-screen auth page
export default Login;
