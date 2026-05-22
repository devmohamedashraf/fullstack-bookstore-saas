<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    /**
     * Handle the private book file download.
     */
    public function __invoke(Request $request, Book $book): StreamedResponse
    {
        // 1. Validate signature to prevent link sharing/tampering
        if (! $request->hasValidSignature()) {
            abort(403, 'The download link is invalid or has expired.');
        }

        // 2. Validate authenticated user's entitlement
        $user = $request->user();
        if (! $user || ! $user->hasPurchased($book)) {
            abort(403, 'You do not own this book.');
        }

        // 3. Verify file existence on the private local storage disk
        $path = $book->private_file_path;
        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'The requested file could not be found.');
        }

        // 4. Enforce strict PDF-only download policy
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        if (strtolower($extension) !== 'pdf') {
            abort(403, 'Only PDF downloads are allowed.');
        }

        // 5. Generate secure temporary download stream
        $filename = sprintf('%s.%s', Str::slug($book->title), $extension);

        return Storage::disk('local')->download($path, $filename, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
