<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Thống kê tổng quan
        $totalProducts = Product::count();
        $totalBrands = Brand::count();
        $totalOrders = Order::count();
        $totalUsers = User::where('role', 'user')->count();

        // Thống kê đơn hàng theo trạng thái
        $pendingOrders = Order::where('status', 'Chờ xác nhận')->count();
        $confirmedOrders = Order::where('status', 'Đã xác nhận')->count();
        $shippingOrders = Order::where('status', 'Đang giao')->count();
        $completedOrders = Order::where('status', 'Hoàn thành')->count();
        $cancelledOrders = Order::where('status', 'Đã hủy')->count();

        // Doanh thu chỉ tính đơn hoàn thành
        $totalRevenue = Order::where('status', 'Hoàn thành')->sum('total_price');

        $todayRevenue = Order::where('status', 'Hoàn thành')
            ->whereDate('created_at', today())
            ->sum('total_price');

        $monthRevenue = Order::where('status', 'Hoàn thành')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');

        // Số sản phẩm sắp hết hàng
        $lowStockCount = Product::where('quantity', '<=', 5)->count();

        // Tổng số sản phẩm đã bán từ các đơn hoàn thành
        $soldProducts = OrderItem::whereHas('order', function ($query) {
                $query->where('status', 'Hoàn thành');
            })
            ->sum('quantity');

        // Đơn hàng mới nhất
        $latestOrders = Order::with('user')
            ->latest()
            ->take(7)
            ->get();

        // Sản phẩm sắp hết hàng
        $lowStockProducts = Product::with('brand')
            ->where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->take(7)
            ->get();

        // Sản phẩm bán chạy
        $topProducts = OrderItem::select(
                'products.id',
                'products.name',
                'products.image',
                'products.price',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'Hoàn thành')
            ->groupBy('products.id', 'products.name', 'products.image', 'products.price')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Dữ liệu biểu đồ doanh thu 6 tháng gần nhất
        $revenueLabels = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $revenueLabels[] = 'Tháng ' . $date->format('m/Y');

            $revenueData[] = (float) Order::where('status', 'Hoàn thành')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total_price');
        }

        // Dữ liệu biểu đồ đơn hàng theo trạng thái
        $orderStatusLabels = [
            'Chờ xác nhận',
            'Đã xác nhận',
            'Đang giao',
            'Hoàn thành',
            'Đã hủy',
        ];

        $orderStatusData = [
            $pendingOrders,
            $confirmedOrders,
            $shippingOrders,
            $completedOrders,
            $cancelledOrders,
        ];

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalBrands',
            'totalOrders',
            'totalUsers',
            'pendingOrders',
            'confirmedOrders',
            'shippingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalRevenue',
            'todayRevenue',
            'monthRevenue',
            'lowStockCount',
            'soldProducts',
            'latestOrders',
            'lowStockProducts',
            'topProducts',
            'revenueLabels',
            'revenueData',
            'orderStatusLabels',
            'orderStatusData'
        ));
    }
}