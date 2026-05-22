<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Handle the landing page view, list all available books.
     */
    public function __invoke(Request $request): Response
    {
        // Eager load relationships if any, but books are standalone. Order by created_at.
        $books = Book::orderBy('created_at', 'desc')->get();

        $categoriesList = ['Systems Design', 'Software Engineering', 'Clean Code', 'Web Architecture', 'DevOps'];
        $pastels = [
            ['bg' => 'bg-[#faf6f0]', 'text' => 'text-[#8b3a2b]', 'badge' => 'bg-[#8b3a2b]/10 text-[#8b3a2b]', 'icon' => 'text-[#8b3a2b]'], // warm cream & rust
            ['bg' => 'bg-[#f4ebe8]', 'text' => 'text-[#4a3b32]', 'badge' => 'bg-[#4a3b32]/10 text-[#4a3b32]', 'icon' => 'text-[#4a3b32]'], // soft terracotta
            ['bg' => 'bg-[#eef3f0]', 'text' => 'text-[#2e4a3e]', 'badge' => 'bg-[#2e4a3e]/10 text-[#2e4a3e]', 'icon' => 'text-[#2e4a3e]'], // sage green
            ['bg' => 'bg-[#f0f4f8]', 'text' => 'text-[#2b4c7e]', 'badge' => 'bg-[#2b4c7e]/10 text-[#2b4c7e]', 'icon' => 'text-[#2b4c7e]'], // soft ice blue
            ['bg' => 'bg-[#f9f3eb]', 'text' => 'text-[#6e4b1f]', 'badge' => 'bg-[#6e4b1f]/10 text-[#6e4b1f]', 'icon' => 'text-[#6e4b1f]'], // warm sand
        ];

        $processedBooks = [];
        $user = Auth::user();
        $favoriteBookIds = $user ? $user->favoriteBooks()->pluck('books.id')->toArray() : [];
        $cartBookIds = $user ? $user->cartItems()->pluck('book_id')->toArray() : [];

        foreach ($books as $book) {
            $crc = crc32((string) $book->id);
            $category = $categoriesList[$crc % count($categoriesList)];
            $pastel = $pastels[$crc % count($pastels)];
            $rating = 4.6 + ($crc % 5) / 10;
            $reviews = 150 + ($crc % 800);
            $hasPurchased = $user && $user->hasPurchased($book);
            $isFavorite = in_array($book->id, $favoriteBookIds);
            $isInCart = in_array($book->id, $cartBookIds);
            $oldPrice = ($crc % 3 === 0) ? $book->price_minor_units * 1.35 : null;

            $downloadUrl = '';
            if ($hasPurchased) {
                $downloadUrl = URL::temporarySignedRoute(
                    'books.download',
                    now()->addMinutes(20),
                    ['book' => $book]
                );
            }

            $processedBooks[] = [
                'model' => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'slug' => $book->slug,
                    'description' => $book->description,
                    'price_minor_units' => $book->price_minor_units,
                    'cover_image_path' => $book->cover_image_path,
                    'cover_image_url' => $book->cover_image_path ? \Storage::disk('public')->url($book->cover_image_path) : null,
                ],
                'category' => $category,
                'pastel' => $pastel,
                'rating' => $rating,
                'reviews' => $reviews,
                'hasPurchased' => $hasPurchased,
                'isFavorite' => $isFavorite,
                'isInCart' => $isInCart,
                'oldPrice' => $oldPrice ? (int) $oldPrice : null,
                'downloadUrl' => $downloadUrl,
            ];
        }

        // We also need raw books array for the search catalog in layout
        $rawBooks = [];
        foreach ($books as $book) {
            $rawBooks[] = [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'slug' => $book->slug,
                'description' => $book->description,
                'price_minor_units' => $book->price_minor_units,
                'cover_image_path' => $book->cover_image_path,
                'cover_image_url' => $book->cover_image_path ? \Storage::disk('public')->url($book->cover_image_path) : null,
            ];
        }

        return Inertia::render('home', [
            'books' => $rawBooks,
            'processedBooks' => $processedBooks,
            'categories' => $categoriesList,
        ]);
    }
}
