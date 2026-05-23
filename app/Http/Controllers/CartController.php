<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    /**
     * Display the shopping cart page.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $categoriesList = ['Systems Design', 'Software Engineering', 'Clean Code', 'Web Architecture', 'DevOps'];
        $pastels = [
            ['bg' => 'bg-[#faf6f0]', 'text' => 'text-[#8b3a2b]', 'badge' => 'bg-[#8b3a2b]/10 text-[#8b3a2b]', 'icon' => 'text-[#8b3a2b]'],
            ['bg' => 'bg-[#f4ebe8]', 'text' => 'text-[#4a3b32]', 'badge' => 'bg-[#4a3b32]/10 text-[#4a3b32]', 'icon' => 'text-[#4a3b32]'],
            ['bg' => 'bg-[#eef3f0]', 'text' => 'text-[#2e4a3e]', 'badge' => 'bg-[#2e4a3e]/10 text-[#2e4a3e]', 'icon' => 'text-[#2e4a3e]'],
            ['bg' => 'bg-[#f0f4f8]', 'text' => 'text-[#2b4c7e]', 'badge' => 'bg-[#2b4c7e]/10 text-[#2b4c7e]', 'icon' => 'text-[#2b4c7e]'],
            ['bg' => 'bg-[#f9f3eb]', 'text' => 'text-[#6e4b1f]', 'badge' => 'bg-[#6e4b1f]/10 text-[#6e4b1f]', 'icon' => 'text-[#6e4b1f]'],
        ];

        $cartItems = $user->cartItems()->with('book')->get()->map(function ($cartItem) use ($categoriesList, $pastels) {
            $book = $cartItem->book;
            $crc = crc32((string) $book->id);

            return [
                'id' => $cartItem->id,
                'book' => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'slug' => $book->slug,
                    'description' => $book->description,
                    'price' => $book->price,
                    'cover_image_path' => $book->cover_image_path,
                    'cover_image_url' => $book->cover_image_path ? Storage::disk('public')->url($book->cover_image_path) : null,
                    'category' => $categoriesList[$crc % count($categoriesList)],
                    'pastel' => $pastels[$crc % count($pastels)],
                ],
            ];
        })->all();

        $purchasedBookIds = OrderItem::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id)->where('status', 'completed');
        })->pluck('book_id')->unique()->values()->toArray();

        return Inertia::render('cart', [
            'cartItems' => $cartItems,
            'purchasedBookIds' => $purchasedBookIds,
        ]);
    }

    /**
     * Add a book to the authenticated user's cart.
     */
    public function store(Request $request, Book $book): RedirectResponse
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $cart->items()->firstOrCreate([
            'book_id' => $book->id,
        ]);

        return back();
    }

    /**
     * Remove a book from the authenticated user's cart.
     */
    public function destroy(Request $request, Book $book): RedirectResponse
    {
        $request->user()->cart?->items()->where('book_id', $book->id)->delete();

        return back();
    }

    /**
     * Clear all items from the authenticated user's cart.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->user()->cart?->items()->delete();

        return back();
    }
}
