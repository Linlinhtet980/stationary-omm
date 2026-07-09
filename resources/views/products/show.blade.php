@extends('layouts.app')

@section('title', $item->name)

@section('content')
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Home</a> / <a href="{{ route('products.index') }}">{{ $item->type->category->name }}</a> / {{ $item->name }}
    </nav>

    <div class="product-detail">
        <div class="product-detail__gallery">
            <div class="product-detail__main-image">
                @if ($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                @else
                    <span class="product-card__placeholder">📦</span>
                @endif
            </div>
            <div class="product-detail__swatches">
                <span class="swatch swatch--lavender selected"></span>
                <span class="swatch swatch--cream"></span>
                <span class="swatch swatch--white"></span>
                <span class="swatch swatch--red"></span>
            </div>
        </div>

        <div class="product-detail__info">
            <p class="product-detail__category">{{ $item->type->category->name }} &gt; {{ $item->type->name }}</p>
            <h1>{{ $item->name }}</h1>
            <p class="product-detail__price">
                {{ $item->formattedPrice() }}
                @if ($item->inStock())
                    <span class="product-card__stock product-card__stock--in">● In Stock ({{ $item->stock_quantity }} left)</span>
                @else
                    <span class="product-card__stock product-card__stock--out">● Out of Stock</span>
                @endif
            </p>
            <p class="product-detail__description">{{ $item->description }}</p>

            <form action="{{ route('cart.add') }}" method="POST" data-cart-add class="product-detail__form">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">

                <label class="product-detail__qty-label">Quantity</label>
                <div class="qty-stepper" data-qty-stepper>
                    <button type="button" class="qty-stepper__btn" data-action="decrease">-</button>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $item->stock_quantity }}" class="qty-stepper__value">
                    <button type="button" class="qty-stepper__btn" data-action="increase">+</button>
                </div>

                <div class="product-detail__actions">
                    <button type="submit" class="btn btn--primary btn--block" @disabled(!$item->inStock())>Add to Cart 🛒</button>
                    <button type="submit" name="buy_now" value="1" class="btn btn--accent btn--block" @disabled(!$item->inStock())>Buy Now ⚡</button>
                </div>
            </form>

            <div class="product-detail__perks">
                <div><span>🚚</span> Fast Delivery</div>
                <div><span>🔒</span> Secure Payment</div>
                <div><span>↩️</span> 7 Day Returns</div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section__header">
                <h2 class="section__title">You'll Also Love 💕</h2>
                <a href="{{ route('products.index') }}" class="section__see-all">See all items &rarr;</a>
            </div>
            <div class="product-grid">
                @foreach ($related as $relatedItem)
                    @include('partials.product-card', ['item' => $relatedItem])
                @endforeach
            </div>
        </section>
    @endif
@endsection
