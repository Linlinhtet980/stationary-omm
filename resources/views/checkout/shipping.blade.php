@extends('layouts.app')

@section('title', 'Checkout - Shipping')

@section('content')
    <div class="checkout-stepper">
        <span class="step step--active">① Shipping</span>
        <span class="step__line"></span>
        <span class="step">② Payment</span>
        <span class="step__line"></span>
        <span class="step">③ Done</span>
    </div>

    <h1 class="checkout-title">Checkout Time! 🎁</h1>

    <div class="checkout-layout">
        <div class="checkout-main">
            <h2>Where to deliver? 📍</h2>

            <form action="{{ route('checkout.shipping') }}" method="POST" id="shipping-form">
                @csrf

                @if ($addresses->isNotEmpty())
                    <div class="address-cards">
                        @foreach ($addresses as $address)
                            <label class="address-card @if($address->is_default) address-card--selected @endif">
                                <input type="radio" name="address_id" value="{{ $address->id }}" @checked($address->is_default) data-toggle-new-address>
                                <span class="address-card__name">{{ $address->receiver_name }} @if($address->is_default)<em>DEFAULT</em>@endif</span>
                                <span>{{ $address->phone_number }}</span>
                                <span>{{ $address->address_line }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button type="button" class="checkout-or" id="show-new-address">or add new address</button>
                @endif

                <div class="new-address-fields" id="new-address-fields" @if($addresses->isNotEmpty()) style="display:none" @endif>
                    <div class="form-row">
                        <div class="form-field">
                            <label>Receiver Name</label>
                            <input type="text" name="receiver_name" placeholder="e.g. John Doe" value="{{ old('receiver_name') }}">
                        </div>
                        <div class="form-field">
                            <label>Phone Number</label>
                            <input type="text" name="phone_number" placeholder="09 1234 5678" value="{{ old('phone_number') }}">
                        </div>
                    </div>
                    <div class="form-field">
                        <label>Address</label>
                        <textarea name="address_line" placeholder="Street name, Township, Apartment info...">{{ old('address_line') }}</textarea>
                    </div>
                    <div class="form-field">
                        <label>Email Address (Optional)</label>
                        <input type="email" name="email" placeholder="hello@example.com" value="{{ old('email') }}">
                    </div>
                    <label class="checkbox">
                        <input type="checkbox" name="save_address" value="1" checked>
                        Save this address for next time 📌
                    </label>
                </div>

                @error('receiver_name') <p class="form-error">{{ $message }}</p> @enderror

                <button type="submit" class="btn btn--primary btn--block">Continue to Payment 📋</button>
            </form>
        </div>

        <aside class="order-summary">
            <div class="order-summary__header">
                <h3>Your Order 🧾</h3>
                <span class="order-summary__count">{{ $cart->count() }} Items</span>
            </div>
            @foreach ($cart->contents() as $row)
                <div class="order-summary__item">
                    <div class="order-summary__item-thumb">
                        @if ($row['item']->image)
                            <img src="{{ asset('storage/' . $row['item']->image) }}" alt="{{ $row['item']->name }}">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="order-summary__item-info">
                        <p>{{ $row['item']->name }}</p>
                        <span>Qty: {{ $row['quantity'] }}</span>
                    </div>
                    <span class="order-summary__item-price">MMK {{ number_format($row['subtotal'], 0) }}</span>
                </div>
            @endforeach

            <div class="order-summary__row">
                <span>Subtotal</span>
                <span>MMK {{ number_format($cart->total(), 0) }}</span>
            </div>
            <div class="order-summary__row">
                <span>Delivery Fee</span>
                <span class="order-summary__free">FREE</span>
            </div>
            <div class="order-summary__row order-summary__row--total">
                <span>Total</span>
                <span>MMK {{ number_format($cart->total(), 0) }}</span>
            </div>

            <div class="order-summary__delivery-art">🚚</div>
            <p class="order-summary__secure">🔒 Secure checkout powered by SchoolStash</p>
        </aside>
    </div>
@endsection
