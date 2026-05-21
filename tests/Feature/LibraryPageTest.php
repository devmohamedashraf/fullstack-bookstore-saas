<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\PurchasedBook;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('visitor can browse books on the library page', function () {
    $book = Book::factory()->create([
        'title' => 'Distributed Storage Manual',
        'author' => 'Dr. Storage',
        'price_minor_units' => 3900,
    ]);

    $response = $this->get('/library');

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('library')
        ->where('processedBooks.0.model.title', 'Distributed Storage Manual')
        ->where('processedBooks.0.model.author', 'Dr. Storage')
        ->where('processedBooks.0.model.price_minor_units', 3900)
        ->has('categories')
        ->has('books')
    );
});

test('authenticated user sees download link for purchased books in library', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Clean Architecture Blueprint',
        'price_minor_units' => 4900,
    ]);

    PurchasedBook::create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'unlocked_at' => now(),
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
