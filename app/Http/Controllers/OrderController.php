<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    /**
     * Display the user's order history.
     */
    public function index(Request $request): Response
    {
        $orders = $request->user()
            ->orders()
            ->with('items.book')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('account/orders', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display the specified order details.
     */
    public function show(Request $request, Order $order): Response
    {
        // 1. Authorize ownership
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'You are not authorized to view this order.');
        }

        // 2. Eager load items and books
        $order->load('items.book');

        // 3. Generate secure temporary signed download URLs for completed order items that are books
        $downloadUrls = [];
        if ($order->status === 'completed') {
            foreach ($order->items as $item) {
                if ($item->book) {
                    $downloadUrls[$item->book->id] = URL::temporarySignedRoute(
                        'books.download',
                        now()->addMinutes(20),
                        ['book' => $item->book]
                    );
                }
            }
        }

        return Inertia::render('account/order-detail', [
            'order' => $order,
            'downloadUrls' => $downloadUrls,
        ]);
    }
}
