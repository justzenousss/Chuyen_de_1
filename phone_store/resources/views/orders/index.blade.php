@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Lịch sử đơn hàng</h2>
            <p class="text-muted mb-0">Theo dõi các đơn hàng bạn đã đặt tại Phone Store.</p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-warning rounded-pill px-4">
            <i class="bi bi-bag-plus me-1"></i>
            Tiếp tục mua sắm
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('orders.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label class="form-label fw-semibold">Tìm kiếm</label>
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Nhập mã đơn, tên hoặc số điện thoại..."
                           value="{{ request('keyword') }}">
                </div>

                <div class="col-lg-4">
                    <label class="form-label fw-semibold">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Lọc
                    </button>

                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white p-4 border-bottom">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2 text-warning"></i>
                Danh sách đơn hàng
            </h5>
        </div>

        <div class="card-body p-0">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Số sản phẩm</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th class="text-end pe-4">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($orders as $order)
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

                                <tr>
                                    <td class="ps-4 fw-bold">#{{ $order->id }}</td>

                                    <td>
                                        <div class="fw-semibold">{{ $order->created_at->format('d/m/Y') }}</div>
                                        <div class="small text-muted">{{ $order->created_at->format('H:i') }}</div>
                                    </td>

                                    <td>
                                        {{ $order->items_count }} sản phẩm
                                    </td>

                                    <td class="fw-bold text-danger">
                                        {{ number_format($order->total_price, 0, ',', '.') }}đ
                                    </td>

                                    <td>
                                        <span class="badge rounded-pill px-3 py-2 {{ $statusClass }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                            Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 56px;"></i>
                    <h5 class="fw-bold mt-3">Chưa có đơn hàng nào</h5>
                    <p class="text-muted mb-4">Bạn chưa đặt đơn hàng nào tại Phone Store.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-warning rounded-pill px-4">
                        Mua sắm ngay
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection