@php($items = $cart->contents())

<div class="cart-drawer__header">
    <h3>🛒 My Cart <span>({{ $cart->count() }} items)</span></h3>
    <button type="button" class="cart-drawer__close" id="cart-close" aria-label="Close cart">&times;</button>
</div>

@if ($items->isEmpty())
    <div class="cart-drawer__empty">
        <div class="cart-drawer__empty-bag">👜</div>
        <h4>Your cart feels lonely 😔</h4>
        <p>Add some sparkle to your stash with our latest stationery and art supplies!</p>
        <a href="{{ route('products.index') }}" class="btn btn--primary">Let's Shop! ✨</a>
    </div>
@else
    <div class="cart-drawer__items">
        @foreach ($items as $row)
            <div class="cart-drawer__item" data-item-id="{{ $row['item']->id }}">
                <div class="cart-drawer__item-thumb">
                    @if ($row['item']->image)
                        <img src="{{ asset('storage/' . $row['item']->image) }}" alt="{{ $row['item']->name }}">
                    @else
                        <span>📦</span>
                    @endif
                </div>
                <div class="cart-drawer__item-info">
                    <p class="cart-drawer__item-name">{{ $row['item']->name }}</p>
                    <p class="cart-drawer__item-type">{{ $row['item']->type->name }}</p>
                    <div class="qty-stepper qty-stepper--sm" data-cart-update data-item-id="{{ $row['item']->id }}">
                        <button type="button" class="qty-stepper__btn" data-action="decrease">-</button>
                        <span class="qty-stepper__value">{{ $row['quantity'] }}</span>
                        <button type="button" class="qty-stepper__btn" data-action="increase">+</button>
                    </div>
                </div>
                <div class="cart-drawer__item-side">
                    <button type="button" class="cart-drawer__remove" data-cart-remove data-item-id="{{ $row['item']->id }}" aria-label="Remove">🗑</button>
                    <p class="cart-drawer__item-price">MMK {{ number_format($row['subtotal'], 0) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="cart-drawer__footer">
        <div class="cart-drawer__total">
            <span>Total Amount 💜</span>
            <strong>MMK {{ number_format($cart->total(), 0) }}</strong>
        </div>
        <a href="{{ route('checkout.shipping') }}" class="btn btn--primary btn--block">Proceed to Checkout ➤</a>
        <button type="button" class="cart-drawer__continue" id="cart-continue">Continue Shopping 🛍</button>
    </div>
@endif
