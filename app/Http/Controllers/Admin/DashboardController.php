<?php
// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'     => Product::count(),
            'orders'       => Order::count(),
            'revenue'      => Order::whereIn('status',['confirmed','delivered'])->sum('total'),
            'clients'      => User::where('is_admin', false)->count(),
            'pending'      => Order::where('status','pending')->count(),
            'low_stock'    => Product::where('stock','>',0)->where('stock','<=',5)->count(),
            'out_of_stock' => Product::where('stock',0)->count(),
        ];
        $recentOrders    = Order::with('items')->latest()->take(8)->get();
        $topProducts     = Product::withCount('orderItems')->orderByDesc('order_items_count')->take(5)->get();
        return view('admin.dashboard', compact('stats','recentOrders','topProducts'));
    }
}
