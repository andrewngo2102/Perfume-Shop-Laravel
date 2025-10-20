@extends('layouts.app')

@section('title', $product->ten_san_pham ?? 'Chi tiết sản phẩm')

@section('content')
<link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">

@php
$imageCollection = collect();
if ($images && (is_object($images) || is_array($images))) {
    if ($images instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $imageCollection = collect($images->items());
    } else {
        $imageCollection = collect($images);
    }
}

$reviewCollection = collect();
if ($reviews && (is_object($reviews) || is_array($reviews))) {
    if ($reviews instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $reviewCollection = collect($reviews->items());
    } else {
        $reviewCollection = collect($reviews);
    }
}

$reviewCount = $reviewCollection->count();
$averageRating = $reviewCount > 0
    ? round($reviewCollection->avg(function ($item) {
        return is_object($item) ? ($item->so_sao ?? 0) : ($item['so_sao'] ?? 0);
    }), 1)
    : 0;

$ratingBreakdown = [];
for ($i = 5; $i >= 1; $i--) {
    $ratingBreakdown[$i] = $reviewCollection->filter(function ($item) use ($i) {
        $rating = is_object($item) ? ($item->so_sao ?? 0) : ($item['so_sao'] ?? 0);
        return intval($rating) === $i;
    })->count();
}

$defaultImage = $imageCollection->isNotEmpty()
    ? (is_object($imageCollection->first()) ? $imageCollection->first()->duong_dan_anh : ($imageCollection->first()['duong_dan_anh'] ?? ''))
    : '';

$variantCollection = collect();
if ($variants && (is_object($variants) || is_array($variants))) {
    if ($variants instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $variantCollection = collect($variants->items());
    } else {
        $variantCollection = collect($variants);
    }
}

$primaryVariant = $variantCollection->first();
$primarySku = $primaryVariant ? (is_object($primaryVariant) ? ($primaryVariant->ma_sku ?? 'N/A') : ($primaryVariant['ma_sku'] ?? 'N/A')) : 'N/A';
$primarySalePrice = $primaryVariant ? (is_object($primaryVariant) ? ($primaryVariant->gia_khuyen_mai ?? $primaryVariant->gia ?? 0) : ($primaryVariant['gia_khuyen_mai'] ?? $primaryVariant['gia'] ?? 0)) : 0;
$primaryPrice = $primaryVariant ? (is_object($primaryVariant) ? ($primaryVariant->gia ?? 0) : ($primaryVariant['gia'] ?? 0)) : 0;
@endphp

<div class="product-detail-page container py-5">
    <div class="product-hero row g-5 align-items-start">
        <div class="col-lg-6">
            <div class="product-media">
                <div class="product-main-image">
                    <img src="/{{ $defaultImage ?: 'https://placehold.co/800x800/f6f9fc/32325d?text=No+Image' }}"
                         alt="Ảnh sản phẩm {{ $product->ten_san_pham }}"
                         id="main-product-image"
                         class="img-fluid">
                </div>
                @if($imageCollection->count() > 1)
                <div class="product-thumbnail-list">
                    @foreach($imageCollection as $index => $image)
                    @php
                    $path = is_object($image) ? $image->duong_dan_anh : ($image['duong_dan_anh'] ?? '');
                    @endphp
                    <button type="button"
                            class="thumbnail-button {{ $index === 0 ? 'active' : '' }}"
                            data-large-src="/{{ $path }}">
                        <img src="/{{ $path }}"
                             alt="Ảnh {{ $index + 1 }} của {{ $product->ten_san_pham }}"
                             class="img-fluid">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="product-summary">
                <div class="brand-chip">{{ $brand->ten_thuong_hieu ?? 'Chưa xác định' }}</div>
                <h1 class="product-title">{{ $product->ten_san_pham }}</h1>

                <div class="product-meta">
                    <div class="meta-rating">
                        <div class="rating-value">{{ number_format($averageRating, 1) }}</div>
                        <div class="rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= round($averageRating) ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="rating-count">({{ $reviewCount }} đánh giá)</span>
                    </div>
                    <div class="meta-extra">
                        <span class="sku-label">SKU: <strong id="product-sku">{{ $primarySku }}</strong></span>
                    </div>
                </div>

                <div class="product-price-block">
                    <div class="product-current-price">{{ number_format($primarySalePrice, 0, ',', '.') }}đ</div>
                    @if($primarySalePrice && $primarySalePrice < $primaryPrice)
                        <div class="product-original-price">{{ number_format($primaryPrice, 0, ',', '.') }}đ</div>
                    @endif
                </div>

                <div class="product-highlights">
                    <div class="highlight-card">
                        <span class="highlight-title">Vận chuyển</span>
                        <p>Miễn phí toàn quốc cho đơn từ 1.000.000đ</p>
                    </div>
                    <div class="highlight-card">
                        <span class="highlight-title">Bảo hành</span>
                        <p>Đổi trả trong vòng 7 ngày nếu có lỗi nhà sản xuất</p>
                    </div>
                    <div class="highlight-card">
                        <span class="highlight-title">Hỗ trợ</span>
                        <p>Tư vấn mùi hương 24/7 qua hotline &amp; chat</p>
                    </div>
                </div>

                <form class="add-to-cart-form mt-4">
                    @csrf

                    @if($variantCollection->count() > 1)
                    <div class="form-section">
                        <label class="section-label">Dung tích</label>
                        <div class="variant-options">
                            @foreach($variantCollection as $index => $variant)
                            @php
                            $variantId = is_object($variant) ? $variant->bien_the_id : ($variant['bien_the_id'] ?? '')
                            @endphp
                            <input type="radio"
                                id="variant_{{ $variantId }}"
                                name="bien_the_id"
                                value="{{ $variantId }}"
                                class="variant-radio"
                                data-price="{{ is_object($variant) ? ($variant->gia ?? 0) : ($variant['gia'] ?? 0) }}"
                                data-sale-price="{{ is_object($variant) ? ($variant->gia_khuyen_mai ?? '') : ($variant['gia_khuyen_mai'] ?? '') }}"
                                data-sku="{{ is_object($variant) ? ($variant->ma_sku ?? '') : ($variant['ma_sku'] ?? '') }}"
                                {{ $index === 0 ? 'checked' : '' }}>
                            <label for="variant_{{ $variantId }}" class="variant-option">
                                {{ is_object($variant) ? ($variant->dung_tich ?? '') : ($variant['dung_tich'] ?? '') }} ml
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @elseif($variantCollection->count() === 1)
                    <input type="hidden"
                           name="bien_the_id"
                           value="{{ is_object($primaryVariant) ? ($primaryVariant->bien_the_id ?? '') : ($primaryVariant['bien_the_id'] ?? '') }}">
                    @endif

                    <div class="form-section">
                        <label for="quantity-input" class="section-label">Số lượng</label>
                        <div class="quantity-controller">
                            <button class="quantity-btn btn-minus" type="button"><i class="fas fa-minus"></i></button>
                            <input type="text" id="quantity-input" class="quantity-input" value="1" min="1" name="so_luong">
                            <button class="quantity-btn btn-plus" type="button"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="form-section action-buttons">
                        <button type="submit" class="btn-add-to-cart-main">
                            <i class="fas fa-shopping-bag"></i>
                            Thêm vào giỏ hàng
                        </button>
                        <button type="button"
                                class="wishlist-btn icon-button"
                                data-product-id="{{ $product->san_pham_id }}">
                            <i class="{{ in_array($product->san_pham_id, $wishlistProductIds ?? []) ? 'fas' : 'far' }} fa-heart"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="product-info-panels row g-4 mt-5">
        <div class="col-lg-7">
            <div class="info-panel">
                <h3 class="panel-title">Mô tả sản phẩm</h3>
                <div class="panel-content">
                    {!! $product->mo_ta ?? 'Chưa có mô tả cho sản phẩm này.' !!}
                </div>
            </div>

            <div class="info-panel">
                <h3 class="panel-title">Thông số kỹ thuật</h3>
                <div class="panel-content">
                    <ul class="spec-list">
                        <li><span>Năm ra mắt</span><strong>{{ $product->nam_ra_mat ?? 'N/A' }}</strong></li>
                        <li><span>Nồng độ</span><strong>{{ $product->nong_do ?? 'N/A' }}</strong></li>
                        <li><span>Độ lưu hương</span><strong>{{ $product->do_luu_huong ?? 'N/A' }}</strong></li>
                        <li><span>Độ toả hương</span><strong>{{ $product->do_toa_huong ?? 'N/A' }}</strong></li>
                        <li><span>Hương đầu</span><strong>{{ $product->huong_dau ?? 'N/A' }}</strong></li>
                        <li><span>Hương giữa</span><strong>{{ $product->huong_giua ?? 'N/A' }}</strong></li>
                        <li><span>Hương cuối</span><strong>{{ $product->huong_cuoi ?? 'N/A' }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="info-panel">
                <h3 class="panel-title">Vận chuyển &amp; đổi trả</h3>
                <div class="panel-content">
                    <ul class="bullet-list">
                        <li>Giao hàng nhanh chóng từ 1-3 ngày làm việc</li>
                        <li>Kiểm tra hàng trước khi thanh toán</li>
                        <li>Miễn phí đổi trả với sản phẩm lỗi hoặc hư hỏng</li>
                    </ul>
                </div>
            </div>
            <div class="info-panel">
                <h3 class="panel-title">Liên hệ chuyên gia mùi hương</h3>
                <div class="panel-content">
                    <p>Chúng tôi sẵn sàng tư vấn để giúp bạn tìm được mùi hương phù hợp nhất.</p>
                    <div class="contact-card">
                        <span>Hotline: <a href="tel:19001234">1900 1234</a></span>
                        <span>Email: <a href="mailto:support@perfumeshop.vn">support@perfumeshop.vn</a></span>
                        <span>Chat trực tiếp qua Facebook &amp; Zalo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rating-review-section mt-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="rating-summary-card">
                    <div class="rating-summary-value">{{ number_format($averageRating, 1) }}</div>
                    <div class="rating-summary-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($averageRating) ? 'fas' : 'far' }} fa-star"></i>
                        @endfor
                    </div>
                    <p class="rating-summary-count">Dựa trên {{ $reviewCount }} đánh giá</p>
                    <div class="rating-breakdown">
                        @foreach($ratingBreakdown as $score => $count)
                        @php
                        $percentage = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0;
                        @endphp
                        <div class="rating-breakdown-row">
                            <span>{{ $score }} sao</span>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="count">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="reviews-wrapper">
                    <div class="reviews-header">
                        <h3>Đánh giá từ khách hàng</h3>
                        <span class="reviews-total">({{ $reviewCount }})</span>
                    </div>
                    @if($reviewCount === 0)
                    <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ trải nghiệm của bạn!</p>
                    @else
                    <div class="reviews-list">
                        @foreach($reviewCollection as $review)
                        @php
                        $reviewAuthor = is_object($review) ? ($review->ho_ten ?? 'Anonymous') : ($review['ho_ten'] ?? 'Anonymous');
                        $reviewDateValue = is_object($review) ? ($review->ngay_danh_gia ?? null) : ($review['ngay_danh_gia'] ?? null);
                        $formattedReviewDate = $reviewDateValue ? date('d/m/Y', strtotime($reviewDateValue)) : \Carbon\Carbon::now()->format('d/m/Y');
                        @endphp
                        <div class="review-item">
                            <div class="review-top">
                                <div class="review-author">{{ $reviewAuthor }}</div>
                                <div class="review-date">{{ $formattedReviewDate }}</div>
                            </div>
                            <div class="review-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-star {{ $i <= (is_object($review) ? ($review->so_sao ?? 0) : ($review['so_sao'] ?? 0)) ? 'fas' : 'far' }}"></i>
                                @endfor
                            </div>
                            <p class="review-content">"{{ is_object($review) ? ($review->noi_dung ?? '') : ($review['noi_dung'] ?? '') }}"</p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="review-form-wrapper mt-4">
                    <h4>Gửi đánh giá của bạn</h4>
                    <form id="review-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->san_pham_id }}">
                        <div class="form-group">
                            <label class="form-label">Đánh giá của bạn</label>
                            <div class="rating-input">
                                <i class="far fa-star" data-value="1"></i>
                                <i class="far fa-star" data-value="2"></i>
                                <i class="far fa-star" data-value="3"></i>
                                <i class="far fa-star" data-value="4"></i>
                                <i class="far fa-star" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating-value" required>
                        </div>
                        <div class="form-group">
                            <textarea class="form-control"
                                      name="content"
                                      rows="4"
                                      placeholder="Chia sẻ cảm nhận của bạn..."
                                      required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Gửi đánh giá</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts && (is_object($relatedProducts) || is_array($relatedProducts)) && (is_object($relatedProducts) ? $relatedProducts->count() > 0 : count($relatedProducts) > 0))
    <div class="related-products-section mt-5">
        <h3 class="section-title text-center">Sản phẩm liên quan</h3>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($relatedProducts as $related)
            <div class="col">
                @include('partials.product_card', ['product' => $related])
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($featuredProducts && (is_object($featuredProducts) || is_array($featuredProducts)) && (is_object($featuredProducts) ? $featuredProducts->count() > 0 : count($featuredProducts) > 0))
    <div class="featured-products-section mt-5">
        <div class="section-header text-center">
            <h2 class="section-title">Sản phẩm nổi bật</h2>
            <p class="section-subtitle">Khám phá những mùi hương được yêu thích và bán chạy nhất tại PerfumeShop</p>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach((is_object($featuredProducts) ? $featuredProducts->take(4) : array_slice($featuredProducts, 0, 4)) as $featuredProduct)
            <div class="col d-flex align-items-stretch">
                @include('partials.product_card', ['product' => $featuredProduct])
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mainImage = document.getElementById('main-product-image');
    const thumbnailButtons = document.querySelectorAll('.thumbnail-button');

    thumbnailButtons.forEach(button => {
        button.addEventListener('click', function() {
            const largeSrc = this.getAttribute('data-large-src');
            if (largeSrc && mainImage) {
                mainImage.src = largeSrc;
                thumbnailButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    const variantRadios = document.querySelectorAll('input[name="bien_the_id"]');
    const quantityInput = document.getElementById('quantity-input');
    const dynamicPriceSpan = document.getElementById('dynamic-price');
    const skuDisplay = document.getElementById('product-sku');

    function formatPrice(price) {
        return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + 'đ';
    }

    function updatePrice() {
        let selectedVariant = null;
        variantRadios.forEach(radio => {
            if (radio.checked) {
                selectedVariant = radio;
            }
        });
        if (!selectedVariant) return;

        let price = parseFloat(selectedVariant.dataset.salePrice || selectedVariant.dataset.price || 0);
        if (!price) {
            price = parseFloat(selectedVariant.dataset.price || 0);
        }
        let quantity = parseInt(quantityInput.value) || 1;
        if (quantity < 1) quantity = 1;

        const totalPrice = price * quantity;
        if (dynamicPriceSpan) {
            dynamicPriceSpan.textContent = formatPrice(totalPrice);
        }
        if (skuDisplay) {
            skuDisplay.textContent = selectedVariant.dataset.sku || 'N/A';
        }
    }

    variantRadios.forEach(radio => {
        radio.addEventListener('change', updatePrice);
    });
    if (quantityInput) {
        quantityInput.addEventListener('input', updatePrice);
    }

    const btnMinus = document.querySelector('.btn-minus');
    const btnPlus = document.querySelector('.btn-plus');

    if (btnMinus && quantityInput) {
        btnMinus.addEventListener('click', () => {
            let currentVal = parseInt(quantityInput.value) || 1;
            if (currentVal > 1) {
                quantityInput.value = currentVal - 1;
                updatePrice();
            }
        });
    }

    if (btnPlus && quantityInput) {
        btnPlus.addEventListener('click', () => {
            let currentVal = parseInt(quantityInput.value) || 1;
            quantityInput.value = currentVal + 1;
            updatePrice();
        });
    }

    updatePrice();

    const stars = document.querySelectorAll('.rating-input i');
    const ratingInputField = document.getElementById('rating-value');
    let selectedRating = 0;

    stars.forEach(star => {
        star.addEventListener('click', function() {
            selectedRating = parseInt(this.getAttribute('data-value'));
            ratingInputField.value = selectedRating;

            stars.forEach((s, index) => {
                if (index < selectedRating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                }
            });
        });

        star.addEventListener('mouseover', function() {
            const hoverRating = parseInt(this.getAttribute('data-value'));
            stars.forEach((s, index) => {
                if (index < hoverRating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                }
            });
        });
    });

    const ratingContainer = document.querySelector('.rating-input');
    if (ratingContainer) {
        ratingContainer.addEventListener('mouseleave', function() {
            stars.forEach((s, index) => {
                if (index < selectedRating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                }
            });
        });
    }

    const reviewForm = document.getElementById('review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!selectedRating) {
                alert('Vui lòng chọn số sao đánh giá!');
                return;
            }

            const formData = new FormData(reviewForm);
            const submitBtn = reviewForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Đang gửi...';

            fetch('{{ route("user.review.submit") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message || 'Đánh giá của bạn đã được gửi thành công!');
                    reviewForm.reset();
                    selectedRating = 0;
                    stars.forEach(s => {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    });
                    ratingInputField.value = '';
                    location.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + (data.error || 'Không xác định'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi gửi đánh giá. Vui lòng thử lại.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Gửi đánh giá';
            });
        });
    }
});
</script>
@endpush
@endsection
