@extends('layouts.app')

@section('title', $product->ten_san_pham ?? 'Chi tiết sản phẩm')

@section('content')
@include('partials.flash_message')

<div class="product-detail-page container py-4 py-lg-5">
    <div class="row g-4 g-lg-5">
        <!-- Cột Trái: Thư viện ảnh -->
        <div class="col-lg-6 product-gallery-container">
            <div class="product-gallery position-sticky" style="top: 100px;">
                <div class="gallery-main-image mb-3 shadow-sm">
                    <img src="/{{ $images && (is_object($images) || is_array($images)) && (is_object($images) ? $images->count() > 0 : count($images) > 0) ? (is_object($images) ? $images[0]->duong_dan_anh : $images[0]['duong_dan_anh']) : 'https://placehold.co/600x600/f6f9fc/32325d?text=No+Image' }}"
                         alt="Ảnh chính của {{ $product->ten_san_pham }}"
                         id="main-product-image"
                         class="img-fluid w-100">
                </div>

                @if($images && (is_object($images) || is_array($images)) && (is_object($images) ? $images->count() > 1 : count($images) > 1))
                <div class="thumbnail-swiper swiper-container">
                    <div class="swiper-wrapper">
                        @foreach($images as $index => $image)
                        <div class="swiper-slide {{ $index === 0 ? 'swiper-slide-thumb-active' : '' }}" style="width:100px;height:100px;cursor:pointer;">
                            <img src="/{{ is_object($image) ? $image->duong_dan_anh : $image['duong_dan_anh'] }}"
                                 alt="Thumbnail {{ $index + 1 }} for {{ $product->ten_san_pham }}"
                                 class="thumbnail-item img-fluid"
                                 style="width:100%;height:100%;object-fit:cover;"
                                 data-large-src="/{{ is_object($image) ? $image->duong_dan_anh : $image['duong_dan_anh'] }}">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mainImage = document.getElementById('main-product-image');
    const thumbnails = document.querySelectorAll('.thumbnail-item');

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            const largeSrc = this.getAttribute('data-large-src');
            if (largeSrc && mainImage) {
                mainImage.src = largeSrc;
                thumbnails.forEach(t => t.parentElement.classList.remove('swiper-slide-thumb-active'));
                this.parentElement.classList.add('swiper-slide-thumb-active');
            }
        });
    });

    const variantRadios = document.querySelectorAll('input[name="bien_the_id"]');
    const quantityInput = document.getElementById('quantity-input');
    const dynamicPriceSpan = document.getElementById('dynamic-price');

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
        let quantity = parseInt(quantityInput.value) || 1;
        if (quantity < 1) quantity = 1;

        let totalPrice = price * quantity;
        dynamicPriceSpan.textContent = formatPrice(totalPrice);
    }

    variantRadios.forEach(radio => {
        radio.addEventListener('change', updatePrice);
    });
    quantityInput.addEventListener('input', updatePrice);

    const btnMinus = document.querySelector('.btn-minus');
    const btnPlus = document.querySelector('.btn-plus');

    btnMinus.addEventListener('click', () => {
        let currentVal = parseInt(quantityInput.value) || 1;
        if (currentVal > 1) {
            quantityInput.value = currentVal - 1;
            updatePrice();
        }
    });

    btnPlus.addEventListener('click', () => {
        let currentVal = parseInt(quantityInput.value) || 1;
        quantityInput.value = currentVal + 1;
        updatePrice();
    });

    updatePrice();
});
</script>
            </div>
        </div>

        <!-- Cột Phải -->
        <div class="col-lg-6 product-info-container">
            <div class="product-info-content">
                <div class="mb-2">
                    <a href="#" class="product-brand-link">{{ $brand->ten_thuong_hieu ?? 'Chưa xác định' }}</a>
                </div>

                <h1 class="product-title mb-3">{{ $product->ten_san_pham }}</h1>

                <div class="d-flex align-items-center mb-3">
                    <div class="rating-summary d-flex align-items-center">
                        <div class="rating-stars me-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <a href="#reviews-pane" class="text-secondary text-decoration-none">({{ $reviews ? (is_object($reviews) ? $reviews->count() : count($reviews)) : 0 }} đánh giá)</a>
                    </div>
                    <span class="mx-2 text-secondary">|</span>
                    <span id="product-sku">{{ $variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0) ? (is_object($variants) ? $variants[0]->ma_sku : $variants[0]['ma_sku']) : 'N/A' }}</span>
                </div>

                <div class="product-price-detail my-4">
                    <span id="product-price" class="sale-price">
                        {{ $variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0) ? number_format((is_object($variants) ? $variants[0]->gia_khuyen_mai : $variants[0]['gia_khuyen_mai']) ?? (is_object($variants) ? $variants[0]->gia : $variants[0]['gia']),0,',','.') : 0 }}đ
                    </span>
                    <span id="original-price" class="original-price {{ $variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0) && empty(is_object($variants) ? $variants[0]->gia_khuyen_mai : $variants[0]['gia_khuyen_mai']) ? 'd-none' : '' }}">

                        {{ $variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0) && !empty(is_object($variants) ? $variants[0]->gia_khuyen_mai : $variants[0]['gia_khuyen_mai']) ? number_format(is_object($variants) ? $variants[0]->gia : $variants[0]['gia'],0,',','.') . 'đ' : '' }}
                    </span>
                </div>
                
<form class="add-to-cart-form">
    <!-- FIX: Thêm @csrf directive để tạo token -->
    @csrf

    @if($variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 1 : count($variants) > 1))
    <div class="mb-4">
        <label class="form-label fw-bold d-block mb-2">Dung tích:</label>
        <div class="variant-buttons">
            @foreach($variants as $index => $variant)
                <input type="radio"
                       id="variant_{{ is_object($variant) ? $variant->bien_the_id : $variant['bien_the_id'] }}"
                       name="bien_the_id"
                       value="{{ is_object($variant) ? $variant->bien_the_id : $variant['bien_the_id'] }}"
                       data-price="{{ is_object($variant) ? $variant->gia : $variant['gia'] }}"
                       data-sale-price="{{ is_object($variant) ? $variant->gia_khuyen_mai : $variant['gia_khuyen_mai'] }}"
                       data-sku="{{ is_object($variant) ? $variant->ma_sku : $variant['ma_sku'] }}"
                       {{ $index === 0 ? 'checked' : '' }}>
                <label for="variant_{{ is_object($variant) ? $variant->bien_the_id : $variant['bien_the_id'] }}">{{ is_object($variant) ? $variant->dung_tich : $variant['dung_tich'] }} ml</label>
            @endforeach
        </div>
    </div>
    @elseif($variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0))
        <input type="hidden" name="bien_the_id" value="{{ is_object($variants) ? $variants[0]->bien_the_id : $variants[0]['bien_the_id'] }}">
    @endif

    <div class="mb-4">
        <label for="quantity-input" class="form-label fw-bold d-block mb-2">Số lượng:</label>
        <div class="quantity-input-wrapper">
            <button class="btn-quantity btn-minus rounded-start" type="button"><i class="fas fa-minus"></i></button>
            <input type="text" id="quantity-input" class="form-control text-center fw-bold" value="1" min="1" name="so_luong">
            <button class="btn-quantity btn-plus rounded-end" type="button"><i class="fas fa-plus"></i></button>
        </div>
        <div class="mt-2">
            <span id="dynamic-price" class="sale-price" style="font-size:1.5rem;font-weight:700;color:var(--primary-color);">
                {{ $variants && (is_object($variants) || is_array($variants)) && (is_object($variants) ? $variants->count() > 0 : count($variants) > 0) ? number_format((is_object($variants) ? $variants[0]->gia_khuyen_mai : $variants[0]['gia_khuyen_mai']) ?? (is_object($variants) ? $variants[0]->gia : $variants[0]['gia']),0,',','.') : 0 }}đ
            </span>
        </div>
    </div>

    <div class="action-buttons mt-4">
        <button type="submit" class="btn-add-to-cart-main">
            <i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng
        </button>
        <button type="button" class="wishlist-btn" data-product-id="{{ $product->san_pham_id }}">
            <i class="{{ in_array($product->san_pham_id, $wishlistProductIds ?? []) ? 'fas' : 'far' }} fa-heart text-danger"></i>
        </button>
    </div>
</form>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="product-tabs mt-5">
        <ul class="nav nav-tabs" id="productTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description-pane" type="button">Mô Tả</button></li>
            <li class="nav-item"><button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-pane" type="button">Thông Số</button></li>
            <li class="nav-item"><button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button">Đánh Giá ({{ $reviews && (is_object($reviews) || is_array($reviews)) ? (is_object($reviews) ? $reviews->count() : count($reviews)) : 0 }})</button></li>
        </ul>
        <div class="tab-content" id="productTabContent">
            <div class="tab-pane fade show active" id="description-pane">
                <div class="tab-inner-content">
                    {!! $product->mo_ta ?? 'Chưa có mô tả cho sản phẩm này.' !!}
                </div>
            </div>
            <div class="tab-pane fade" id="specs-pane">
                <div class="tab-inner-content">
                    <table class="table specs-table">
                        <tbody>
                            <tr><td>Năm ra mắt</td><td>{{ $product->nam_ra_mat ?? 'N/A' }}</td></tr>
                            <tr><td>Nồng độ</td><td>{{ $product->nong_do ?? 'N/A' }}</td></tr>
                            <tr><td>Độ lưu hương</td><td>{{ $product->do_luu_huong ?? 'N/A' }}</td></tr>
                            <tr><td>Độ toả hương</td><td>{{ $product->do_toa_huong ?? 'N/A' }}</td></tr>
                            <tr><td>Hương đầu</td><td>{{ $product->huong_dau ?? 'N/A' }}</td></tr>
                            <tr><td>Hương giữa</td><td>{{ $product->huong_giua ?? 'N/A' }}</td></tr>
                            <tr><td>Hương cuối</td><td>{{ $product->huong_cuoi ?? 'N/A' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="reviews-pane">
                <div class="tab-inner-content reviews-section">
                    <div class="row">
                        <div class="col-lg-7">
                            <h4 class="mb-4">Đánh giá từ khách hàng</h4>
                            @if(!$reviews || !($reviews && (is_object($reviews) || is_array($reviews))) || (is_object($reviews) ? $reviews->count() == 0 : count($reviews) == 0))
                                <p>Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>
                            @else
                                @foreach($reviews as $review)
                                <div class="review-item">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold">{{ is_object($review) ? ($review->ho_ten ?? 'Anonymous') : ($review['ho_ten'] ?? 'Anonymous') }}</span>
                                        <span class="text-secondary small">{{ date('d/m/Y', strtotime(is_object($review) ? $review->ngay_danh_gia : $review['ngay_danh_gia'])) }}</span>
                                    </div>
                                    <div class="rating-stars my-2">
                                        @for($i=1;$i<=5;$i++)
                                            <i class="fa-star {{ $i <= (is_object($review) ? $review->so_sao : $review['so_sao']) ? 'fas' : 'far empty' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="mb-0">"{{ is_object($review) ? $review->noi_dung : $review['noi_dung'] }}"</p>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="col-lg-5">
                            <div class="review-form-wrapper">
                                <h4 class="mb-3">Gửi đánh giá của bạn</h4>
                                <form id="review-form">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->san_pham_id }}">
                                    <div class="mb-3">
                                        <label class="form-label">Đánh giá của bạn:</label>
                                        <div class="rating-input">
                                            <i class="far fa-star" data-value="1"></i><i class="far fa-star" data-value="2"></i>
                                            <i class="far fa-star" data-value="3"></i><i class="far fa-star" data-value="4"></i>
                                            <i class="far fa-star" data-value="5"></i>
                                        </div>
                                        <input type="hidden" name="rating" id="rating-value" required>
                                    </div>
                                    <div class="mb-3">
                                        <textarea class="form-control" name="content" rows="4" placeholder="Cảm nhận của bạn..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Gửi đánh giá</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    @if($relatedProducts && (is_object($relatedProducts) || is_array($relatedProducts)) && (is_object($relatedProducts) ? $relatedProducts->count() > 0 : count($relatedProducts) > 0))
    <div class="related-products-section mt-5 pt-4">
        <h3 class="section-title text-center">Sản Phẩm Liên Quan</h3>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($relatedProducts as $related)
            <div class="col">
                {{-- Sử dụng partial product_card đã được style trong app.blade.php --}}
                @include('partials.product_card', ['product' => $related])
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- [BẮT ĐẦU] KHU VỰC SẢN PHẨM NỔI BẬT ĐÃ ĐƯỢC THIẾT KẾ LẠI -->
    @if($featuredProducts && (is_object($featuredProducts) || is_array($featuredProducts)) && (is_object($featuredProducts) ? $featuredProducts->count() > 0 : count($featuredProducts) > 0))
    <div class="featured-products-section-new container my-5 py-5">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title-new">Sản Phẩm Nổi Bật</h2>
                <p class="section-subtitle-new">Khám phá những mùi hương được yêu thích và bán chạy nhất tại PerfumeShop</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts->take(4) as $product) {{-- Lấy 4 sản phẩm để hiển thị --}}
            <div class="col-6 col-md-4 col-lg-3 d-flex align-items-stretch">
                {{-- Tái sử dụng partial 'product_card' với style đã có --}}
                @include('partials.product_card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
    @endif
    <!-- [KẾT THÚC] KHU VỰC SẢN PHẨM NỔI BẬT ĐÃ ĐƯỢC THIẾT KẾ LẠI -->
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Existing gallery and cart JS here, but since it's already there, add review JS

    // Review Star Rating JS
    const stars = document.querySelectorAll('.rating-input i');
    const ratingInput = document.getElementById('rating-value');
    let selectedRating = 0;

    stars.forEach(star => {
        star.addEventListener('click', function() {
            selectedRating = parseInt(this.getAttribute('data-value'));
            ratingInput.value = selectedRating;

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

        // Hover effect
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

    // Reset on mouseout
    document.querySelector('.rating-input').addEventListener('mouseleave', function() {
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

    // Review Form Submission JS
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
                    ratingInput.value = '';
                    // Reload page to show new review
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
@endsection
