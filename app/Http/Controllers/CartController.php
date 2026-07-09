<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    /**
     * Returns the cart drawer markup (used for the initial page load
     * and re-rendered via AJAX after add/update/remove).
     */
    public function drawer()
    {
        return view('partials.cart-drawer', ['cart' => $this->cart]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $item = Item::findOrFail($validated['item_id']);
        $quantity = $validated['quantity'] ?? 1;

        if ($quantity > $item->stock_quantity) {
            return back()->withErrors(['quantity' => 'Only ' . $item->stock_quantity . ' left in stock.']);
        }

        $this->cart->add($item->id, $quantity);

        if ($request->wantsJson()) {
            return response()->json([
                'count' => $this->cart->count(),
                'drawer' => view('partials.cart-drawer', ['cart' => $this->cart])->render(),
            ]);
        }

        return back()->with('success', $item->name . ' added to cart.');
    }

    public function update(Request $request, int $itemId)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $this->cart->update($itemId, $validated['quantity']);

        if ($request->wantsJson()) {
            return response()->json([
                'count' => $this->cart->count(),
                'total' => $this->cart->total(),
                'drawer' => view('partials.cart-drawer', ['cart' => $this->cart])->render(),
            ]);
        }

        return back();
    }

    public function remove(Request $request, int $itemId)
    {
        $this->cart->remove($itemId);

        if ($request->wantsJson()) {
            return response()->json([
                'count' => $this->cart->count(),
                'drawer' => view('partials.cart-drawer', ['cart' => $this->cart])->render(),
            ]);
        }

        return back();
    }
}
