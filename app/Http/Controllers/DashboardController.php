<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $products = Product::all();

        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();

        $lowStockProducts = $products->where('stock', '<=', 5)->values();

        $newCustomersCount = class_exists(Customer::class)
            ? Customer::whereDate('created_at', $today)->count()
            : 0;

        $recentOrders = Order::latest()->take(8)->get();

        // ទិន្នន័យក្រាហ្វ ៧ ថ្ងៃចុងក្រោយ
        $dailyLabels = [];
        $dailyValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyLabels[] = $date->format('d/m');
            $dailyValues[] = (float) Order::whereDate('created_at', $date)
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');
        }

        // ទិន្នន័យក្រាហ្វ ១២ ខែក្នុងឆ្នាំ
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $monthlyValues = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyValues[] = (float) Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $m)
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');
        }

        $topFive = $products->sortByDesc('sold_qty')->take(5);

        return view('admin.dashboard', [
            'products' => $products,
            'customers' => class_exists(Customer::class) ? Customer::all() : collect(),
            'todayRevenue' => $todayRevenue,
            'todayOrdersCount' => $todayOrdersCount,
            'pendingOrdersCount' => $pendingOrdersCount,
            'lowStockProducts' => $lowStockProducts,
            'newCustomersCount' => $newCustomersCount,
            'recentOrders' => $recentOrders,
            'dailySalesChart' => ['labels' => $dailyLabels, 'values' => $dailyValues],
            'monthlySalesChart' => ['labels' => $monthlyLabels, 'values' => $monthlyValues],
            'topProductsChart' => [
                'labels' => $topFive->pluck('name_km')->values(),
                'values' => $topFive->pluck('sold_qty')->map(fn($v) => (int) ($v ?? 0))->values(),
            ],
        ]);
    }
}