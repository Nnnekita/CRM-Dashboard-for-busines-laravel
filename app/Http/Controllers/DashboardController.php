<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_price'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];

        $recentOrders = Order::with(['user', 'product'])
            ->latest()
            ->take(10)
            ->get();

        $recentActivities = Activity::with('user')
            ->latest()
            ->take(15)
            ->get();

        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn($item) => [$item->status => $item->count]);

        $revenueByMonth = Order::select(
                DB::raw("strftime('%Y-%m', created_at) as month"),
                DB::raw("SUM(total_price) as total")
            )
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->get();

        $topProducts = Product::select('products.name', DB::raw('COUNT(orders.id) as orders_count'))
            ->join('orders', 'products.id', '=', 'orders.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('orders_count')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentOrders',
            'recentActivities',
            'ordersByStatus',
            'revenueByMonth',
            'topProducts'
        ));
    }
}
