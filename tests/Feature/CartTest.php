<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Cashier\Checkout;
use Stripe\Checkout\Session;

test('guest is redirected to login when visiting cart page', function () {
    $response = $this->get(route('cart'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can view empty cart page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('cart'));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('cart')
        ->where('cartItems', [])
        ->where('purchasedBookIds', [])
    );
});

test('authenticated user can view cart page with items', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create(['title' => 'Book One', 'price' => 19.00]);

    $user->cart()->create()->items()->create(['book_id' => $book->id]);

    $response = $this->actingAs($user)->get(route('cart'));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('cart')
        ->has('cartItems', 1)
        ->where('cartItems.0.book.title', 'Book One')
    );
});

test('authenticated user can view cart page with purchased book ids', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create(['title' => 'Book One']);
    $book2 = Book::factory()->create(['title' => 'Book Two']);

    $cart = $user->cart()->create();
    $cart->items()->create(['book_id' => $book1->id]);
    $cart->items()->create(['book_id' => $book2->id]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_mock_cart',
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book1->id,
        'price_at_purchase' => $book1->price,
    ]);

    $response = $this->actingAs($user)->get(route('cart'));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('cart')
        ->has('cartItems', 2)
        ->where('purchasedBookIds', [$book1->id])
    );
});

test('authenticated user can add a book to cart', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.add', $book));

    $response->assertRedirect();

    $cart = $user->cart()->first();
    expect($cart)->not->toBeNull();

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $cart->id,
        'book_id' => $book->id,
    ]);
});

test('adding same book to cart is idempotent', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    $this->actingAs($user)->post(route('cart.add', $book));
    $this->actingAs($user)->post(route('cart.add', $book));

    expect($user->cartItems()->where('book_id', $book->id)->count())->toBe(1);
});

test('guest is redirected to login when adding to cart', function () {
    $book = Book::factory()->create();

    $response = $this->post(route('cart.add', $book));

    $response->assertRedirect(route('login'));
});

test('authenticated user can remove a book from cart', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    $user->cart()->create()->items()->create(['book_id' => $book->id]);

    $response = $this->actingAs($user)->delete(route('cart.remove', $book));

    $response->assertRedirect();
    $this->assertDatabaseMissing('cart_items', [
        'book_id' => $book->id,
    ]);
});

test('authenticated user can clear entire cart', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create();
    $book2 = Book::factory()->create();

    $cart = $user->cart()->create();
    $cart->items()->create(['book_id' => $book1->id]);
    $cart->items()->create(['book_id' => $book2->id]);

    $response = $this->actingAs($user)->delete(route('cart.clear'));

    $response->assertRedirect();
    expect($user->cartItems()->count())->toBe(0);
});

test('guest is redirected to login when trying to checkout cart', function () {
    $response = $this->post(route('cart.checkout'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can initiate cart checkout from database cart', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create([
        'price' => 20.00,
        'cover_image_path' => 'covers/test1.jpg',
    ]);
    $book2 = Book::factory()->create([
        'price' => 30.00,
        'cover_image_path' => null,
    ]);

    $cart = $user->cart()->create();
    $cart->items()->create(['book_id' => $book1->id]);
    $cart->items()->create(['book_id' => $book2->id]);

    Config::set('services.stripe.secret', 'sk_test_mock_secret');

    // Create a mock Stripe Checkout Session using an anonymous class
    $sessionMock = new class extends Session
    {
        public $id = 'cs_test_cart_123';

        public $url = 'https://checkout.stripe.com/pay/cs_test_cart_123';

        public function __construct() {}
    };

    // Create a real Checkout instance using the mock Stripe session
    $checkout = new Checkout($user, $sessionMock);

    // Mock the user model to return our Checkout instance and assert line items structure
    $userMock = Mockery::mock($user)->makePartial();
    $userMock->shouldReceive('checkout')
        ->once()
        ->with(Mockery::on(function ($lineItems) use ($book1, $book2) {
            if (count($lineItems) !== 2) {
                return false;
            }

            // Verify first item (has cover image, no description)
            $item1 = $lineItems[0]['price_data']['product_data'];
            if (($item1['name'] ?? null) !== $book1->title) {
                return false;
            }
            if (isset($item1['description'])) {
                return false;
            }
            if (empty($item1['images']) || $item1['images'][0] !== url(Storage::disk('public')->url('covers/test1.jpg'))) {
                return false;
            }

            // Verify second item (no cover image, no description)
            $item2 = $lineItems[1]['price_data']['product_data'];
            if (($item2['name'] ?? null) !== $book2->title) {
                return false;
            }
            if (isset($item2['description'])) {
                return false;
            }
            if (! empty($item2['images'])) {
                return false;
            }

            return true;
        }), Mockery::any())
        ->andReturn($checkout);

    $response = $this->actingAs($userMock)
        ->post(route('cart.checkout'), [], [
            'X-Inertia' => 'true',
        ]);

    $response->assertStatus(409);
    $response->assertHeader('X-Inertia-Location', 'https://checkout.stripe.com/pay/cs_test_cart_123');
});

test('checkout with empty cart redirects back with error', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.checkout'));

    $response->assertRedirect(route('cart'));
    $response->assertSessionHas('error', 'Your cart is empty.');
});

test('stripe webhook fulfills multi-book cart order', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create(['price' => 25.00]);
    $book2 = Book::factory()->create(['price' => 35.00]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_multi_fulfillment',
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book1->id,
        'price_at_purchase' => 25.00,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book2->id,
        'price_at_purchase' => 35.00,
    ]);

    $webhookSecret = 'whsec_test_secret';
    Config::set('services.stripe.webhook_secret', $webhookSecret);

    $payload = json_encode([
        'id' => 'evt_test_124',
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_multi_fulfillment',
                'payment_intent' => 'pi_test_multi_123',
                'amount_total' => 6000,
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'book_ids' => sprintf('%s,%s', $book1->id, $book2->id),
                ],
            ],
        ],
    ]);

    $timestamp = time();
    $signedPayload = sprintf('%s.%s', $timestamp, $payload);
    $v1Signature = hash_hmac('sha256', $signedPayload, $webhookSecret);
    $stripeSignatureHeader = sprintf('t=%s,v1=%s', $timestamp, $v1Signature);

    $response = $this->withHeaders([
        'Stripe-Signature' => $stripeSignatureHeader,
    ])->postJson(route('webhooks.stripe'), json_decode($payload, true));

    $response->assertSuccessful();

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'completed',
        'stripe_payment_intent_id' => 'pi_test_multi_123',
    ]);

    expect($user->fresh()->hasPurchased($book1))->toBeTrue();
    expect($user->fresh()->hasPurchased($book2))->toBeTrue();
});
