<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        if (isset($payload['type']) && $payload['type'] === 'payment_intent.succeeded') {
            Log::info('Stripe payment succeeded webhook received.', [
                'payment_intent' => $payload['data']['object']['id'] ?? null
            ]);
        }

        return response()->json(['status' => 'success']);
    }
}
