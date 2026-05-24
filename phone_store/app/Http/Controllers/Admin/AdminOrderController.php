<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::withCount('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('customer_name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%')
                    ->orWhere('phone', 'like', '%' . $keyword . '%');
            });
        }

        $orders = $query->paginate(10);
        $statuses = ['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load('items.product', 'user');

        $statuses = ['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'];

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Chờ xác nhận,Đã xác nhận,Đang giao,Hoàn thành,Đã hủy'],
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with('success', 'Trạng thái đơn hàng không thay đổi.');
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            $order->load('items');

            /*
             * Trường hợp 1:
             * Đơn đang ở trạng thái bình thường, admin chuyển sang "Đã hủy"
             * => cộng lại số lượng sản phẩm vào kho.
             */
            if ($oldStatus !== 'Đã hủy' && $newStatus === 'Đã hủy') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)
                        ->increment('quantity', $item->quantity);
                }
            }

            /*
             * Trường hợp 2:
             * Đơn đang "Đã hủy", admin chuyển lại sang trạng thái khác
             * => phải trừ kho lại.
             */
            if ($oldStatus === 'Đã hủy' && $newStatus !== 'Đã hủy') {
                foreach ($order->items as $item) {
                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'status' => 'Không thể khôi phục đơn vì có sản phẩm không còn tồn tại.',
                        ]);
                    }

                    if ($product->quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => 'Không thể khôi phục đơn vì sản phẩm "' . $product->name . '" không đủ tồn kho.',
                        ]);
                    }

                    $product->decrement('quantity', $item->quantity);
                }
            }

            $order->update([
                'status' => $newStatus,
            ]);
        });

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
    }
}