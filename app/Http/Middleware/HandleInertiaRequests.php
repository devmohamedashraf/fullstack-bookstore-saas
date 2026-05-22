<?php

namespace App\Http\Middleware;

use App\Models\Book;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'initials' => strtoupper(substr($user->name, 0, 2)),
                    'is_admin' => $user->isAdmin(),
                ] : null,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
            ],
            'csrfToken' => csrf_token(),
            'cartCount' => $user ? $user->cartItems()->count() : 0,
            'books' => Book::all()->map(fn (Book $b) => [
                'id' => $b->id,
                'title' => $b->title,
                'author' => $b->author,
                'slug' => $b->slug,
                'description' => $b->description,
                'price_minor_units' => $b->price_minor_units,
                'cover_image_path' => $b->cover_image_path,
                'cover_image_url' => $b->cover_image_path ? \Storage::disk('public')->url($b->cover_image_path) : null,
            ])->all(),
        ];
    }
}
