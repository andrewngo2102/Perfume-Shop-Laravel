@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container my-5">
    <div class="order-detail">
        <h1 class="mb-4">{{ $title }}</h1>

        <!-- Thông tin đơn hàng -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Thông tin đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Mã đơn hàng:</strong> #{{ $order->don_hang_id }}</p>
                        <p><strong>Ngày đặt:</strong> {{ \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') }}</p>
                        <p><strong>Trạng thái đơn hàng:</strong> <span class="badge bg-primary">{{ $order->status->ten_trang_thai ?? 'N/A' }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Trạng thái thanh toán:</strong> <span class="badge bg-success">{{ $order->paymentStatus->ten_trang_thai ?? 'N/A' }}</span></p>
                        <p><strong>Phương thức thanh toán:</strong> {{ $order->paymentMethod->ten_phuong_thuc ?? 'N/A' }}</p>
                        <p><strong>Phương thức vận chuyển:</strong> {{ $order->shippingMethod->ten_phuong_thuc ?? 'N/A' }}</p>
                    </div>
                </div>
                @if($order->ghi_chu)
                    <p><strong>Ghi chú:</strong> {{ $order->ghi_chu }}</p>
                @endif
            </div>
        </div>

        <!-- Sản phẩm -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Sản phẩm đã đặt</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Biến thể</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->product->images->first() ? asset($item->product->images->first()->duong_dan_anh) : asset('images/placeholder.jpg') }}" alt="{{ $item->product->ten_san_pham }}" class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                        <div>
                                            <h6 class="mb-0">{{ $item->product->ten_san_pham }}</h6>
                                            <small class="text-muted">{{ $item->product->brand ? $item->product->brand->ten_thuong_hieu : '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->variant->ten_bien_the ?? 'N/A' }}</td>
                                <td>{{ $item->so_luong }}</td>
                                <td>{{ number_format($item->gia, 0, ',', '.') }}₫</td>
                                <td><strong>{{ number_format($item->so_luong * $item->gia, 0, ',', '.') }}₫</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Địa chỉ giao hàng -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Địa chỉ giao hàng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Họ tên:</strong> {{ $order->ho_ten_nguoi_nhan }}</p>
                        <p><strong>Số điện thoại:</strong> {{ $order->so_dien_thoai_nguoi_nhan }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Địa chỉ:</strong></p>
                        <address class="mb-0">
                            {{ $order->dia_chi_cu_the }}
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tóm tắt thanh toán -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tóm tắt thanh toán</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tổng tiền hàng:</strong> {{ number_format($order->tong_tien_hang, 0, ',', '.') }}₫</p>
                        <p><strong>Phí vận chuyển:</strong> {{ number_format($order->phi_van_chuyen, 0, ',', '.') }}₫</p>
                        <p><strong>Giảm giá:</strong> {{ number_format($order->giam_gia, 0, ',', '.') }}₫</p>
                    </div>
                    <div class="col-md-6">
                        <h4 class="text-primary"><strong>Tổng thanh toán: {{ number_format($order->tong_thanh_toan, 0, ',', '.') }}₫</strong></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-4 text-center">
            <a href="{{ route('user.profile') }}#orders" class="btn btn-outline-primary me-2">Quay lại danh sách đơn hàng</a>
            <a href="{{ url('/') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    </div>
</div>
@endsection
