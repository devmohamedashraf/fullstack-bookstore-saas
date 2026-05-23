<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Services\OrderFulfillmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    /**
     * Start a Stripe Checkout Session for a book purchase.
     */
    public function __invoke(Request $request, Book $book): \Symfony\Component\HttpFoundation\Response
    {
        $user = $request->user();

        // 1. Check if user is authenticated (should be guaranteed by auth middleware)
        if (! $user) {
            return redirect()->route('login');
        }

        // 2. Prevent repurchase if already owned
        if ($user->hasPurchased($book)) {
            return redirect()->route('home')->with('info', 'You already own this book! Enjoy reading.');
        }

        try {
            // 3. Initiate checkout session using Laravel Cashier
            $checkout = $user->checkout([
                [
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
                ],
            ], [
                'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('home'),
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'book_id' => $book->id,
                ],
            ]);

            // 4. Redirect the customer to Stripe's payment interface via Cashier (Inertia friendly)
            return Inertia::location($checkout->url);

        } catch (\Exception $e) {
            Log::error('Stripe integration exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'A critical error occurred while processing checkout. Please try again.');
        }
    }

    /**
     * Display a premium order success page.
     */
    public function success(Request $request): Response|RedirectResponse
    {
        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('home');
        }

        // Fetch order by session ID
        $order = Order::where('stripe_checkout_session_id', $sessionId)
            ->with(['items.book', 'user'])
            ->first();

        // Synchronous redirection fulfillment fallback (race condition prevention)
        if (! $order) {
            try {
                $stripeSession = $request->user()->stripe()->checkout->sessions->retrieve($sessionId);
                if ($stripeSession && in_array($stripeSession->payment_status, ['paid', 'no_payment_required'])) {
                    $fulfillmentService = resolve(OrderFulfillmentService::class);
                    $order = $fulfillmentService->fulfillSession($stripeSession);
                    $order->load(['items.book', 'user']);
                } else {
                    return redirect()->route('home')->with('error', 'Payment could not be verified.');
                }
            } catch (\Exception $e) {
                Log::error('Synchronous order fulfillment failed on success page', [
                    'session_id' => $sessionId,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->route('home')->with('error', 'A critical error occurred while processing your order.');
            }
        }

        // Check if the order was already completed or if webhook completed it
        $isUnlocked = false;
        $downloadUrl = null;
        $book = $order->items->first()?->book;

        if ($book && $request->user()?->hasPurchased($book)) {
            $isUnlocked = true;
            // Generate a secure temporary signed URL for downloader controller
            $downloadUrl = URL::temporarySignedRoute(
                'books.download',
                now()->addMinutes(15),
                ['book' => $book->id]
            );
        }

        // We also need raw books array for the search catalog in layout
        $allBooks = Book::all()->map(fn (Book $b) => [
            'id' => $b->id,
            'title' => $b->title,
            'author' => $b->author,
            'slug' => $b->slug,
            'description' => $b->description,
            'price' => $b->price,
            'cover_image_path' => $b->cover_image_path,
            'cover_image_url' => $b->cover_image_path ? \Storage::disk('public')->url($b->cover_image_path) : null,
        ])->all();

        return Inertia::render('checkout/success', [
            'order' => [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'stripe_checkout_session_id' => $order->stripe_checkout_session_id,
                'total' => $order->total,
                'status' => $order->status,
                'items' => $order->items->map(fn ($item) => [
                    'id' => $item->id,
                    'order_id' => $item->order_id,
                    'book_id' => $item->book_id,
                    'price_at_purchase' => $item->price_at_purchase,
                    'book' => [
                        'id' => $item->book->id,
                        'title' => $item->book->title,
                        'author' => $item->book->author,
                        'slug' => $item->book->slug,
                        'description' => $item->book->description,
                        'price' => $item->book->price,
                        'cover_image_path' => $item->book->cover_image_path,
                        'cover_image_url' => $item->book->cover_image_path ? \Storage::disk('public')->url($item->book->cover_image_path) : null,
                    ],
                ])->all(),
            ],
            'book' => $book ? [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'slug' => $book->slug,
                'description' => $book->description,
                'price' => $book->price,
                'cover_image_path' => $book->cover_image_path,
                'cover_image_url' => $book->cover_image_path ? \Storage::disk('public')->url($book->cover_image_path) : null,
            ] : null,
            'isUnlocked' => $isUnlocked,
            'downloadUrl' => $downloadUrl,
            'books' => $allBooks,
        ]);
    }
}
