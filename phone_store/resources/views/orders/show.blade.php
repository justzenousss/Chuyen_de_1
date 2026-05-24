@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Chi tiết đơn hàng #{{ $order->id }}</h2>
            <p class="text-muted mb-0">Xem thông tin sản phẩm, địa chỉ nhận hàng và trạng thái đơn hàng.</p>
        </div>

        <a href="{{ route('orders.index') }}" class="btn btn-outline-dark rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại
        </a>
    </div>

    @php
        $statusClass = match($order->status) {
            'Chờ xác nhận' => 'bg-warning-subtle text-warning-emphasis',
            'Đã xác nhận' => 'bg-primary-subtle text-primary-emphasis',
            'Đang giao' => 'bg-info-subtle text-info-emphasis',
            'Hoàn thành' => 'bg-success-subtle text-success-emphasis',
            'Đã hủy' => 'bg-danger-subtle text-danger-emphasis',
            default => 'bg-secondary-subtle text-secondary-emphasis',
        };
    @endphp

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white p-4 border-bottom">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-box-seam me-2 text-warning"></i>
                        Sản phẩm trong đơn
                    </h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item->product)
                                                    <img src="{{ $item->product->image_url }}"
                                                         alt="{{ $item->product->name }}"
                                                         style="width: 58px; height: 58px; object-fit: cover;"
                                                         class="rounded-3 border">
                                                @else
                                                    <div class="rounded-3 border d-flex align-items-center justify-content-center bg-light"
                                                         style="width: 58px; height: 58px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                @endif

                                                <div>
                                                    <div class="fw-bold">
                                                        {{ $item->product->name ?? 'Sản phẩm đã xóa' }}
                                                    </div>

                                                    @if($item->product?->brand)
                                                        <div class="small text-muted">
                                                            {{ $item->product->brand->name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ number_format($item->price, 0, ',', '.') }}đ
                                        </td>

                                        <td>
                                            x{{ $item->quantity }}
                                        </td>

                                        <td class="text-end pe-4 fw-bold text-danger">
                                            {{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold ps-4">
                                        Tổng tiền:
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-danger fs-5">
                                        {{ number_format($order->total_price, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-receipt me-2 text-warning"></i>
                        Thông tin đơn hàng
                    </h5>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Mã đơn</span>
                        <strong>#{{ $order->id }}</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Ngày đặt</span>
                        <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Trạng thái</span>
                        <span class="badge rounded-pill px-3 py-2 {{ $statusClass }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <span class="text-muted">Tổng tiền</span>
                        <strong class="text-danger">
                            {{ number_format($order->total_price, 0, ',', '.') }}đ
                        </strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-truck me-2 text-warning"></i>
                        Thông tin nhận hàng
                    </h5>

                    <p class="mb-2">
                        <strong>Họ tên:</strong>
                        {{ $order->customer_name }}
                    </p>

                    <p class="mb-2">
                        <strong>Email:</strong>
                        {{ $order->email }}
                    </p>

                    <p class="mb-2">
                        <strong>Số điện thoại:</strong>
                        {{ $order->phone }}
                    </p>

                    <p class="mb-2">
                        <strong>Địa chỉ:</strong>
                        {{ $order->address }}
                    </p>

                    <p class="mb-0">
                        <strong>Ghi chú:</strong>
                        {{ $order->note ?: 'Không có' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection