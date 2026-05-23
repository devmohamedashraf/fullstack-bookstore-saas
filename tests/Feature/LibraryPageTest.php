<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('visitor can browse books on the library page', function () {
    $book = Book::factory()->create([
        'title' => 'Distributed Storage Manual',
        'author' => 'Dr. Storage',
        'price' => 39.00,
    ]);

    $response = $this->get('/library');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('library')
        ->where('processedBooks.0.model.title', 'Distributed Storage Manual')
        ->where('processedBooks.0.model.author', 'Dr. Storage')
        ->where('processedBooks.0.model.price', 39)
        ->has('categories')
        ->has('books')
    );
});

test('authenticated user sees download link for purchased books in library', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Clean Architecture Blueprint',
        'price' => 49.00,
    ]);

    Order::create([
        'user_id' => $user->id,
        'stripe_checkout_session_id' => 'cs_test_mock_lib',
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => Order::where('stripe_checkout_session_id', 'cs_test_mock_lib')->first()->id,
        'book_id' => $book->id,
        'price_at_purchase' => $book->price,
    ]);

    $response = $this->actingAs($user)->get('/library');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('library')
        ->where('processedBooks.0.model.title', 'Clean Architecture Blueprint')
        ->where('processedBooks.0.hasPurchased', true)
        ->where('processedBooks.0.downloadUrl', fn ($url) => ! empty($url))
    );
});
