<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    /**
     * Handle display of a book's detail page.
     */
    public function __invoke(Request $request, Book $book): Response
    {
        $user = auth()->user();
        $favoriteBookIds = $user ? $user->favoriteBooks()->pluck('books.id')->toArray() : [];

        $bookData = $this->processBookData($book, true, $favoriteBookIds);

        // Fetch other books in the catalog
        $otherBooks = Book::where('id', '!=', $book->id)->get();

        // Process stable metadata for candidate recommended books
        $processedOtherBooks = $otherBooks->map(fn (Book $b) => $this->processBookData($b, true, $favoriteBookIds));

        // Filter related books by matching the same category
        $relatedBooks = $processedOtherBooks->filter(fn (array $bData) => $bData['category'] === $bookData['category']);

        // Limit the recommendations list to a maximum of 4
        $related = $relatedBooks->take(4)->values();

        // Pad recommendations with other catalog books if needed to guarantee a full grid
        if ($related->count() < 4) {
            $remainingCount = 4 - $related->count();
            $nonMatchingBooks = $processedOtherBooks->filter(fn (array $bData) => $bData['category'] !== $bookData['category'])
                ->take($remainingCount);

            $related = $related->concat($nonMatchingBooks)->values();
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

        $isInCart = $user ? $user->cartItems()->where('book_id', $book->id)->exists() : false;

        return Inertia::render('books/show', [
            'book' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'slug' => $book->slug,
                'description' => $book->description,
                'price_minor_units' => $book->price_minor_units,
                'cover_image_path' => $book->cover_image_path,
                'cover_image_url' => $book->cover_image_path ? \Storage::disk('public')->url($book->cover_image_path) : null,
            ],
            'bookData' => $bookData,
            'related' => $related->all(),
            'books' => $allBooks,
            'isInCart' => $isInCart,
        ]);
    }

    /**
     * Helper to stably compute editorial metadata and styles for a Book model based on its ID's CRC32 hash.
     *
     * @param  array<int, string>  $favoriteBookIds
     * @return array<string, mixed>
     */
    private function processBookData(Book $book, bool $checkPurchased = true, array $favoriteBookIds = []): array
    {
        $crc = crc32((string) $book->id);
        $categoriesList = ['Systems Design', 'Software Engineering', 'Clean Code', 'Web Architecture', 'DevOps'];
        $pastels = [
            ['bg' => 'bg-[#faf6f0]', 'text' => 'text-[#8b3a2b]', 'badge' => 'bg-[#8b3a2b]/10 text-[#8b3a2b]', 'icon' => 'text-[#8b3a2b]'], // warm cream & rust
            ['bg' => 'bg-[#f4ebe8]', 'text' => 'text-[#4a3b32]', 'badge' => 'bg-[#4a3b32]/10 text-[#4a3b32]', 'icon' => 'text-[#4a3b32]'], // soft terracotta
            ['bg' => 'bg-[#eef3f0]', 'text' => 'text-[#2e4a3e]', 'badge' => 'bg-[#2e4a3e]/10 text-[#2e4a3e]', 'icon' => 'text-[#2e4a3e]'], // sage green
            ['bg' => 'bg-[#f0f4f8]', 'text' => 'text-[#2b4c7e]', 'badge' => 'bg-[#2b4c7e]/10 text-[#2b4c7e]', 'icon' => 'text-[#2b4c7e]'], // soft ice blue
            ['bg' => 'bg-[#f9f3eb]', 'text' => 'text-[#6e4b1f]', 'badge' => 'bg-[#6e4b1f]/10 text-[#6e4b1f]', 'icon' => 'text-[#6e4b1f]'], // warm sand
        ];

        $category = $categoriesList[$crc % count($categoriesList)];
        $pastel = $pastels[$crc % count($pastels)];
        $rating = 4.2 + ($crc % 8) / 10;
        $reviews = 150 + ($crc % 1200);
        $oldPrice = ($crc % 3 === 0) ? $book->price_minor_units * 1.35 : null;

        $hasPurchased = false;
        $downloadUrl = '';
        if ($checkPurchased && auth()->check()) {
            $hasPurchased = auth()->user()->hasPurchased($book);
            if ($hasPurchased) {
                $downloadUrl = URL::temporarySignedRoute(
                    'books.download',
                    now()->addMinutes(20),
                    ['book' => $book]
                );
            }
        }

        $isFavorite = in_array($book->id, $favoriteBookIds);

        static $cartBookIds = null;
        if ($cartBookIds === null) {
            $user = auth()->user();
            $cartBookIds = $user ? $user->cartItems()->pluck('book_id')->toArray() : [];
        }
        $isInCart = in_array($book->id, $cartBookIds);

        // Product specifications
        $pages = 180 + ($crc % 450);
        $publisher = ['Scribe Publishing', 'Paperback Classics', 'DevManuals Press', 'SystemDesign Ltd', 'Codex Publications'][$crc % 5];
        $isbn = '978-3-16-'.str_pad((string) ($crc % 1000000), 6, '0', STR_PAD_LEFT);

        return [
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
            'oldPrice' => $oldPrice ? (int) $oldPrice : null,
            'hasPurchased' => $hasPurchased,
            'downloadUrl' => $downloadUrl,
            'isFavorite' => $isFavorite,
            'isInCart' => $isInCart,
            'pages' => $pages,
            'publisher' => $publisher,
            'language' => 'English',
            'isbn' => $isbn,
        ];
    }
}
