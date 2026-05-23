<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;

class OrderFulfillmentService
{
    /**
     * Fulfill a Stripe checkout session.
     */
    public function fulfillSession(array|object $session): Order
    {
        $sessionId = $session instanceof Session ? $session->id : $session['id'];
        $metadata = $session instanceof Session ? $session->metadata->toArray() : ($session['metadata'] ?? []);

        $userId = isset($metadata['user_id']) ? (string) $metadata['user_id'] : null;
        $bookId = $metadata['book_id'] ?? null;
        $cartId = $metadata['cart_id'] ?? null;
        $paymentIntentId = $session instanceof Session ? $session->payment_intent : ($session['payment_intent'] ?? null);
        $amountTotal = $session instanceof Session ? $session->amount_total : ($session['amount_total'] ?? 0);

        return DB::transaction(function () use ($sessionId, $paymentIntentId, $userId, $bookId, $cartId) {
            // Prevent duplicate fulfillment
            $order = Order::where('stripe_checkout_session_id', $sessionId)->first();
            if ($order && $order->status === 'completed') {
                return $order;
            }

            $bookIds = [];
            $cart = null;

            if ($cartId) {
                $cart = Cart::with('items.book')->find($cartId);
                if ($cart) {
                    $bookIds = $cart->items->pluck('book_id')->toArray();
                }
            } elseif ($bookId) {
                $bookIds = [$bookId];
            }

            if ($order) {
                $order->update([
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $paymentIntentId,
                ]);
            } else {
                $order = Order::create([
                    'user_id' => $userId,
                    'stripe_checkout_session_id' => $sessionId,
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $paymentIntentId,
                ]);
            }

            if ($order->items()->count() === 0) {
                foreach ($bookIds as $id) {
                    $book = Book::find($id);
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $id,
                        'price_at_purchase' => $book ? $book->price : 0.00,
                    ]);
                }
            }

            // Remove the purchased books from the user's cart
            if ($userId) {
                $user = User::find($userId);
                if ($user && $user->cart) {
                    $user->cart->items()->whereIn('book_id', $bookIds)->delete();
                }
            }

            Log::info('Order successfully fulfilled', [
                'order_id' => $order->id,
                'user_id' => $userId,
                'book_ids' => $bookIds,
            ]);

            return $order;
        });
    }
}
