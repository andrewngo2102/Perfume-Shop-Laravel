@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Đơn hàng</a></li>
        <li class="breadcrumb-item active">Chi tiết</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle me-1"></i>
            Thông tin đơn hàng
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>Trạng thái đơn hàng:</strong> {{ $order->status->ten_trang_thai ?? 'N/A' }}<br>
                    <strong>Trạng thái thanh toán:</strong> {{ $order->paymentStatus->ten_trang_thai_tt ?? 'N/A' }}<br>
                    <strong>Phương thức thanh toán:</strong> {{ $order->paymentMethod->ten_pttt ?? 'N/A' }}<br>
                    <strong>Phương thức vận chuyển:</strong> {{ $order->shippingMethod->ten_ptvc ?? 'N/A' }}<br>
                    <strong>Đơn vị vận chuyển:</strong> {{ $order->shippingUnit->ten_dvvc ?? 'N/A' }}<br>
                    <strong>Mã vận đơn:</strong> {{ $order->ma_van_don ?? 'N/A' }}<br>
                    <strong>Ngày đặt:</strong> {{ $order->ngay_dat }}<br>
                    <strong>Ngày cập nhật:</strong> {{ $order->ngay_cap_nhat }}<br>
                </div>
                <div class="col-md-6">
                    <h5>Thông tin khách hàng</h5>
                    <strong>Họ tên:</strong> {{ $order->user->ho_ten ?? 'N/A' }}<br>
                    <strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}<br>
                    <strong>Số điện thoại:</strong> {{ $order->user->so_dien_thoai ?? 'N/A' }}<br>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-map-marker-alt me-1"></i>
            Địa chỉ giao hàng
        </div>
        <div class="card-body">
            @if($address)
                <p>
                    {{ $address->ho_ten_nguoi_nhan }}<br>
                    {{ $address->so_dien_thoai_nguoi_nhan }}<br>
                    {{ $address->dia_chi_cu_the }}, {{ $address->phuong_xa }}, {{ $address->quan_huyen }}, {{ $address->tinh_thanh }}
                </p>
            @else
                <p>Không có địa chỉ giao hàng cụ thể.</p>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-list me-1"></i>
            Chi tiết sản phẩm
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Dung tích</th>
                        <th>Mã SKU</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td>{{ $item->variant->product->ten_san_pham ?? 'N/A' }}</td>
                        <td>{{ $item->variant->dung_tich ?? 'N/A' }}</td>
                        <td>{{ $item->variant->ma_sku ?? 'N/A' }}</td>
                        <td>{{ $item->so_luong }}</td>
                        <td>{{ number_format($item->don_gia) }} VND</td>
                        <td>{{ number_format($item->don_gia * $item->so_luong) }} VND</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">Không có sản phẩm nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-credit-card me-1"></i>
            Thông tin thanh toán & vận chuyển
        </div>
        <div class="card-body">
            <p><strong>Tổng tiền hàng:</strong> {{ number_format($order->tong_tien_hang) }} VND</p>
            <p><strong>Phí vận chuyển:</strong> {{ number_format($order->phi_van_chuyen) }} VND</p>
            <p><strong>Giảm giá:</strong> {{ number_format($order->giam_gia) }} VND</p>
            <p><strong>Tổng thanh toán:</strong> {{ number_format($order->tong_thanh_toan) }} VND</p>
            @if($order->ghi_chu)
                <p><strong>Ghi chú:</strong> {{ nl2br($order->ghi_chu) }}</p>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Cập nhật trạng thái
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form method="POST" action="{{ route('admin.orders.updateStatus') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->don_hang_id }}">
                        <div class="mb-3">
                            <label for="trang_thai_don_hang_id" class="form-label">Trạng thái đơn hàng</label>
                            <select name="trang_thai_don_hang_id" class="form-control" required>
                                @foreach(\App\Models\Status::all() as $status)
                                <option value="{{ $status->trang_thai_don_hang_id }}" {{ $order->trang_thai_don_hang_id == $status->trang_thai_don_hang_id ? 'selected' : '' }}>{{ $status->ten_trang_thai }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ma_van_don" class="form-label">Mã vận đơn</label>
                            <input type="text" name="ma_van_don" class="form-control" value="{{ $order->ma_van_don }}">
                        </div>
                        <div class="mb-3">
                            <label for="don_vi_van_chuyen_id" class="form-label">Đơn vị vận chuyển</label>
                                <select name="don_vi_van_chuyen_id" class="form-control">
                                    <option value="">Chọn đơn vị</option>
                                    @if(class_exists(\App\Models\ShippingUnit::class))
                                        @foreach(\App\Models\ShippingUnit::all() as $unit)
                                        <option value="{{ $unit->don_vi_van_chuyen_id }}" {{ $order->don_vi_van_chuyen_id == $unit->don_vi_van_chuyen_id ? 'selected' : '' }}>{{ $unit->ten_dvvc }}</option>
                                        @endforeach
                                    @else
                                        <option value="">Không có đơn vị vận chuyển</option>
                                    @endif
                                </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Cập nhật trạng thái đơn</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <form method="POST" action="{{ route('admin.orders.updatePayment') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->don_hang_id }}">
                        <div class="mb-3">
                            <label for="trang_thai_thanh_toan_id" class="form-label">Trạng thái thanh toán</label>
                            <select name="trang_thai_thanh_toan_id" class="form-control" required>
                                @foreach(\App\Models\PaymentStatus::all() as $pstatus)
                                <option value="{{ $pstatus->trang_thai_thanh_toan_id }}" {{ $order->trang_thai_thanh_toan_id == $pstatus->trang_thai_thanh_toan_id ? 'selected' : '' }}>{{ $pstatus->ten_trang_thai_tt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Cập nhật trạng thái thanh toán</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Quay lại danh sách đơn hàng</a>
</div>
@endsection
