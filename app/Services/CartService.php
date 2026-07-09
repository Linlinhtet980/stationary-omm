<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Collection;

class CartService
{
    protected const SESSION_KEY = 'cart';

    /**
     * Raw cart contents from session: ['item_id' => quantity]
     */
    protected function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    protected function save(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);
    }

    public function add(int $itemId, int $quantity = 1): void
    {
        $cart = $this->raw();
        $cart[$itemId] = ($cart[$itemId] ?? 0) + $quantity;
        $this->save($cart);
    }

    public function update(int $itemId, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity <= 0) {
            unset($cart[$itemId]);
        } else {
            $cart[$itemId] = $quantity;
        }

        $this->save($cart);
    }

    public function remove(int $itemId): void
    {
        $cart = $this->raw();
        unset($cart[$itemId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        $this->save([]);
    }

    /**
     * Returns a collection of ['item' => Item, 'quantity' => int, 'subtotal' => float]
     */
    public function contents(): Collection
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return collect();
        }

        $items = Item::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($quantity, $itemId) use ($items) {
            $item = $items->get($itemId);

            if (! $item) {
                return null;
            }

            return [
                'item' => $item,
                'quantity' => $quantity,
                'subtotal' => $item->price * $quantity,
            ];
        })->filter()->values();
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function total(): float
    {
        return $this->contents()->sum('subtotal');
    }

    public function isEmpty(): bool
    {
        return empty($this->raw());
    }
}
