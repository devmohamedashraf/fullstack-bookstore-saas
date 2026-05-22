<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    /**
     * Add a book to the authenticated user's cart.
     */
    public function store(Request $request, Book $book): RedirectResponse
    {
        $request->user()->cartItems()->firstOrCreate(
            ['book_id' => $book->id],
            ['quantity' => 1]
        );

        return back();
    }

    /**
     * Remove a book from the authenticated user's cart.
     */
    public function destroy(Request $request, Book $book): RedirectResponse
    {
        $request->user()->cartItems()->where('book_id', $book->id)->delete();

        return back();
    }

    /**
     * Clear all items from the authenticated user's cart.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->user()->cartItems()->delete();

        return back();
    }
}
