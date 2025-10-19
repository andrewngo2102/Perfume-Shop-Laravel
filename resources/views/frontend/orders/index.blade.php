@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container my-5">
    <div class="orders-index">
        <h1 class="mb-4">{{ $title }}</h1>

        @if($orders->isEmpty())
            <div class="text-center p-5 border rounded empty-orders-message">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <p class="lead">Bạn chưa có đơn hàng nào.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
            </div>
        @else
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã đơn hàng</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->don_hang_id }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') }}</td>
                                    <td>{{ number_format($order->tong_thanh_toan, 0, ',', '.') }}₫</td>
                                    <td><span class="badge bg-primary">{{ $order->status ? $order->status->ten_trang_thai : 'N/A' }}</span></td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->don_hang_id) }}" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
