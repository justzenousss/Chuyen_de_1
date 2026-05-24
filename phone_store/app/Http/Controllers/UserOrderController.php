<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::withCount('items')
            ->where('user_id', Auth::id())
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('id', $keyword)
                    ->orWhere('customer_name', 'like', '%' . $keyword . '%')
                    ->orWhere('phone', 'like', '%' . $keyword . '%');
            });
        }

        $orders = $query->paginate(8)->withQueryString();

        $statuses = [
            'Chờ xác nhận',
            'Đã xác nhận',
            'Đang giao',
            'Hoàn thành',
            'Đã hủy',
        ];

        return view('orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        $order->load('items.product', 'user');

        return view('orders.show', compact('order'));
    }
}