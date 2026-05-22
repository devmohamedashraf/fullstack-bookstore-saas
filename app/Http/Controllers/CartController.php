<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    /**
     * Display the shopping cart page.
     */
    public function __invoke(Request $request): Response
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
                'quantity' => $cartItem->quantity,
                'book' => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'slug' => $book->slug,
                    'description' => $book->description,
                    'price_minor_units' => $book->price_minor_units,
                    'cover_image_path' => $book->cover_image_path,
                    'cover_image_url' => $book->cover_image_path ? Storage::disk('public')->url($book->cover_image_path) : null,
                    'category' => $categoriesList[$crc % count($categoriesList)],
                    'pastel' => $pastels[$crc % count($pastels)],
                ],
            ];
        })->all();

        $purchasedBookIds = $user->purchasedBooks()->pluck('book_id')->toArray();

        return Inertia::render('cart', [
            'cartItems' => $cartItems,
            'purchasedBookIds' => $purchasedBookIds,
        ]);
    }
}
