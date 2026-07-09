<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->orderBy('sort_order')->get();
        $categories = Category::active()->get();

        $featured = Item::active()
            ->whereHas('type.category', fn ($q) => $q->active())
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('banners', 'categories', 'featured'));
    }
}
