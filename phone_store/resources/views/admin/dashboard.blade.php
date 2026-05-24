@extends('layouts.app')

@section('title', 'Dashboard quản trị')

@push('styles')
<style>
    .admin-dashboard {
        padding: 32px 0 48px;
    }

    .dashboard-hero {
        background:
            radial-gradient(circle at top left, rgba(255, 193, 7, 0.24), transparent 28%),
            radial-gradient(circle at bottom right, rgba(13, 110, 253, 0.22), transparent 30%),
            linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
        position: relative;
        overflow: hidden;
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -80px;
        top: -80px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .dashboard-hero h2 {
        font-weight: 800;
        margin-bottom: 8px;
    }

    .dashboard-hero p {
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 0;
    }

    .dashboard-action {
        border-radius: 999px;
        font-weight: 600;
        padding: 10px 18px;
    }

    .stat-card {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
        transition: 0.25s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.14);
    }

    .stat-card-body {
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .stat-label {
        color: #64748b;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 26px;
        line-height: 1.1;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0;
    }

    .stat-note {
        font-size: 13px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .bg-soft-primary {
        background: rgba(13, 110, 253, 0.12);
        color: #0d6efd;
    }

    .bg-soft-success {
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
    }

    .bg-soft-warning {
        background: rgba(255, 193, 7, 0.18);
        color: #b58100;
    }

    .bg-soft-danger {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
    }

    .bg-soft-dark {
        background: rgba(15, 23, 42, 0.1);
        color: #0f172a;
    }

    .section-card {
        border: 0;
        border-radius: 24px;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .section-card .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        padding: 18px 22px;
    }

    .section-card .card-header h5 {
        font-weight: 800;
        margin-bottom: 0;
        color: #0f172a;
    }

    .table thead th {
        color: #64748b;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }

    .status-badge {
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: rgba(255, 193, 7, 0.18);
        color: #9a6a00;
    }

    .status-confirmed {
        background: rgba(13, 110, 253, 0.12);
        color: #0d6efd;
    }

    .status-shipping {
        background: rgba(102, 16, 242, 0.12);
        color: #6610f2;
    }

    .status-completed {
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
    }

    .status-cancelled {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
    }

    .product-mini-img {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .empty-box {
        padding: 42px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .chart-box {
        height: 320px;
        position: relative;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border-radius: 18px;
        text-decoration: none;
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        transition: 0.25s ease;
    }

    .quick-link:hover {
        background: #0f172a;
        color: #fff;
        transform: translateY(-2px);
    }

    .quick-link i {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: #0f172a;
        font-size: 20px;
    }

    @media (max-width: 768px) {
        .dashboard-hero {
            padding: 24px;
        }

        .chart-box {
            height: 260px;
        }

        .stat-value {
            font-size: 22px;
        }
    }
    .status-badge-dropdown {
    display: inline-block;
}

.status-badge-btn {
    border: none;
    cursor: pointer;
    min-width: 132px;
    text-align: center;
}

.status-badge-btn.dropdown-toggle::after {
    margin-left: 7px;
    vertical-align: middle;
    border-top-width: 0.32em;
    border-right-width: 0.32em;
    border-left-width: 0.32em;
}

.status-badge-btn:hover {
    filter: brightness(0.96);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.1);
}

.compact-status-menu {
    border: 0;
    border-radius: 14px;
    padding: 6px;
    min-width: 155px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
}

.compact-status-item {
    min-height: 34px;
    border-radius: 10px;
    padding: 7px 10px;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.compact-status-item:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.compact-status-item.active {
    background: #eef2ff;
    color: #1d4ed8;
}

.compact-status-item.active i {
    font-size: 14px;
}
</style>
@endpush

@section('content')
<div class="admin-dashboard">
    <div class="container">
        <div class="dashboard-hero mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 position-relative">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-speedometer2 me-1"></i>
                        Admin Dashboard
                    </span>

                    <h2>Xin chào, {{ auth()->user()->name }}</h2>
                    <p>
                        Theo dõi tình hình kinh doanh, quản lý sản phẩm, đơn hàng và kiểm soát hoạt động của cửa hàng.
                    </p>
                </div>

                <div class="col-lg-5 position-relative">
                    <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light dashboard-action">
                            <i class="bi bi-box-seam me-1"></i>
                            Sản phẩm
                        </a>

                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light dashboard-action">
                            <i class="bi bi-receipt me-1"></i>
                            Đơn hàng
                        </a>

                       
                    </div>
                </div>
            </div>
        </div>

        {{-- Thống kê chính --}}
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card main-stat-card">
            <div class="stat-card-body">
                <div class="stat-icon bg-soft-success">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <div class="stat-label">Tổng doanh thu</div>
                    <h3 class="stat-value">{{ number_format($totalRevenue, 0, ',', '.') }}đ</h3>
                    <div class="stat-note">
                        Tháng này: {{ number_format($monthRevenue, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card main-stat-card">
            <div class="stat-card-body">
                <div class="stat-icon bg-soft-primary">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <div>
                    <div class="stat-label">Đơn hàng</div>
                    <h3 class="stat-value">{{ number_format($totalOrders) }}</h3>
                    <div class="stat-note">
                        {{ number_format($pendingOrders) }} đơn chờ xác nhận
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card main-stat-card">
            <div class="stat-card-body">
                <div class="stat-icon bg-soft-warning">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div>
                    <div class="stat-label">Sản phẩm</div>
                    <h3 class="stat-value">{{ number_format($totalProducts) }}</h3>
                    <div class="stat-note">
                        {{ number_format($lowStockCount) }} sản phẩm sắp hết hàng
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card main-stat-card">
            <div class="stat-card-body">
                <div class="stat-icon bg-soft-danger">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <div class="stat-label">Người dùng</div>
                    <h3 class="stat-value">{{ number_format($totalUsers) }}</h3>
                    <div class="stat-note">
                        Khách hàng đã đăng ký
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


        {{-- Biểu đồ --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card section-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>
                            <i class="bi bi-graph-up-arrow me-2 text-success"></i>
                            Doanh thu 6 tháng gần nhất
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="chart-box">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card section-card h-100">
                    <div class="card-header">
                        <h5>
                            <i class="bi bi-pie-chart me-2 text-primary"></i>
                            Tỉ lệ trạng thái đơn
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="chart-box">
                            <canvas id="orderStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bảng dữ liệu --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card section-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>
                            <i class="bi bi-clock-history me-2 text-warning"></i>
                            Đơn hàng mới nhất
                        </h5>

                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark rounded-pill">
                            Xem tất cả
                        </a>
                    </div>

                    <div class="card-body p-0">
                        @if($latestOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Mã đơn</th>
                                            <th>Khách hàng</th>
                                            <th>Ngày đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Trạng thái</th>
                                            <th class="text-end pe-4">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($latestOrders as $order)
                                            @php
                                                $statusClass = match($order->status) {
                                                    'Chờ xác nhận' => 'status-pending',
                                                    'Đã xác nhận' => 'status-confirmed',
                                                    'Đang giao' => 'status-shipping',
                                                    'Hoàn thành' => 'status-completed',
                                                    'Đã hủy' => 'status-cancelled',
                                                    default => 'status-pending',
                                                };
                                            @endphp

                                            <tr>
                                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                                <td>
                                                    <div class="fw-semibold">{{ $order->customer_name }}</div>
                                                    <div class="small text-muted">{{ $order->phone }}</div>
                                                </td>
                                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="fw-bold text-danger">
                                                    {{ number_format($order->total_price, 0, ',', '.') }}đ
                                                </td>
                                                <td>
    <div class="dropdown status-badge-dropdown">
        <button class="status-badge {{ $statusClass }} status-badge-btn dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            {{ $order->status }}
        </button>

        <ul class="dropdown-menu compact-status-menu">
            @foreach(['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'] as $status)
                <li>
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="{{ $status }}">

                        <button type="submit"
                                class="dropdown-item compact-status-item {{ $order->status == $status ? 'active' : '' }}">
                            <span>{{ $status }}</span>

                            @if($order->status == $status)
                                <i class="bi bi-check2"></i>
                            @endif
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</td>
                                                <td class="text-end pe-4">
                                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark rounded-pill">
                                                        Chi tiết
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-box">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Chưa có đơn hàng nào.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card section-card h-100">
                    <div class="card-header">
                        <h5>
                            <i class="bi bi-exclamation-triangle me-2 text-danger"></i>
                            Sản phẩm sắp hết hàng
                        </h5>
                    </div>

                    <div class="card-body">
                        @if($lowStockProducts->count() > 0)
                            <div class="d-flex flex-column gap-3">
                                @foreach($lowStockProducts as $product)
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $product->image_url }}" class="product-mini-img" alt="{{ $product->name }}">

                                        <div class="flex-grow-1">
                                            <div class="fw-bold text-truncate">{{ $product->name }}</div>
                                            <div class="small text-muted">
                                                {{ $product->brand->name ?? 'Chưa có hãng' }}
                                            </div>
                                        </div>

                                        <span class="badge rounded-pill {{ $product->quantity == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                            {{ $product->quantity }} còn
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-box">
                                <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>
                                Không có sản phẩm sắp hết hàng.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Sản phẩm bán chạy + Liên kết nhanh --}}
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card section-card h-100">
                    <div class="card-header">
                        <h5>
                            <i class="bi bi-fire me-2 text-danger"></i>
                            Sản phẩm bán chạy
                        </h5>
                    </div>

                    <div class="card-body p-0">
                        @if($topProducts->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Sản phẩm</th>
                                            <th>Giá bán</th>
                                            <th>Đã bán</th>
                                            <th class="text-end pe-4">Doanh thu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topProducts as $product)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ asset('images/' . $product->image) }}" class="product-mini-img" alt="{{ $product->name }}">
                                                        <div class="fw-bold">{{ $product->name }}</div>
                                                    </div>
                                                </td>
                                                <td>{{ number_format($product->price, 0, ',', '.') }}đ</td>
                                                <td>
                                                    <span class="badge bg-dark rounded-pill">
                                                        {{ number_format($product->total_sold) }}
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-danger">
                                                    {{ number_format($product->total_revenue, 0, ',', '.') }}đ
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-box">
                                <i class="bi bi-bar-chart fs-1 d-block mb-2"></i>
                                Chưa có dữ liệu sản phẩm bán chạy.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const revenueLabels = @json($revenueLabels);
    const revenueData = @json($revenueData);

    const orderStatusLabels = @json($orderStatusLabels);
    const orderStatusData = @json($orderStatusData);

    const revenueCanvas = document.getElementById('revenueChart');

    if (revenueCanvas) {
        new Chart(revenueCanvas, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Doanh thu',
                    data: revenueData,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.raw || 0;
                                return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(value) + 'đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + 'đ';
                            }
                        }
                    }
                }
            }
        });
    }

    const orderStatusCanvas = document.getElementById('orderStatusChart');

    if (orderStatusCanvas) {
        new Chart(orderStatusCanvas, {
            type: 'doughnut',
            data: {
                labels: orderStatusLabels,
                datasets: [{
                    label: 'Số đơn',
                    data: orderStatusData,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
</script>
@endpush