<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class CartPageController extends Controller
{
    public function index(): View
    {
        return view('cart.index');
    }

    public function thanks(): View
    {
        $orderId = (int) request('order_id');

        $order = $orderId > 0
            ? Order::with('items', 'delivery')->find($orderId)
            : null;

        return view('cart.thanks', [
            'order' => $order,
            'orderId' => $order?->id ?? $orderId,
        ]);
    }
}
