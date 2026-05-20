import { Head, Link, useForm } from "@inertiajs/react";
import AppLayout from "@/layouts/AppLayout";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";

/* ─── Icons ─── */

const UserIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
        <path d="M12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2Z" stroke="currentColor" strokeWidth="2" />
        <path d="M4.271 18.3457C4.271 18.3457 6.50002 15.5 12 15.5C17.5 15.5 19.7291 18.3457 19.7291 18.3457" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
        <path d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z" stroke="currentColor" strokeWidth="2" />
    </svg>
);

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

/* ─── Page ─── */

function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
    });

    function handleSubmit(e: React.FormEvent) {
        e.preventDefault();
        post("/register");
    }

    return (
        <>
            <Head title="Create Account - Paperback" />

            <div className="max-w-md mx-auto py-12 md:py-16">
                <div className="bg-card border border-border rounded-2xl p-8 md:p-10 shadow-xs">
                    {/* Header */}
                    <div className="mb-8">
                        <h2 className="text-3xl font-bold tracking-tight text-foreground font-sans">
                            Create Account
                        </h2>
                        <p className="text-xs text-muted-foreground mt-2">
                            Start building your premium developer manual library
                        </p>
                    </div>

                    {/* Form */}
                    <form onSubmit={handleSubmit} className="flex flex-col gap-5">
                        {/* Name */}
                        <div className="flex flex-col gap-1.5">
                            <Label htmlFor="name">Full Name</Label>
                            <Input
                                type="text"
                                id="name"
                                value={data.name}
                                onChange={(e) => setData("name", e.target.value)}
                                required
                                autoComplete="name"
                                autoFocus
                                placeholder="Jane Doe"
                                icon={<UserIcon />}
                            />
                            {errors.name && (
                                <span className="text-destructive text-xs mt-1 font-semibold">
                                    {errors.name}
                                </span>
                            )}
                        </div>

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
                                placeholder="jane@example.com"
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
                                autoComplete="new-password"
                                placeholder="••••••••"
                                icon={<LockIcon />}
                            />
                            {errors.password && (
                                <span className="text-destructive text-xs mt-1 font-semibold">
                                    {errors.password}
                                </span>
                            )}
                        </div>

                        {/* Confirm Password */}
                        <div className="flex flex-col gap-1.5">
                            <Label htmlFor="password-confirm">Confirm Password</Label>
                            <Input
                                type="password"
                                id="password-confirm"
                                value={data.password_confirmation}
                                onChange={(e) => setData("password_confirmation", e.target.value)}
                                required
                                autoComplete="new-password"
                                placeholder="••••••••"
                                icon={<LockIcon />}
                            />
                        </div>

                        {/* Submit */}
                        <Button
                            type="submit"
                            disabled={processing}
                            className="w-full rounded-xl mt-2"
                        >
                            Register
                        </Button>
                    </form>

                    {/* Footer */}
                    <div className="text-center mt-8 pt-6 border-t border-border/60">
                        <p className="text-xs text-muted-foreground">
                            Already registered?
                            <Link href="/login" className="font-bold text-brand hover:underline ml-1">
                                Sign in here
                            </Link>
                        </p>
                    </div>
                </div>
            </div>
        </>
    );
}

Register.layout = (page: React.ReactNode) => <AppLayout>{page}</AppLayout>;

export default Register;
