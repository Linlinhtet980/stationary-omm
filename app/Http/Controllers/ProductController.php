<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Type;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::active()->whereHas('type.category', fn ($q) => $q->active());

        // Filter: category (checkbox group, can be multiple)
        if ($request->filled('category')) {
            $categoryIds = (array) $request->input('category');
            $query->whereHas('type', fn ($q) => $q->whereIn('category_id', $categoryIds));
        }

        // Filter: type (checkbox group, can be multiple)
        if ($request->filled('type')) {
            $query->whereIn('type_id', (array) $request->input('type'));
        }

        // Filter: price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Filter: in stock only
        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        // Search by keyword
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->input('q') . '%');
        }

        // Sort
        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name' => $query->orderBy('name', 'asc'),
            'newest' => $query->latest(),
            default => $query->inRandomOrder(),
        };

        $items = $query->paginate(12)->withQueryString();

        $categories = Category::active()->with('types')->get();

        return view('products.index', compact('items', 'categories'));
    }

    public function show(string $slug)
    {
        $item = Item::active()->where('slug', $slug)->firstOrFail();

        $related = Item::active()
            ->where('type_id', $item->type_id)
            ->where('id', '!=', $item->id)
            ->take(4)
            ->get();

        return view('products.show', compact('item', 'related'));
    }
}
