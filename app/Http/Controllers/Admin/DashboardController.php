<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        $stats = [
            'sales_today' => Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total_amount'),
            'sales_month' => Order::where('created_at', '>=', $startOfMonth)->where('payment_status', 'paid')->sum('total_amount'),
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'new_customers_month' => Customer::where('created_at', '>=', $startOfMonth)->count(),
            'low_stock_count' => Item::where('stock_quantity', '<=', 10)->where('status', 'active')->count(),
        ];

        $recentOrders = Order::with('customer')->latest()->take(6)->get();

        $lowStockItems = Item::where('stock_quantity', '<=', 10)
            ->where('status', 'active')
            ->orderBy('stock_quantity')
            ->take(6)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'lowStockItems'));
    }
}
