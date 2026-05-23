<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Cashier\Checkout;
use Stripe\Checkout\Session;

test('visitor can browse books on the homepage', function () {
    $book = Book::factory()->create([
        'title' => 'Advanced Laravel SaaS Systems',
        'author' => 'Alexander The Great',
        'price' => 29.00,
    ]);

    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('home')
        ->where('processedBooks.0.model.title', 'Advanced Laravel SaaS Systems')
        ->where('processedBooks.0.model.author', 'Alexander The Great')
        ->where('processedBooks.0.model.price', 29)
    );
});

test('visitor is redirected to login when attempting checkout', function () {
    $book = Book::factory()->create();

    $response = $this->post(route('checkout.start', ['book' => $book]));

    $response->assertRedirect(route('login'));
});

test('guest can register, sign in, and sign out', function () {
    // 1. Register
    $registerResponse = $this->post('/register', [
        'name' => 'John Doe',
        'email' => 'john@scribe.test',
        'password' => 'SecurePass123!',
        'password_confirmation' => 'SecurePass123!',
    ]);

    $registerResponse->assertRedirect(route('home'));
    $this->assertDatabaseHas('users', [
        'email' => 'john@scribe.test',
        'name' => 'John Doe',
    ]);
    $this->assertAuthenticated();

    // 2. Sign Out
    $logoutResponse = $this->post(route('logout'));
    $logoutResponse->assertRedirect(route('home'));
    $this->assertGuest();

    // 3. Sign In
    $loginResponse = $this->post('/login', [
        'email' => 'john@scribe.test',
        'password' => 'SecurePass123!',
    ]);

    $loginResponse->assertRedirect(route('home'));
    $this->assertAuthenticated();
});

test('authenticated user can initiate stripe checkout', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'price' => 49.00,
    ]);

    Config::set('services.stripe.secret', 'sk_test_mock_secret');

    // Create a mock Stripe Checkout Session using an anonymous class
    $sessionMock = new class extends Session
    {
        public $id = 'cs_test_12345';

        public $url = 'https://checkout.stripe.com/pay/cs_test_12345';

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
        ->post(route('checkout.start', ['book' => $book]), [], [
            'X-Inertia' => 'true',
        ]);

    $response->assertStatus(409);
    $response->assertHeader('X-Inertia-Location', 'https://checkout.stripe.com/pay/cs_test_12345');
});

test('stripe webhook fulfills order and unlocks purchased book', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_fulfillment',
        'status' => 'pending',
    ]);

    $webhookSecret = 'whsec_test_secret';
    Config::set('services.stripe.webhook_secret', $webhookSecret);

    $payload = json_encode([
        'id' => 'evt_test_123',
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_fulfillment',
                'payment_intent' => 'pi_test_123',
                'amount_total' => (int) round($book->price * 100),
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'book_id' => (string) $book->id,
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
        'stripe_payment_intent_id' => 'pi_test_123',
    ]);

    expect($user->fresh()->hasPurchased($book))->toBeTrue();
});

test('downloader streams private file only with valid signed url and owned book', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'private_file_path' => 'books/private/test_manual.pdf',
    ]);

    Storage::disk('local')->put('books/private/test_manual.pdf', 'Scribe digital copy contents');

    // 1. Unowned book download attempt
    $unsignedUrl = route('books.download', ['book' => $book]);
    $unownedResponse = $this->actingAs($user)->get($unsignedUrl);
    $unownedResponse->assertForbidden();

    // 2. Add ownership but invalid/unsigned signature
    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_mock_bs1',
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book->id,
        'price_at_purchase' => $book->price,
    ]);

    $unsignedResponse = $this->actingAs($user)->get($unsignedUrl);
    $unsignedResponse->assertForbidden();

    // 3. Fully valid ownership and signed URL
    $signedUrl = URL::temporarySignedRoute(
        'books.download',
        now()->addMinutes(15),
        ['book' => $book]
    );

    $signedResponse = $this->actingAs($user)->get($signedUrl);
    $signedResponse->assertSuccessful();
    $signedResponse->assertHeader('Content-Disposition', 'attachment; filename='.Str::slug($book->title).'.pdf');
    expect($signedResponse->streamedContent())->toBe('Scribe digital copy contents');

    // Clean up
    Storage::disk('local')->delete('books/private/test_manual.pdf');
});

test('visitor can view book details page', function () {
    $book = Book::factory()->create([
        'title' => 'Deep Dive into Systems Architecture',
        'author' => 'A. Architect',
        'price' => 45.00,
    ]);

    $response = $this->get(route('books.show', ['book' => $book]));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/show')
        ->where('book.title', 'Deep Dive into Systems Architecture')
        ->where('book.author', 'A. Architect')
        ->where('book.price', 45)
    );
});

test('user sees download link instead of buy button on details page if book is purchased', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Owned SaaS Systems Handbook',
        'price' => 35.00,
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_mock_bs2',
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book->id,
        'price_at_purchase' => $book->price,
    ]);

    $response = $this->actingAs($user)->get(route('books.show', ['book' => $book]));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/show')
        ->where('book.title', 'Owned SaaS Systems Handbook')
        ->where('bookData.hasPurchased', true)
        ->where('bookData.downloadUrl', fn ($url) => ! empty($url))
    );
});

test('details page displays related books', function () {
    $book = Book::factory()->create();
    $relatedBook1 = Book::factory()->create(['title' => 'Related Volume I']);
    $relatedBook2 = Book::factory()->create(['title' => 'Related Volume II']);

    $response = $this->get(route('books.show', ['book' => $book]));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/show')
        ->where('related.0.model.title', fn ($title) => in_array($title, ['Related Volume I', 'Related Volume II']))
        ->where('related.1.model.title', fn ($title) => in_array($title, ['Related Volume I', 'Related Volume II']))
    );
});
