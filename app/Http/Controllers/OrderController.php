<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::guard('customer')->user()
            ->orders()
            ->with('items.item')
            ->latest();

        // Tab filter: All / Pending / Shipped / Delivered
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(string $orderNumber)
    {
        $order = Auth::guard('customer')->user()
            ->orders()
            ->where('order_number', $orderNumber)
            ->with(['items.item', 'shippingAddress'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
