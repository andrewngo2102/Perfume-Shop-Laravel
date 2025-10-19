@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Đơn hàng</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-1"></i>
            Danh sách đơn hàng
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <select name="status_id" class="form-control">
                            <option value="">Tất cả trạng thái đơn</option>
                            @foreach(\App\Models\Status::all() as $status)
                            <option value="{{ $status->trang_thai_don_hang_id }}" {{ request('status_id') == $status->trang_thai_don_hang_id ? 'selected' : '' }}>{{ $status->ten_trang_thai }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="payment_status_id" class="form-control">
                            <option value="">Tất cả trạng thái thanh toán</option>
                            @foreach(\App\Models\PaymentStatus::all() as $pstatus)
                            <option value="{{ $pstatus->trang_thai_thanh_toan_id }}" {{ request('payment_status_id') == $pstatus->trang_thai_thanh_toan_id ? 'selected' : '' }}>{{ $pstatus->ten_trang_thai_tt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Orders Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái đơn</th>
                            <th>Trạng thái thanh toán</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->don_hang_id }}</td>
                            <td>{{ $order->user->ho_ten ?? 'N/A' }}</td>
                            <td>{{ number_format($order->tong_thanh_toan) }} VND</td>
                            <td>{{ $order->status->ten_trang_thai ?? 'N/A' }}</td>
                            <td>{{ $order->paymentStatus->ten_trang_thai_tt ?? 'N/A' }}</td>
                            <td>{{ $order->ngay_dat }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->don_hang_id) }}" class="btn btn-info btn-sm">Xem chi tiết</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">Không có đơn hàng nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
