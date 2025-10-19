@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4" style="background: linear-gradient(135deg, #001f3f 0%, #003366 100%); color: #fff; border: none;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1">{{ $today->so_don_hom_nay }}</h5>
                            <p class="mb-0 opacity-75">Đơn hàng hôm nay</p>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small class="text-warning">{{ number_format($today->doanh_thu_hom_nay) }} VND</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4" style="background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%); color: #001f3f; border: none;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1">{{ $month->so_don_thang }}</h5>
                            <p class="mb-0 opacity-75">Đơn hàng tháng này</p>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small class="text-primary">{{ number_format($month->doanh_thu_thang) }} VND</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4" style="background: linear-gradient(135deg, #198754 0%, #28a745 100%); color: #fff; border: none;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1">{{ $newUsers }}</h5>
                            <p class="mb-0 opacity-75">Khách hàng mới</p>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small class="text-light">Trong tháng này</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4" style="background: linear-gradient(135deg, #6f42c1 0%, #8a2be2 100%); color: #fff; border: none;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1">{{ $lowStock->count() }}</h5>
                            <p class="mb-0 opacity-75">Sản phẩm sắp hết</p>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small class="text-warning">Cần nhập hàng</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-box me-1"></i>
            Sản phẩm sắp hết hàng (≤5)
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng tồn</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStock as $item)
                    <tr>
                        <td>{{ $item->product->ten_san_pham ?? 'N/A' }}</td>
                        <td>{{ $item->so_luong_ton }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2">Không có sản phẩm nào sắp hết hàng.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-1"></i>
            Đơn hàng gần đây
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->don_hang_id }}</td>
                        <td>{{ $order->user->ho_ten ?? 'N/A' }}</td>
                        <td>{{ $order->status->ten_trang_thai ?? 'N/A' }}</td>
                        <td>{{ $order->paymentStatus->ten_trang_thai_tt ?? 'N/A' }}</td>
                        <td>{{ number_format($order->tong_thanh_toan) }} VND</td>
                        <td>{{ $order->ngay_dat }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">Không có đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-line me-1"></i>
            Doanh thu 12 tháng gần nhất
        </div>
        <div class="card-body">
            <canvas id="revenueChart" width="100%" height="40"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueData = JSON.parse('@json($revenueByMonth)');
    const labels = revenueData.map(item => item.thang);
    const data = revenueData.map(item => item.doanh_thu);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (VND)',
                data: data,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
