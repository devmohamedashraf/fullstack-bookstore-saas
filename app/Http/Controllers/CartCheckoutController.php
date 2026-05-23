<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CartCheckoutController extends Controller
{
    /**
     * Handle the multi-item cart checkout.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // 1. Load cart items from database
        $cartItems = $user->cartItems()->with('book')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        // 2. Filter out already purchased books
        $booksToPurchase = $cartItems->filter(function ($cartItem) use ($user) {
            return ! $user->hasPurchased($cartItem->book);
        })->map->book;

        if ($booksToPurchase->isEmpty()) {
            return redirect()->route('library')->with('info', 'You already own all books in your cart! Enjoy reading them from your library.');
        }

        try {
            // 3. Construct Stripe line items
            $lineItems = [];
            $purchaseIds = [];

            foreach ($booksToPurchase as $book) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $book->title,
                            'images' => $book->cover_image_path
                                ? [url(\Storage::disk('public')->url($book->cover_image_path))]
                                : [],
                        ],
                        'unit_amount' => (int) round($book->price * 100),
                    ],
                    'quantity' => 1,
                ];
                $purchaseIds[] = $book->id;
            }

            // 4. Initiate checkout session using Laravel Cashier
            $checkout = $user->checkout($lineItems, [
                'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cart'),
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'cart_id' => (string) $user->cart->id,
                ],
            ]);

            // 5. Redirect to Stripe's hosted checkout page (Inertia friendly)
            return Inertia::location($checkout->url);

        } catch (\Exception $e) {
            Log::error('Stripe Cart checkout exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'A critical error occurred while processing your checkout. Please try again.');
        }
    }
}
