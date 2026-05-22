<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login when trying to toggle favorites', function () {
    $book = Book::factory()->create();

    $response = $this->post(route('favorites.toggle', $book));

    $response->assertRedirect(route('login'));
});

test('authenticated users can toggle favorites', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    // Toggle on
    $response = $this->actingAs($user)->post(route('favorites.toggle', $book));

    $response->assertRedirect();
    $this->assertDatabaseHas('favorites', [
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);

    // Toggle off
    $response = $this->actingAs($user)->post(route('favorites.toggle', $book));

    $response->assertRedirect();
    $this->assertDatabaseMissing('favorites', [
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);
});

test('favorite status shows up correctly in inertia page props', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => 'Distributing Systems Handbook',
    ]);

    $user->favoriteBooks()->attach($book->id);

    // 1. Home page
    $response = $this->actingAs($user)->get(route('home'));
    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('home')
        ->where('processedBooks.0.model.id', $book->id)
        ->where('processedBooks.0.isFavorite', true)
    );

    // 2. Library page
    $response = $this->actingAs($user)->get(route('library'));
    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('library')
        ->where('processedBooks.0.model.id', $book->id)
        ->where('processedBooks.0.isFavorite', true)
    );

    // 3. Book show page
    $response = $this->actingAs($user)->get(route('books.show', $book));
    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/show')
        ->where('bookData.model.id', $book->id)
        ->where('bookData.isFavorite', true)
    );
});
