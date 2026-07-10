<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    /** Step 1: GET/POST /checkout/shipping */
    public function shipping()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        $addresses = Auth::guard('customer')->user()->addresses;

        return view('checkout.shipping', [
            'addresses' => $addresses,
            'cart' => $this->cart,
        ]);
    }

    public function storeShipping(Request $request)
    {
        $validated = $request->validate([
            'address_id' => ['nullable', 'exists:addresses,id'],
            'receiver_name' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'phone_number' => ['required_without:address_id', 'nullable', 'string'],
            'address_line' => ['required_without:address_id', 'nullable', 'string'],
            'email' => ['nullable', 'email'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        if ($request->filled('address_id')) {
            $address = Address::where('customer_id', Auth::guard('customer')->id())
                ->findOrFail($validated['address_id']);

            $shippingData = [
                'receiver_name' => $address->receiver_name,
                'phone_number' => $address->phone_number,
                'address_line' => $address->address_line,
                'email' => $address->email,
            ];
        } else {
            $shippingData = [
                'receiver_name' => $validated['receiver_name'],
                'phone_number' => $validated['phone_number'],
                'address_line' => $validated['address_line'],
                'email' => $validated['email'] ?? null,
            ];

            if ($request->boolean('save_address')) {
                Auth::guard('customer')->user()->addresses()->create($shippingData);
            }
        }

        session(['checkout.shipping' => $shippingData]);

        return redirect()->route('checkout.payment');
    }

    /** Step 2: GET/POST /checkout/payment */
    public function payment()
    {
        if (! session('checkout.shipping')) {
            return redirect()->route('checkout.shipping');
        }

        $clientSecret = null;
        $stripeError = null;

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => (int) round($this->cart->total() * 100), // Stripe expects amount in smallest currency unit (e.g., Pyas)
                'currency' => 'mmk',
            ]);
            $clientSecret = $paymentIntent->client_secret;
        } catch (\Exception $e) {
            $stripeError = $e->getMessage();
        }

        return view('checkout.payment', [
            'cart' => $this->cart,
            'clientSecret' => $clientSecret,
            'stripeError' => $stripeError,
        ]);
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:kbzpay,ayapay,cbpay,cod,stripe'],
            'payment_phone' => ['required_unless:payment_method,cod,stripe', 'nullable', 'string'],
            'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $shipping = session('checkout.shipping');

        if (! $shipping || $this->cart->isEmpty()) {
            return redirect()->route('checkout.shipping');
        }

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        }

        try {
            $order = DB::transaction(function () use ($validated, $shipping, $proofPath) {
                $order = Order::create([
                    'customer_id' => Auth::guard('customer')->id(),
                    'order_number' => Order::generateOrderNumber(),
                    'total_amount' => $this->cart->total(),
                    'payment_method' => $validated['payment_method'],
                    'payment_phone' => $validated['payment_phone'] ?? null,
                    'payment_proof' => $proofPath,
                    'payment_status' => $validated['payment_method'] === 'stripe' ? 'paid' : 'pending',
                    'status' => 'pending',
                ]);

                foreach ($this->cart->contents() as $row) {
                    $item = \App\Models\Item::lockForUpdate()->find($row['item']->id);
                    if ($item->stock_quantity < $row['quantity']) {
                        throw new \Exception("Sorry, '{$item->name}' only has {$item->stock_quantity} left in stock.");
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_id' => $item->id,
                        'quantity' => $row['quantity'],
                        'price' => $item->price,
                    ]);

                    // decrement stock
                    $item->decrement('stock_quantity', $row['quantity']);
                }

                ShippingAddress::create(array_merge($shipping, ['order_id' => $order->id]));

                return $order;
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->cart->clear();
        session()->forget('checkout.shipping');

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    /** Step 3: GET /checkout/confirmation/{order} */
    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('customer_id', Auth::guard('customer')->id())
            ->with(['items.item', 'shippingAddress'])
            ->firstOrFail();

        return view('checkout.confirmation', compact('order'));
    }
}
