<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\OrderFulfillmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

            try {
                $fulfillmentService = resolve(OrderFulfillmentService::class);
                $fulfillmentService->fulfillSession($session);
            } catch (\Exception $e) {
                Log::error('Error fulfilling Stripe order in webhook', [
                    'error' => $e->getMessage(),
                    'session_id' => $session['id'] ?? null,
                ]);

                return response()->json(['error' => 'Order fulfillment failed'], 500);
            }
        }

        return response()->json(['status' => 'success']);
    }
}
