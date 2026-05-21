<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    /**
     * Display the user's order history.
     */
    public function __invoke(Request $request): Response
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
}
