<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guest cannot access account profile page', function () {
    $response = $this->get('/account');

    $response->assertRedirect('/login');
});

test('guest cannot access account orders page', function () {
    $response = $this->get('/account/orders');

    $response->assertRedirect('/login');
});

test('authenticated user can view profile page', function () {
    $user = User::factory()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@bookworm.test',
    ]);

    $response = $this->actingAs($user)->get('/account');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('account/profile')
        ->where('user.name', 'Jane Doe')
        ->where('user.email', 'jane@bookworm.test')
    );
});

test('authenticated user can update their name and email', function () {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@bookworm.test',
    ]);

    $response = $this->actingAs($user)->put('/account', [
        'name' => 'New Name',
        'email' => 'new@bookworm.test',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Profile updated successfully.');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Name',
        'email' => 'new@bookworm.test',
    ]);
});

test('profile update validates required fields', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put('/account', [
        'name' => '',
        'email' => '',
    ]);

    $response->assertSessionHasErrors(['name', 'email']);
});

test('profile update validates email uniqueness', function () {
    $existingUser = User::factory()->create(['email' => 'taken@bookworm.test']);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put('/account', [
        'name' => $user->name,
        'email' => 'taken@bookworm.test',
    ]);

    $response->assertSessionHasErrors(['email']);
});

test('user can keep their own email when updating profile', function () {
    $user = User::factory()->create([
        'name' => 'Same Email User',
        'email' => 'keep@bookworm.test',
    ]);

    $response = $this->actingAs($user)->put('/account', [
        'name' => 'Updated Name',
        'email' => 'keep@bookworm.test',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => 'keep@bookworm.test',
    ]);
});

test('authenticated user can view order history page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/account/orders');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('account/orders')
        ->has('orders')
    );
});

test('order history displays user orders with items', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Purchased SaaS Guide',
        'price_minor_units' => 2900,
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_order_history',
        'amount_minor_units' => 2900,
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book->id,
        'price_minor_units' => 2900,
    ]);

    $response = $this->actingAs($user)->get('/account/orders');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('account/orders')
        ->has('orders', 1)
        ->where('orders.0.status', 'completed')
        ->where('orders.0.amount_minor_units', 2900)
        ->where('orders.0.items.0.book.title', 'Purchased SaaS Guide')
    );
});

test('guest cannot access order detail page', function () {
    $user = User::factory()->create();
    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_guest',
        'amount_minor_units' => 2900,
        'status' => 'completed',
    ]);

    $response = $this->get("/account/orders/{$order->id}");

    $response->assertRedirect('/login');
});

test('authenticated user cannot view another user\'s order details', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $order = Order::create([
        'user_id' => $user2->id,
        'stripe_checkout_session_id' => 'cs_test_unauthorized',
        'amount_minor_units' => 2900,
        'status' => 'completed',
    ]);

    $response = $this->actingAs($user1)->get("/account/orders/{$order->id}");

    $response->assertForbidden();
});

test('authenticated user can view their own order details with valid download links', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Secure PDF Book',
        'price_minor_units' => 4900,
        'private_file_path' => 'books/private/sample.pdf',
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_success',
        'amount_minor_units' => 4900,
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book->id,
        'price_minor_units' => 4900,
    ]);

    $response = $this->actingAs($user)->get("/account/orders/{$order->id}");

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('account/order-detail')
        ->where('order.id', $order->id)
        ->where('order.status', 'completed')
        ->has('downloadUrls')
    );

    $inertiaData = $response->original->getData();
    $downloadUrlsProp = $inertiaData['page']['props']['downloadUrls'] ?? [];
    expect($downloadUrlsProp)->toHaveKey($book->id);
    expect($downloadUrlsProp[$book->id])->toContain('/books/'.$book->id.'/download');
    expect($downloadUrlsProp[$book->id])->toContain('signature=');
});

test('downloading non-pdf book is rejected with forbidden status', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Non PDF Book',
        'price_minor_units' => 1900,
        'private_file_path' => 'books/private/sample.txt',
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_non_pdf',
        'amount_minor_units' => 1900,
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'book_id' => $book->id,
        'price_minor_units' => 1900,
    ]);

    $url = URL::temporarySignedRoute(
        'books.download',
        now()->addMinutes(20),
        ['book' => $book]
    );

    $response = $this->actingAs($user)->get($url);

    $response->assertForbidden();
});
