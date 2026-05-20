<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Handle the landing page view, list all available books.
     */
    public function __invoke(Request $request): View
    {
        // Eager load relationships if any, but books are standalone. Order by created_at.
        $books = Book::orderBy('created_at', 'desc')->get();

        return view('home', [
            'books' => $books,
        ]);
    }
}
