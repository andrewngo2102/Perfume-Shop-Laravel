@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')

<body>
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">

    <section class="checkout-wrapper">
        <div class="container checkout-page">
            <div class="checkout-hero">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                    <div>
                        <h1>Hoàn tất đơn hàng của bạn</h1>
                        <p>Điền đầy đủ thông tin để chúng tôi có thể giao những mùi hương yêu thích đến tay bạn nhanh chóng nhất.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('checkout.placeOrder') }}" method="POST" id="checkoutForm" class="checkout-form">
                @csrf

                {{-- Thêm thẻ div ẩn để lưu trữ dữ liệu từ server, giúp tránh lỗi linter --}}
                <div id="checkout-data"
                    data-subtotal="{{ (int) $totals['subtotal'] }}"
                    data-discount="{{ (int) $totals['discount'] }}"
                    style="display: none;">
                </div>

                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-7">
                        <div class="d-flex flex-column gap-4">
                            <!-- 1. Thông tin giao hàng -->
                            <div class="checkout-card">
                                <div class="card-header">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Thông tin giao hàng</span>
                                </div>
                                <div class="card-body">
                                    {{-- Hiển thị dropdown chọn địa chỉ nếu người dùng đã đăng nhập và có địa chỉ đã lưu --}}
                                    @if ($addresses && (is_object($addresses) || is_array($addresses)) && (is_object($addresses) ? $addresses->count() > 0 : count($addresses) > 0))
                                    <div class="mb-4">
                                        <label for="addressSelect" class="form-label">Chọn địa chỉ đã lưu</label>
                                        <select id="addressSelect" name="address_id" class="form-select">
                                            <option value="">-- Nhập địa chỉ mới --</option>
                                            @foreach ($addresses as $addr)
                                            <option value="{{ $addr->dia_chi_id }}">
                                                {{ $addr->ho_ten_nguoi_nhan }},
                                                {{ $addr->so_dien_thoai_nguoi_nhan }},
                                                {{ $addr->dia_chi_cu_the }},
                                                {{ $addr->phuong_xa }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    {{-- Form nhập địa chỉ mới --}}
                                    <div id="new-address-fields">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="ho_ten" class="form-label">Họ tên người nhận</label>
                                                <input type="text" id="ho_ten" name="ho_ten" class="form-control" placeholder="VD: Nguyễn Văn A" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                                                <input type="tel" id="so_dien_thoai" name="so_dien_thoai" class="form-control" placeholder="VD: 09xx xxx xxx" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="tinh_thanh" class="form-label">Tỉnh/Thành phố</label>
                                                <input type="text" id="tinh_thanh" name="tinh_thanh" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="quan_huyen" class="form-label">Quận/Huyện</label>
                                                <input type="text" id="quan_huyen" name="quan_huyen" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="phuong_xa" class="form-label">Phường/Xã</label>
                                                <input type="text" id="phuong_xa" name="phuong_xa" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="dia_chi_cu_the" class="form-label">Địa chỉ cụ thể</label>
                                                <input type="text" id="dia_chi_cu_the" name="dia_chi_cu_the" class="form-control" placeholder="Số nhà, tên đường..." required>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <label for="ghi_chu" class="form-label">Ghi chú (tùy chọn)</label>
                                            <textarea id="ghi_chu" name="ghi_chu" class="form-control" rows="2" placeholder="Ví dụ: Giao giờ hành chính"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Phương thức vận chuyển -->
                            <div class="checkout-card">
                                <div class="card-header">
                                    <i class="fas fa-truck"></i>
                                    <span>Phương thức vận chuyển</span>
                                </div>
                                <div class="card-body">
                                    @forelse ($shippingMethods as $i => $sm)
                                    <div class="form-check d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <input class="form-check-input"
                                                type="radio"
                                                name="shipping_method"
                                                value="{{ $sm->phuong_thuc_van_chuyen_id }}"
                                                id="ship{{ $sm->phuong_thuc_van_chuyen_id }}"
                                                data-fee="{{ $sm->phi_van_chuyen }}"
                                                @if ($i===0) checked @endif>
                                            <label class="form-check-label" for="ship{{ $sm->phuong_thuc_van_chuyen_id }}">
                                                <strong>{{ $sm->ten_phuong_thuc_vc }}</strong>
                                            </label>
                                        </div>
                                        <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                                            {{ number_format($sm->phi_van_chuyen, 0, ',', '.') }}₫
                                        </span>
                                    </div>
                                    @empty
                                    <p class="mb-0 text-muted">Không có phương thức vận chuyển nào khả dụng.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- 3. Phương thức thanh toán -->
                            <div class="checkout-card">
                                <div class="card-header">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Phương thức thanh toán</span>
                                </div>
                                <div class="card-body">
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input" type="radio" name="payment_method" value="1" id="cod" checked>
                                        <label class="form-check-label" for="cod">Thanh toán khi nhận hàng (COD)</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input" type="radio" name="payment_method" value="2" id="bank">
                                        <label class="form-check-label" for="bank">Chuyển khoản ngân hàng</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input" type="radio" name="payment_method" value="3" id="momo">
                                        <label class="form-check-label" for="momo">Ví MoMo</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-3 mb-0">
                                        <input class="form-check-input" type="radio" name="payment_method" value="4" id="vnpay">
                                        <label class="form-check-label" for="vnpay">VNPay</label>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="checkout-card order-summary-card">
                            <div class="card-header">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Đơn hàng của bạn</span>
                            </div>
                            <div class="card-body">
                                <div class="order-items-list mb-4">
                                    @forelse ($cart['items'] as $item)
                                    <div class="summary-item d-flex align-items-center gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="56" height="56" style="object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <p class="mb-0 item-name">{{ $item['name'] }}</p>
                                            <small class="text-muted">Số lượng: {{ $item['quantity'] }}</small>
                                        </div>
                                        <span class="item-total">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}₫</span>
                                    </div>
                                    @empty
                                    <p class="text-center text-muted mb-0">Giỏ hàng của bạn đang trống.</p>
                                    @endforelse
                                </div>
                                <div class="summary-totals">
                                    <div class="summary-item d-flex justify-content-between align-items-center">
                                        <span class="item-name">Tạm tính</span>
                                        <span class="item-total">{{ number_format($totals['subtotal'], 0, ',', '.') }}₫</span>
                                    </div>
                                    <div class="summary-item d-flex justify-content-between align-items-center">
                                        <span class="item-name">Phí vận chuyển</span>
                                        <span class="item-total" id="shipping-fee">{{ number_format($defaultShippingFee, 0, ',', '.') }}₫</span>
                                    </div>
                                    @if ($totals['discount'] > 0)
                                    <div class="summary-item text-danger d-flex justify-content-between align-items-center">
                                        <span class="item-name">Giảm giá</span>
                                        <span class="item-total">-{{ number_format($totals['discount'], 0, ',', '.') }}₫</span>
                                    </div>
                                    @endif
                                    <div class="summary-item grand-total d-flex justify-content-between align-items-center mt-2 pt-3">
                                        <span class="item-name">Tổng thanh toán</span>
                                        <span class="item-total" id="grand-total">{{ number_format($totals['grandTotal'] + $defaultShippingFee, 0, ',', '.') }}₫</span>
                                    </div>
                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn-place-order">
                                            <i class="fas fa-lock"></i>
                                            <span>Đặt hàng ngay</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</body>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        const checkoutDataEl = $('#checkout-data');
        const subtotal = parseInt(checkoutDataEl.data('subtotal')) || 0;
        const discount = parseInt(checkoutDataEl.data('discount')) || 0;

        /**
         * Cập nhật phí vận chuyển và tổng tiền
         * @param {number} shippingFee - Phí vận chuyển
         */
        function updateTotals(shippingFee) {
            let fee = parseInt(shippingFee) || 0;
            console.log('Updating totals. Fee:', fee, 'Subtotal:', subtotal, 'Discount:', discount, 'New total:', subtotal - discount + fee);
            $('#shipping-fee').text(fee.toLocaleString('vi-VN') + '₫');

            let total = subtotal - discount + fee;
            $('#grand-total').text(total.toLocaleString('vi-VN') + '₫');
        }

        /**
         * Lấy thông tin địa chỉ từ server và điền vào form
         * @param {string} addressId - ID của địa chỉ đã lưu
         */
        function fetchAndFillAddress(addressId) {
            $.ajax({
                url: '/checkout/get-address', // URL nên được tạo bằng route() helper nếu có thể
                type: 'POST',
                data: {
                    address_id: addressId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        let d = response.data;
                        $('#ho_ten').val(d.ho_ten_nguoi_nhan || '').prop('readonly', true);
                        $('#so_dien_thoai').val(d.so_dien_thoai_nguoi_nhan || '').prop('readonly', true);
                        $('#tinh_thanh').val(d.tinh_thanh || '').prop('readonly', true);
                        $('#quan_huyen').val(d.quan_huyen || '').prop('readonly', true);
                        $('#phuong_xa').val(d.phuong_xa || '').prop('readonly', true);
                        $('#dia_chi_cu_the').val(d.dia_chi_cu_the || '').prop('readonly', true);

                        // Tắt yêu cầu 'required' khi đã chọn địa chỉ
                        $('#new-address-fields input[required]').prop('required', false);
                    } else {
                        // Cải tiến: Sử dụng toast notification thay vì alert()
                        if (window.App && typeof window.App.showToast === 'function') {
                            window.App.showToast(response.message || 'Không tìm thấy địa chỉ', 'error');
                        } else {
                            alert(response.message || 'Không tìm thấy địa chỉ'); // Fallback
                        }
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                    if (window.App && typeof window.App.showToast === 'function') {
                        window.App.showToast('Lỗi khi tải địa chỉ, vui lòng thử lại.', 'error');
                    }
                }
            });
        }

        // Xử lý sự kiện khi thay đổi phương thức vận chuyển
        $('input[name="shipping_method"]').on('change', function() {
            const fee = $(this).data('fee');
            console.log('Shipping method changed. Selected fee:', fee);
            updateTotals(fee);
        });

        // Cho phép click vào toàn bộ vùng form-check để chọn radio button
        $('.checkout-card .form-check').on('click', function(e) {
            // Bỏ qua nếu click vào input hoặc label (chúng sẽ xử lý tự động)
            if ($(e.target).is('input') || $(e.target).is('label') || $(e.target).closest('label').length) {
                return;
            }

            // Ngăn chặn event bubbling
            e.preventDefault();
            e.stopPropagation();

            // Tìm radio button và kích hoạt nó
            const radio = $(this).find('input[type="radio"]');
            if (radio.length > 0 && !radio.prop('checked')) {
                radio.prop('checked', true).trigger('change');
            }
        });

        // Cập nhật tổng tiền lần đầu khi tải trang
        let defaultShipping = $('input[name="shipping_method"]:checked');
        if (defaultShipping.length > 0) {
            updateTotals(defaultShipping.data('fee'));
        }

        // Xử lý sự kiện khi chọn một địa chỉ đã lưu
        $('#addressSelect').on('change', function() {
            let addressId = $(this).val();
            if (addressId) {
                // Nếu có chọn địa chỉ, tải thông tin và vô hiệu hóa các trường
                fetchAndFillAddress(addressId);
            } else {
                // Nếu chọn "Nhập địa chỉ mới", xóa các trường và cho phép nhập liệu
                $('#new-address-fields input').prop('readonly', false).val('');
                $('#new-address-fields input[type="text"], #new-address-fields input[type="tel"]').prop('required', true);
            }
        });
    });
</script>
@endpush
