@extends('layouts.app')

@section('title', 'Browse Products')

@section('content')
    <div class="page-header">
        <h1>Browse All Products 🎒</h1>
        <p>Handpicked essentials for your dream desk setup!</p>
        <span class="page-header__count">{{ $items->total() }} cute finds!</span>
    </div>

    <div class="browse-layout">
        <aside class="filters">
            <form method="GET" action="{{ route('products.index') }}" id="filter-form">
                <div class="filters__top">
                    <h3>Filters</h3>
                    <div class="filters__top-actions">
                        <a href="{{ route('products.index') }}" class="filters__clear">Clear Filters</a>
                        <button type="button" class="filters__close-btn" id="filter-close-btn" aria-label="Close filters">✕</button>
                    </div>
                </div>

                <div class="filters__group">
                    <h4>Category</h4>
                    @foreach ($categories as $category)
                        <label class="checkbox">
                            <input type="checkbox" name="category[]" value="{{ $category->id }}"
                                @checked(in_array($category->id, (array) request('category', [])))>
                            {{ $category->name }}
                        </label>
                    @endforeach
                </div>

                <div class="filters__group">
                    <h4>Type</h4>
                    @foreach ($categories->flatMap->types->unique('id') as $type)
                        <label class="checkbox">
                            <input type="checkbox" name="type[]" value="{{ $type->id }}"
                                @checked(in_array($type->id, (array) request('type', [])))>
                            {{ $type->name }}
                        </label>
                    @endforeach
                </div>

                <div class="filters__group">
                    <h4>Price Range</h4>
                    <div class="price-range">
                        <input type="number" name="min_price" placeholder="MMK 0" value="{{ request('min_price') }}">
                        <span>&ndash;</span>
                        <input type="number" name="max_price" placeholder="MMK 50,000" value="{{ request('max_price') }}">
                    </div>
                </div>

                <div class="filters__group filters__toggle-row">
                    <span>In Stock Only</span>
                    <label class="switch">
                        <input type="checkbox" name="in_stock" value="1" @checked(request('in_stock'))>
                        <span class="switch__track"></span>
                    </label>
                </div>

                <button type="button" class="btn btn--primary btn--block filters__apply-btn" id="apply-filters-btn">Apply & Close</button>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('filter-form');
                    const inputs = form.querySelectorAll('input[type="checkbox"]');
                    const priceInputs = form.querySelectorAll('input[type="number"]');
                    
                    // Auto submit on checkbox change
                    inputs.forEach(input => {
                        input.addEventListener('change', () => form.submit());
                    });

                    // Debounce for price inputs
                    let timeout = null;
                    priceInputs.forEach(input => {
                        input.addEventListener('input', () => {
                            clearTimeout(timeout);
                            timeout = setTimeout(() => form.submit(), 600); // Wait 600ms after last keystroke
                        });
                    });
                });
            </script>

            <div class="filters__promo">
                <p>Get 20% off on your first stash!</p>
                <button type="button" class="btn btn--primary btn--sm">Claim Now</button>
            </div>
        </aside>

        <div class="browse-results">
            <div class="browse-results__toolbar">
                <span>Showing {{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }} of {{ $items->total() }} products</span>

                <div class="browse-results__actions">
                    <button type="button" class="btn btn--outline btn--sm filter-toggle-btn" id="filter-toggle-btn">
                        ⚙️ Filters
                    </button>

                    <form method="GET" action="{{ route('products.index') }}" class="sort-form">
                    @foreach (request()->except('sort') as $key => $value)
                        @if (is_array($value))
                            @foreach ($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <label>Sort by:</label>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest Arrivals</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                        <option value="name" @selected(request('sort') === 'name')>Name: A-Z</option>
                    </select>
                </form>
                </div>
            </div>

            <div class="product-grid">
                @forelse ($items as $item)
                    @include('partials.product-card', ['item' => $item])
                @empty
                    <p class="empty-state">No products match your filters yet. Try clearing a few! 🧸</p>
                @endforelse
            </div>

            <div class="pagination">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
