<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartCheckoutController extends Controller
{
    /**
     * Handle the multi-item cart checkout.
     */
    public function __invoke(Request $request): RedirectResponse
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
            $totalAmountMinorUnits = 0;
            $purchaseIds = [];

            foreach ($booksToPurchase as $book) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $book->title,
                            'description' => $book->description ?? 'Premium Digital Ebook download',
                        ],
                        'unit_amount' => $book->price_minor_units,
                    ],
                    'quantity' => 1,
                ];
                $totalAmountMinorUnits += $book->price_minor_units;
                $purchaseIds[] = $book->id;
            }

            // 4. Initiate checkout session using Laravel Cashier
            $checkout = $user->checkout($lineItems, [
                'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cart'),
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'book_ids' => implode(',', $purchaseIds),
                ],
            ]);

            // 5. Pre-create the pending Order in database
            $order = Order::create([
                'user_id' => $user->id,
                'stripe_checkout_session_id' => $checkout->id,
                'amount_minor_units' => $totalAmountMinorUnits,
                'status' => 'pending',
            ]);

            // 6. Create OrderItems for each book
            foreach ($booksToPurchase as $book) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'price_minor_units' => $book->price_minor_units,
                ]);
            }

            // 7. Clear the cart after successful checkout initiation
            $user->cartItems()->delete();

            // 8. Redirect to Stripe's hosted checkout page
            return redirect()->away($checkout->url);

        } catch (\Exception $e) {
            Log::error('Stripe Cart checkout exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'A critical error occurred while processing your checkout. Please try again.');
        }
    }
}
