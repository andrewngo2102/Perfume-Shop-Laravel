@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<div class="user-orders-page container py-4">
    <h2 class="mb-4">Lịch sử đơn hàng</h2>

    @if(!$orders || (is_object($orders) && $orders->isEmpty()) || (is_array($orders) && count($orders) === 0))
        <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->don_hang_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format($order->tong_thanh_toan ?? 0, 0, ',', '.') }}₫</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $order->trang_thai ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order->don_hang_id) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
