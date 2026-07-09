<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:customers,email'],
            // Myanmar-style local numbers starting with 09, or international format
            'phone' => ['required', 'string', 'unique:customers,phone', 'regex:/^(09[0-9]{7,9}|\+?[0-9]{8,15})$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => ['accepted'],
        ]);

        // ERD has role_id as a FK on customer; every storefront sign-up
        // is the "customer" role (staff/admin roles are assigned via the
        // Admin module's Staff Accounts screen, not through this form).
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $customer = Customer::create([
            'role_id' => $customerRole->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->route('home')->with('success', 'Welcome to SchoolStash, ' . $customer->name . '!');
    }
}
