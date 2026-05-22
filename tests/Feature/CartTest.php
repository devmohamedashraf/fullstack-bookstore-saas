<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PurchasedBook;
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
    $book = Book::factory()->create(['title' => 'Book One', 'price_minor_units' => 1900]);

    CartItem::create(['user_id' => $user->id, 'book_id' => $book->id, 'quantity' => 1]);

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

    CartItem::create(['user_id' => $user->id, 'book_id' => $book1->id, 'quantity' => 1]);
    CartItem::create(['user_id' => $user->id, 'book_id' => $book2->id, 'quantity' => 1]);

    PurchasedBook::create([
        'user_id' => $user->id,
        'book_id' => $book1->id,
        'unlocked_at' => now(),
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

    $this->assertDatabaseHas('cart_items', [
        'user_id' => $user->id,
        'book_id' => $book->id,
        'quantity' => 1,
    ]);
});

test('adding same book to cart is idempotent', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    $this->actingAs($user)->post(route('cart.add', $book));
    $this->actingAs($user)->post(route('cart.add', $book));

    expect(CartItem::where('user_id', $user->id)->where('book_id', $book->id)->count())->toBe(1);
});

test('guest is redirected to login when adding to cart', function () {
    $book = Book::factory()->create();

    $response = $this->post(route('cart.add', $book));

    $response->assertRedirect(route('login'));
});

test('authenticated user can remove a book from cart', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    CartItem::create(['user_id' => $user->id, 'book_id' => $book->id, 'quantity' => 1]);

    $response = $this->actingAs($user)->delete(route('cart.remove', $book));

    $response->assertRedirect();
    $this->assertDatabaseMissing('cart_items', [
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);
});

test('authenticated user can clear entire cart', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create();
    $book2 = Book::factory()->create();

    CartItem::create(['user_id' => $user->id, 'book_id' => $book1->id, 'quantity' => 1]);
    CartItem::create(['user_id' => $user->id, 'book_id' => $book2->id, 'quantity' => 1]);

    $response = $this->actingAs($user)->delete(route('cart.clear'));

    $response->assertRedirect();
    expect(CartItem::where('user_id', $user->id)->count())->toBe(0);
});

test('guest is redirected to login when trying to checkout cart', function () {
    $response = $this->post(route('cart.checkout'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can initiate cart checkout from database cart', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create(['price_minor_units' => 2000]);
    $book2 = Book::factory()->create(['price_minor_units' => 3000]);

    CartItem::create(['user_id' => $user->id, 'book_id' => $book1->id, 'quantity' => 1]);
    CartItem::create(['user_id' => $user->id, 'book_id' => $book2->id, 'quantity' => 1]);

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

    // Mock the user model to return our Checkout instance
    $userMock = Mockery::mock($user)->makePartial();
    $userMock->shouldReceive('checkout')
        ->once()
        ->andReturn($checkout);

    $response = $this->actingAs($userMock)
        ->post(route('cart.checkout'));

    $response->assertRedirect('https://checkout.stripe.com/pay/cs_test_cart_123');

    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_cart_123',
        'amount_minor_units' => 5000,
        'status' => 'pending',
    ]);

    $order = Order::where('stripe_checkout_session_id', 'cs_test_cart_123')->first();
    expect($order)->not->toBeNull();

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'book_id' => $book1->id,
        'price_minor_units' => 2000,
    ]);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'book_id' => $book2->id,
        'price_minor_units' => 3000,
    ]);

    // Cart should be cleared after checkout
    expect(CartItem::where('user_id', $user->id)->count())->toBe(0);
});

test('checkout with empty cart redirects back with error', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.checkout'));

    $response->assertRedirect(route('cart'));
    $response->assertSessionHas('error', 'Your cart is empty.');
});

test('stripe webhook fulfills multi-book cart order', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create(['price_minor_units' => 2500]);
    $book2 = Book::factory()->create(['price_minor_units' => 3500]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_multi_fulfillment',
        'amount_minor_units' => 6000,
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book1->id,
        'price_minor_units' => 2500,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book2->id,
        'price_minor_units' => 3500,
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

    $this->assertDatabaseHas('purchased_books', [
        'user_id' => $user->id,
        'book_id' => $book1->id,
    ]);

    $this->assertDatabaseHas('purchased_books', [
        'user_id' => $user->id,
        'book_id' => $book2->id,
    ]);
});
