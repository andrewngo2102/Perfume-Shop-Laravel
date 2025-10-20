@extends('layouts.app')

@section('title', $pageTitle ?? 'Giỏ hàng của bạn')

@section('content')
<div class="container my-5 cart-page">
    <h1 class="mb-4 page-title">{{ $pageTitle ?? 'Giỏ hàng của bạn' }}</h1>

    @if (!$cart || !isset($cart['items']) || (is_object($cart['items']) && $cart['items']->isEmpty()) || (is_array($cart['items']) && count($cart['items']) === 0))
    <div class="text-center p-5 border rounded empty-cart-message">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <p class="lead">Giỏ hàng của bạn đang trống.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
    </div>
    @else
    <div class="row">
        <!-- Danh sách sản phẩm -->
        <div class="col-lg-8">
            <form id="cartForm">
                <div class="cart-items-list">
                    @foreach ($cart['items'] as $item)
                    <div class="cart-item-card"
                        data-variant-id="{{ $item['variant_id'] }}"
                        data-price="{{ $item['price'] }}">
                        <div class="cart-item-image">
                            <a href="{{ $item['url'] }}">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                            </a>
                        </div>
                        <div class="cart-item-details">
                            <a href="{{ $item['url'] }}" class="item-name">{{ $item['name'] }}</a>
                            <p class="item-meta">Dung tích: {{ $item['capacity'] ?? '' }}ml</p>
                            <p class="item-meta d-lg-none">
                                Giá: {{ number_format($item['price'], 0, ',', '.') }}₫
                            </p>
                        </div>
                        <div class="cart-item-price d-none d-lg-block">
                            {{ number_format($item['price'], 0, ',', '.') }}₫
                        </div>
                        <div class="cart-item-quantity">
                            <div class="quantity-stepper">
                                <button type="button" class="btn-quantity minus" aria-label="Giảm số lượng">-</button>
                                <input type="number"
                                    name="items[{{ $item['variant_id'] }}]"
                                    value="{{ $item['quantity'] }}"
                                    min="1"
                                    class="quantity-input"
                                    aria-label="Số lượng sản phẩm">
                                <button type="button" class="btn-quantity plus" aria-label="Tăng số lượng">+</button>
                            </div>
                        </div>
                        <div class="cart-item-total">
                            {{ number_format($item['total_price'], 0, ',', '.') }}₫
                        </div>
                        <div class="cart-item-remove">
                            <button type="button" class="btn-remove"
                                data-variant-id="{{ $item['variant_id'] }}"
                                aria-label="Xóa sản phẩm">&times;</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </form>
        </div>

        <!-- Tóm tắt đơn hàng -->
        <div class="col-lg-4">
            <div class="sticky-top" style="position: sticky; top: 100px; width: 100%; max-width: 350px; z-index: 10; background: white; padding-top: 10px; padding-bottom: 10px; border-radius: 8px;">
                <div class="cart-summary mb-3">
                    <h4 class="summary-title">Tóm tắt đơn hàng</h4>
                    <div class="summary-row">
                        <span class="label">Tạm tính</span>
                        <span class="value" id="summary-subtotal">{{ number_format($cart['subtotal'], 0, ',', '.') }}₫</span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Giảm giá</span>
                        <span class="value discount" id="summary-discount">- {{ number_format($cart['discount'], 0, ',', '.') }}₫</span>
                    </div>
                    <div class="grand-total">
                        <div class="summary-row">
                            <span class="label">Tổng thanh toán</span>
                            <span class="value" id="summary-grandtotal">{{ number_format($cart['grandTotal'], 0, ',', '.') }}₫</span>
                        </div>
                    </div>
                    <div class="d-grid mt-4">
                        <a href="{{ route('checkout.index') }}" class="btn btn-checkout">Tiến hành thanh toán</a>
                    </div>
                </div>

                <!-- Mã giảm giá -->
                <div class="coupon-section">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="coupon-title">Mã giảm giá</h5>
                            <div id="coupon-area">
                                @if (!empty($cart['coupon']))
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Đang áp dụng:
                                        <strong class="text-success">{{ $cart['coupon']['ma_giam_gia'] }}</strong>
                                    </span>
                                    <button class="btn btn-sm btn-outline-danger" id="remove-coupon-btn">Hủy</button>
                                </div>
                                @else
                                <form id="couponForm">
                                    <div class="input-group">
                                        <input type="text" name="coupon_code" class="form-control" placeholder="Nhập mã giảm giá">
                                        <button class="btn btn-primary" type="submit">Áp dụng</button>
                                    </div>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const formatter = new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        });
        const cartPage = document.querySelector('.cart-page');
        let debounceTimer;

        const updateCartSummary = (cart) => {
            document.getElementById('summary-subtotal').textContent = formatter.format(cart.subtotal);
            document.getElementById('summary-discount').textContent = `- ${formatter.format(cart.discount)}`;
            document.getElementById('summary-grandtotal').textContent = formatter.format(cart.grandTotal);
        };

        // --- Cập nhật giỏ hàng ---
        const updateCartOnServer = () => {
            const form = document.getElementById('cartForm');
            const formData = new FormData(form);

            fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        updateCartSummary(data.cart);
                        if (window.App && typeof window.App.updateCartCount === 'function') {
                            window.App.updateCartCount(data.cart.count);
                        }
                    } else {
                        if (window.App && typeof window.App.showToast === 'function') {
                            window.App.showToast(data.message, 'error');
                        } else {
                            alert(data.message);
                        }
                    }
                });
        };

        // Nút +/- số lượng
        cartPage.addEventListener('click', (e) => {
            const target = e.target;
            if (target.matches('.btn-quantity')) {
                const input = target.closest('.quantity-stepper').querySelector('.quantity-input');
                let val = parseInt(input.value);
                if (target.classList.contains('plus')) val++;
                if (target.classList.contains('minus') && val > 1) val--;
                input.value = val;

                const itemCard = target.closest('.cart-item-card');
                const price = parseFloat(itemCard.dataset.price);
                itemCard.querySelector('.cart-item-total').textContent = formatter.format(price * val);

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(updateCartOnServer, 500);
            }
        });

        // Xóa sản phẩm
        cartPage.addEventListener('click', (e) => {
            if (e.target.matches('.btn-remove')) {
                const variantId = e.target.dataset.variantId;
                const formData = new FormData();
                formData.append('variant_id', variantId);

                fetch('/cart/remove', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            e.target.closest('.cart-item-card').remove();
                            if (data.cart.count === 0) location.reload();
                            else updateCartSummary(data.cart);
                        } else {
                            if (window.App && typeof window.App.showToast === 'function') {
                                window.App.showToast(data.message, 'error');
                            } else {
                                alert(data.message);
                            }
                        }
                    });
            }
        });

        // --- Áp dụng mã giảm giá ---
        const couponArea = document.getElementById('coupon-area');

        const attachCouponForm = () => {
            const couponForm = document.getElementById('couponForm');
            if (couponForm) {
                couponForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const formData = new FormData(couponForm);
                    fetch('/cart/apply-coupon', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                updateCartSummary(data.cart);
                                const couponCode = data.cart.coupon ? (data.cart.coupon.ma_giam_gia || 'N/A') : 'N/A';
                                couponArea.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Đang áp dụng: <strong class="text-success">${couponCode}</strong></span>
                        <button class="btn btn-sm btn-outline-danger" id="remove-coupon-btn">Hủy</button>
                    </div>`;
                                attachRemoveCoupon();
                            } else {
                                window.App?.showToast ? window.App.showToast(data.message, 'error') : alert(data.message);
                            }
                        });

                });
            }
        };

        const attachRemoveCoupon = () => {
            const btn = document.getElementById('remove-coupon-btn');
            if (btn) {
                btn.addEventListener('click', () => {
                    fetch('/cart/remove-coupon', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                updateCartSummary(data.cart);
                                couponArea.innerHTML = `
            <form id="couponForm">
                <div class="input-group">
                    <input type="text" name="coupon_code" class="form-control" placeholder="Nhập mã giảm giá" value="">
                    <button class="btn btn-primary" type="submit">Áp dụng</button>
                </div>
            </form>`;
                                attachCouponForm();
                            } else {
                                if (window.App && typeof window.App.showToast === 'function') {
                                    window.App.showToast(data.message, 'error');
                                } else {
                                    alert(data.message);
                                }
                            }
                        });
                });
            }
        };

        attachCouponForm();
        attachRemoveCoupon();
    });
</script>
@endpush
@endsection
