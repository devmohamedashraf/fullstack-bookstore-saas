<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PurchasedBook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    /**
     * Handle incoming Stripe webhook events.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signatureHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        // 1. Verify Stripe Webhook Signature manually (no Stripe SDK needed)
        if (! $signatureHeader || ! $webhookSecret) {
            Log::warning('Stripe Webhook Signature verification skipped: header or secret missing');

            return response()->json(['error' => 'Invalid configuration'], 400);
        }

        // Parse signature header components
        $parts = explode(',', $signatureHeader);
        $timestamp = null;
        $v1Signature = null;

        foreach ($parts as $part) {
            $subParts = explode('=', $part, 2);
            if (count($subParts) === 2) {
                $key = trim($subParts[0]);
                $val = trim($subParts[1]);

                if ($key === 't') {
                    $timestamp = $val;
                } elseif ($key === 'v1') {
                    $v1Signature = $val;
                }
            }
        }

        if (! $timestamp || ! $v1Signature) {
            Log::warning('Stripe Webhook signature format invalid');

            return response()->json(['error' => 'Invalid signature format'], 400);
        }

        // Validate timestamp to prevent replay attacks (max 5 minutes age)
        if (abs(time() - (int) $timestamp) > 300) {
            Log::warning('Stripe Webhook signature expired');

            return response()->json(['error' => 'Signature expired'], 400);
        }

        // Verify hash matches
        $signedPayload = sprintf('%s.%s', $timestamp, $payload);
        $expectedSignature = hash_hmac('sha256', $signedPayload, $webhookSecret);

        if (! hash_equals($expectedSignature, $v1Signature)) {
            Log::warning('Stripe Webhook signature mismatch');

            return response()->json(['error' => 'Signature mismatch'], 400);
        }

        // 2. Process Webhook Event
        $event = json_decode($payload, true);
        if (! $event || ! isset($event['type'])) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        Log::info('Stripe Webhook received', ['type' => $event['type']]);

        if ($event['type'] === 'checkout.session.completed') {
            $session = $event['data']['object'];

            $userId = isset($session['metadata']['user_id']) ? (int) $session['metadata']['user_id'] : null;
            $bookId = $session['metadata']['book_id'] ?? null;
            $bookIdsString = $session['metadata']['book_ids'] ?? null;
            $sessionId = $session['id'];
            $paymentIntentId = $session['payment_intent'] ?? null;

            if (! $userId || (! $bookId && ! $bookIdsString)) {
                Log::error('Stripe Webhook checkout.session.completed lacks user_id, book_id, or book_ids metadata', [
                    'session_id' => $sessionId,
                ]);

                return response()->json(['error' => 'Missing metadata'], 400);
            }

            // Parse book IDs list
            $bookIds = [];
            if ($bookIdsString) {
                $bookIds = explode(',', $bookIdsString);
            } elseif ($bookId) {
                $bookIds = [$bookId];
            }

            try {
                DB::transaction(function () use ($sessionId, $paymentIntentId, $userId, $bookIds, $session) {
                    // Update or create Order
                    $order = Order::where('stripe_checkout_session_id', $sessionId)->first();

                    if (! $order) {
                        Log::info('Order not found for session, creating dynamically from webhook', [
                            'session_id' => $sessionId,
                        ]);

                        $order = Order::create([
                            'user_id' => $userId,
                            'stripe_checkout_session_id' => $sessionId,
                            'amount_minor_units' => (int) ($session['amount_total'] ?? 0),
                            'status' => 'completed',
                            'stripe_payment_intent_id' => $paymentIntentId,
                        ]);

                        foreach ($bookIds as $id) {
                            $book = Book::find($id);
                            OrderItem::create([
                                'order_id' => $order->id,
                                'book_id' => $id,
                                'price_minor_units' => $book ? $book->price_minor_units : 0,
                            ]);
                        }
                    } else {
                        $order->update([
                            'status' => 'completed',
                            'stripe_payment_intent_id' => $paymentIntentId,
                        ]);
                    }

                    // Fulfill entitlements
                    foreach ($bookIds as $id) {
                        PurchasedBook::firstOrCreate([
                            'user_id' => $userId,
                            'book_id' => $id,
                        ], [
                            'unlocked_at' => now(),
                        ]);
                    }

                    Log::info('Order successfully fulfilled via Stripe Webhook', [
                        'order_id' => $order->id,
                        'user_id' => $userId,
                        'book_ids' => $bookIds,
                    ]);
                });
            } catch (\Exception $e) {
                Log::error('Error fulfilling Stripe order', [
                    'error' => $e->getMessage(),
                    'session_id' => $sessionId,
                ]);

                return response()->json(['error' => 'Database transaction failed'], 500);
            }
        }

        return response()->json(['status' => 'success']);
    }
}
