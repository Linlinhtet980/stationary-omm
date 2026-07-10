<div class="product-card">
    @if ($item->is_new || request('sort') === 'newest')
        <span class="product-card__badge product-card__badge--new">NEW</span>
    @elseif ($item->is_popular)
        <span class="product-card__badge product-card__badge--popular">POPULAR</span>
    @endif

    <button type="button" class="product-card__fav" aria-label="Save for later">♡</button>

    <a href="{{ route('products.show', $item->slug) }}" class="product-card__image">
        @if ($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
        @else
            <span class="product-card__placeholder">📦</span>
        @endif
    </a>

    <div class="product-card__body">
        <p class="product-card__category">{{ $item->type->name }}</p>
        <a href="{{ route('products.show', $item->slug) }}" class="product-card__name">{{ $item->name }}</a>

        @if ($item->inStock())
            <p class="product-card__stock product-card__stock--in">● In Stock</p>
        @else
            <p class="product-card__stock product-card__stock--out">● Out of Stock</p>
        @endif

        <div class="product-card__footer">
            <span class="product-card__price">{{ $item->formattedPrice() }}</span>

            <form action="{{ route('cart.add') }}" method="POST" data-cart-add>
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <button type="submit" class="product-card__add" aria-label="Add to cart" @disabled(!$item->inStock())>+</button>
            </form>
        </div>
    </div>
</div>
