<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    /**
     * Start a Stripe Checkout Session for a book purchase.
     */
    public function __invoke(Request $request, Book $book): RedirectResponse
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

        $stripeSecret = config('services.stripe.secret');

        try {
            // 3. Make HTTP request to Stripe REST API to create a checkout session
            $response = Http::withToken($stripeSecret)
                ->asForm()
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'payment_method_types' => ['card'],
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => 'usd',
                                'product_data' => [
                                    'name' => $book->title,
                                    'description' => $book->description ?? 'Premium Digital Ebook download',
                                ],
                                'unit_amount' => $book->price_minor_units,
                            ],
                            'quantity' => 1,
                        ],
                    ],
                    'mode' => 'payment',
                    'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('home'),
                    'customer_email' => $user->email,
                    'client_reference_id' => (string) $user->id,
                    'metadata' => [
                        'user_id' => (string) $user->id,
                        'book_id' => $book->id,
                    ],
                ]);

            if ($response->failed()) {
                Log::error('Stripe API returned an error', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return redirect()->back()->with('error', 'Unable to initiate payment with Stripe. Please try again.');
            }

            $session = $response->json();

            // 4. Create database records for the pending order
            $order = Order::create([
                'user_id' => $user->id,
                'stripe_checkout_session_id' => $session['id'],
                'amount_minor_units' => $book->price_minor_units,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'price_minor_units' => $book->price_minor_units,
            ]);

            // 5. Redirect the customer to Stripe's payment interface
            return redirect()->away($session['url']);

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
            ->firstOrFail();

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
            'price_minor_units' => $b->price_minor_units,
            'cover_image_path' => $b->cover_image_path,
            'cover_image_url' => $b->cover_image_path ? \Storage::disk('public')->url($b->cover_image_path) : null,
        ])->all();

        return Inertia::render('Checkout/Success', [
            'order' => [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'stripe_checkout_session_id' => $order->stripe_checkout_session_id,
                'amount_minor_units' => $order->amount_minor_units,
                'status' => $order->status,
                'items' => $order->items->map(fn ($item) => [
                    'id' => $item->id,
                    'order_id' => $item->order_id,
                    'book_id' => $item->book_id,
                    'price_minor_units' => $item->price_minor_units,
                    'book' => [
                        'id' => $item->book->id,
                        'title' => $item->book->title,
                        'author' => $item->book->author,
                        'slug' => $item->book->slug,
                        'description' => $item->book->description,
                        'price_minor_units' => $item->book->price_minor_units,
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
                'price_minor_units' => $book->price_minor_units,
                'cover_image_path' => $book->cover_image_path,
                'cover_image_url' => $book->cover_image_path ? \Storage::disk('public')->url($book->cover_image_path) : null,
            ] : null,
            'isUnlocked' => $isUnlocked,
            'downloadUrl' => $downloadUrl,
            'books' => $allBooks,
        ]);
    }
}
