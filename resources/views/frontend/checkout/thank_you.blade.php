@extends('layouts.app')

@section('title', 'Đặt hàng thành công!')

@section('content')
<!-- Canvas cho hiệu ứng pháo hoa -->
<canvas id="fireworks-canvas"></canvas>

<div class="thank-you-page">
    <div class="container">
        @if (!$order)
            <div class="thank-you-card error-card">
                <div class="thank-you-header">
                    <div class="icon-wrapper error">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h1 class="thank-you-title">Không tìm thấy đơn hàng</h1>
                    <p class="thank-you-subtitle">Rất tiếc, chúng tôi không thể tìm thấy thông tin đơn hàng của bạn. Vui lòng kiểm tra lại hoặc liên hệ bộ phận hỗ trợ.</p>
                </div>
                <div class="thank-you-actions">
                    <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i> Quay lại trang chủ
                    </a>
                </div>
            </div>
        @else
            <div class="thank-you-card">
                <div class="thank-you-header">
                    <div class="icon-wrapper success">
                        <i class="fas fa-check"></i>
                    </div>
                    <h1 class="thank-you-title">Cảm ơn bạn đã đặt hàng!</h1>
                    <p class="thank-you-subtitle">Đơn hàng của bạn đã được tiếp nhận và đang được xử lý. Chúng tôi sẽ sớm liên hệ với bạn.</p>
                </div>

                <!-- Tóm tắt đơn hàng -->
                <div class="order-summary-box">
                    <div>
                        <span>Mã đơn hàng</span>
                        <strong>#{{ $order->don_hang_id }}</strong>
                    </div>
                    <div>
                        <span>Ngày đặt</span>
                        <strong>{{ \Carbon\Carbon::parse($order->ngay_dat ?? now())->format('d/m/Y H:i') }}</strong>
                    </div>
                    <div>
                        <span>Trạng thái</span>
                        <strong class="status-badge status-pending">{{ $order->status?->ten_trang_thai ?? 'Đang xử lý' }}</strong>
                    </div>
                </div>

                <div class="order-details-grid">
                    <!-- Thông tin giao hàng -->
                    <div class="customer-info">
                        <h5 class="details-title"><i class="fas fa-truck"></i> Thông tin giao hàng</h5>
                        <p>
                            <strong>Người nhận:</strong> {{ $order->address?->ho_ten_nguoi_nhan ?? $order->user?->ho_ten ?? 'Chưa có thông tin' }}<br>
                            <strong>Điện thoại:</strong> {{ $order->address?->so_dien_thoai_nguoi_nhan ?? 'Chưa có thông tin' }}<br>
                            <strong>Địa chỉ:</strong> 
                            @php
                                $addressParts = [];
                                if ($order->address) {
                                    if ($order->address->dia_chi_cu_the) $addressParts[] = $order->address->dia_chi_cu_the;
                                    if ($order->address->phuong_xa) $addressParts[] = $order->address->phuong_xa;
                                    if ($order->address->quan_huyen) $addressParts[] = $order->address->quan_huyen;
                                    if ($order->address->tinh_thanh) $addressParts[] = $order->address->tinh_thanh;
                                }
                                $fullAddress = !empty($addressParts) ? implode(', ', $addressParts) : 'Chưa có thông tin';
                            @endphp
                            {{ $fullAddress }}
                        </p>
                        @if (!empty($order->ghi_chu))
                            <p class="note"><strong>Ghi chú:</strong> {{ $order->ghi_chu }}</p>
                        @endif
                    </div>

                    <!-- Tổng quan thanh toán -->
                    <div class="order-totals">
                        <h5 class="details-title"><i class="fas fa-file-invoice-dollar"></i> Tổng quan thanh toán</h5>
                        <table class="table-totals">
                            <tr>
                                <td>Tổng tiền hàng:</td>
                                <td class="text-end">{{ number_format($order->tong_tien_hang ?? 0, 0, ',', '.') }}₫</td>
                            </tr>
                            <tr>
                                <td>Phí vận chuyển:</td>
                                <td class="text-end">{{ number_format($order->phi_van_chuyen ?? 0, 0, ',', '.') }}₫</td>
                            </tr>
                            @if (!empty($order->giam_gia))
                                <tr>
                                    <td>Giảm giá:</td>
                                    <td class="text-end discount">-{{ number_format($order->giam_gia, 0, ',', '.') }}₫</td>
                                </tr>
                            @endif
                            <tr class="grand-total">
                                <td><strong>Tổng cộng:</strong></td>
                                <td class="text-end"><strong>{{ number_format($order->tong_thanh_toan ?? 0, 0, ',', '.') }}₫</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Chi tiết sản phẩm -->
                <div class="order-items-details">
                    <h5 class="details-title"><i class="fas fa-box-open"></i> Chi tiết sản phẩm</h5>
                    <div class="table-responsive">
                        <table class="table order-items-table">
                            <thead>
                                <tr>
                                    <th colspan="2">Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->items as $item)
                                    @if($item->variant && $item->variant->product)
                                        <tr>
                                            <td style="width: 80px;">
                                                @php
                                                    $mainImage = $item->variant->product->images->first();
                                                    if ($mainImage && $mainImage->duong_dan_anh) {
                                                        $imageUrl = url('uploads/products/' . $mainImage->duong_dan_anh);
                                                    } else {
                                                        $imageUrl = 'https://placehold.co/80x80/f8f9fa/212529?text=Image';
                                                    }
                                                @endphp
                                                <img src="{{ $imageUrl }}"
                                                     alt="{{ $item->variant->product->ten_san_pham }}"
                                                     class="img-fluid rounded">
                                            </td>
                                            <td>
                                                <span class="product-name">{{ $item->variant->product->ten_san_pham }}</span>
                                                <small class="product-variant d-block text-muted">({{ $item->variant->dung_tich ?? 'N/A' }})</small>
                                            </td>
                                            <td class="text-center">{{ $item->so_luong }}</td>
                                            <td class="text-end"><strong>{{ number_format($item->don_gia * $item->so_luong, 0, ',', '.') }}₫</strong></td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Không có sản phẩm nào trong đơn hàng.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions -->
                <div class="thank-you-actions">
                    <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i> Tiếp tục mua sắm
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-receipt me-2"></i> Xem lịch sử đơn hàng
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
