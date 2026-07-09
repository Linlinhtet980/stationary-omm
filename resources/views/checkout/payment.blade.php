@extends('layouts.app')

@section('title', 'Checkout - Payment')

@section('content')
    <div class="checkout-stepper">
        <span class="step step--done">✓ Shipping</span>
        <span class="step__line step__line--done"></span>
        <span class="step step--active">② Payment</span>
        <span class="step__line"></span>
        <span class="step">③ Done</span>
    </div>

    <h1 class="checkout-title">Almost there! 💳</h1>

    <div class="checkout-layout">
        <div class="checkout-main">
            <h2>How would you like to pay? ✨</h2>

            <form id="payment-form" action="{{ route('checkout.payment') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="payment-methods">
                    <label class="payment-tile">
                        <input type="radio" name="payment_method" value="stripe">
                        <span class="payment-tile__icon">💳</span> Credit/Debit Card (Stripe)
                    </label>
                    <label class="payment-tile">
                        <input type="radio" name="payment_method" value="kbzpay" checked>
                        <span class="payment-tile__icon">📱</span> KBZPay
                    </label>
                    <label class="payment-tile">
                        <input type="radio" name="payment_method" value="ayapay">
                        <span class="payment-tile__icon">⬛</span> AYA Pay
                    </label>
                    <label class="payment-tile">
                        <input type="radio" name="payment_method" value="cbpay">
                        <span class="payment-tile__icon">⬛</span> CB Pay
                    </label>
                    <label class="payment-tile">
                        <input type="radio" name="payment_method" value="cod">
                        <span class="payment-tile__icon">💵</span> Cash on Delivery
                    </label>
                </div>

                <div id="stripe-element-container" style="display: none; margin-bottom: 1.5rem;">
                    <div id="payment-element">
                        <!-- Stripe Elements will create input elements here -->
                    </div>
                    <div id="payment-message" class="hidden text-danger mt-2"></div>
                </div>

                <div class="form-field" id="payment-phone-field">
                    <label>Payment Phone Number</label>
                    <input type="text" name="payment_phone" placeholder="09 123 456 789">
                </div>

                <div class="upload-box" id="upload-box">
                    <input type="file" name="payment_proof" id="payment-proof" accept="image/png,image/jpeg" hidden>
                    <label for="payment-proof" class="upload-box__label">
                        <span class="upload-box__icon">⬆️</span>
                        Click to upload or drag and drop
                        <small>PNG or JPG (Max. 2MB)</small>
                    </label>
                    <p class="upload-box__filename" id="upload-filename"></p>
                </div>

                @error('payment_proof') <p class="form-error">{{ $message }}</p> @enderror

                <p class="payment-note">✅ Your Order ID will be shown on the next screen — please include it in your payment note for faster processing.</p>

                <button type="submit" class="btn btn--primary btn--block">Complete Order ➤</button>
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

            <p class="order-summary__eta">📦 Expected Arrival<br><strong>{{ now()->addDays(1)->format('l, d M') }} &mdash; {{ now()->addDays(5)->format('l, d M') }}</strong></p>
            <p class="order-summary__secure">🔒 Secure 256-bit SSL Encrypted Payment</p>
        </aside>
    </div>
@endsection

@section('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
document.getElementById('payment-proof')?.addEventListener('change', function (e) {
    document.getElementById('upload-filename').textContent = e.target.files[0]?.name ?? '';
});

// Initialize Stripe conditionally
const hasStripeError = @json((bool)$stripeError);
const stripeErrorMsg = @json($stripeError);
let stripe, elements;

if (!hasStripeError) {
    stripe = Stripe('{{ config('services.stripe.key') }}');
    const options = {
      clientSecret: '{{ $clientSecret }}',
      appearance: { theme: 'stripe' },
    };
    elements = stripe.elements(options);
    const paymentElement = elements.create('payment');
    paymentElement.mount('#payment-element');
} else {
    document.getElementById('payment-element').innerHTML = `
        <div class="alert alert-danger" style="color: red; background: #fee; padding: 10px; border-radius: 5px;">
            ⚠️ Stripe is unavailable: ${stripeErrorMsg} (Please increase cart total)
        </div>
    `;
}

// Toggle UI based on selected payment method
const form = document.getElementById('payment-form');
const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
const phoneField = document.getElementById('payment-phone-field');
const uploadBox = document.getElementById('upload-box');
const stripeContainer = document.getElementById('stripe-element-container');
const submitBtn = form.querySelector('button[type="submit"]');

function toggleFields() {
    const selected = document.querySelector('input[name="payment_method"]:checked').value;
    if (selected === 'stripe') {
        stripeContainer.style.display = 'block';
        phoneField.style.display = 'none';
        uploadBox.style.display = 'none';
        submitBtn.disabled = hasStripeError; // disable submit if stripe failed to init
    } else if (selected === 'cod') {
        stripeContainer.style.display = 'none';
        phoneField.style.display = 'none';
        uploadBox.style.display = 'none';
        submitBtn.disabled = false;
    } else {
        stripeContainer.style.display = 'none';
        phoneField.style.display = 'block';
        uploadBox.style.display = 'block';
        submitBtn.disabled = false;
    }
}

paymentMethodRadios.forEach(radio => radio.addEventListener('change', toggleFields));
toggleFields(); // Initial toggle

// Handle Form Submission
form.addEventListener('submit', async (event) => {
    const selected = document.querySelector('input[name="payment_method"]:checked').value;
    
    if (selected === 'stripe') {
        event.preventDefault();
        
        if (hasStripeError) return; // shouldn't happen because button is disabled
        
        // Disable form submission while processing
        submitBtn.disabled = true;
        submitBtn.textContent = 'Processing...';
        
        const {error} = await stripe.confirmPayment({
            elements,
            confirmParams: {
                // Return URL etc.
            },
            redirect: 'if_required',
        });

        if (error) {
            const messageContainer = document.querySelector('#payment-message');
            messageContainer.textContent = error.message;
            messageContainer.classList.remove('hidden');
            
            submitBtn.disabled = false;
            submitBtn.textContent = 'Complete Order ➤';
        } else {
            form.submit();
        }
    }
});
</script>
@endsection
