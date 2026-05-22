import { useForm, usePage, Head } from "@inertiajs/react";
import AppLayout from "@/layouts/app-layout";
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";
import { Separator } from "@/components/ui/separator";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { HugeiconsIcon } from "@hugeicons/react";
import { UserIcon as HugeUserIcon, ShoppingBag01Icon } from "@hugeicons/core-free-icons";
import { Link } from "@inertiajs/react";
import type { SharedProps, User } from "@/types";

interface ProfileProps {
    user: User;
}

export default function Profile({ user }: ProfileProps) {
    const { flash } = usePage<SharedProps>().props;

    const { data, setData, put, processing, errors, recentlySuccessful } = useForm({
        name: user.name,
        email: user.email,
    });

    function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        put("/account");
    }

    return (
        <AppLayout>
            <Head title="Account — Profile" />

            <div className="max-w-6xl mx-auto">
                {/* Page header */}
                <div className="mb-8">
                    <h1 className="text-2xl font-bold text-foreground tracking-tight">Account</h1>
                    <p className="text-sm text-muted-foreground mt-1">
                        Manage your profile and view your orders.
                    </p>
                </div>

                <div className="flex flex-col md:flex-row gap-8">
                    {/* Sidebar Navigation */}
                    <nav className="md:w-56 shrink-0">
                        <div className="flex items-center gap-3 mb-6">
                            <Avatar className="size-10">
                                <AvatarFallback className="bg-primary/10 text-primary text-sm font-bold">
                                    {user.initials}
                                </AvatarFallback>
                            </Avatar>
                            <div className="min-w-0">
                                <p className="text-sm font-semibold text-foreground truncate">{user.name}</p>
                                <p className="text-xs text-muted-foreground truncate">{user.email}</p>
                            </div>
                        </div>
                        <div className="space-y-1">
                            <Link
                                href="/account"
                                className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium bg-muted text-foreground"
                            >
                                <HugeiconsIcon icon={HugeUserIcon} size={14} strokeWidth={1.5} />
                                Profile
                            </Link>
                            <Link
                                href="/account/orders"
                                className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-muted-foreground hover:text-foreground hover:bg-muted/60 transition-colors"
                            >
                                <HugeiconsIcon icon={ShoppingBag01Icon} size={14} strokeWidth={1.5} />
                                Orders
                            </Link>
                        </div>
                    </nav>

                    {/* Main Content */}
                    <div className="flex-1 min-w-0">
                        <Card>
                            <CardHeader>
                                <CardTitle>Profile Information</CardTitle>
                                <CardDescription>
                                    Update your name and email address.
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <form id="profile-form" onSubmit={handleSubmit} className="space-y-5">
                                    <div className="space-y-2">
                                        <Label htmlFor="name">Name</Label>
                                        <Input
                                            id="name"
                                            type="text"
                                            value={data.name}
                                            onChange={(e) => setData("name", e.target.value)}
                                            placeholder="Your full name"
                                        />
                                        {errors.name && (
                                            <p className="text-xs text-destructive">{errors.name}</p>
                                        )}
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="email">Email</Label>
                                        <Input
                                            id="email"
                                            type="email"
                                            value={data.email}
                                            onChange={(e) => setData("email", e.target.value)}
                                            placeholder="your@email.com"
                                        />
                                        {errors.email && (
                                            <p className="text-xs text-destructive">{errors.email}</p>
                                        )}
                                    </div>
                                </form>
                            </CardContent>
                            <Separator />
                            <CardFooter className="justify-between pt-6">
                                <p className="text-xs text-muted-foreground">
                                    {recentlySuccessful && (
                                        <span className="text-emerald-600 font-medium">Changes saved.</span>
                                    )}
                                </p>
                                <Button
                                    type="submit"
                                    form="profile-form"
                                    disabled={processing}
                                    variant="secondary"
                                >
                                    {processing ? "Saving..." : "Save Changes"}
                                </Button>
                            </CardFooter>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
