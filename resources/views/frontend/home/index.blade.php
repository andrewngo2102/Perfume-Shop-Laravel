@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

{{-- 1. Banner Slider --}}
<section class="hero-section parallax-hero mb-5">
    @if($banners && (is_object($banners) || is_array($banners)) && (is_object($banners) ? $banners->count() > 0 : count($banners) > 0))
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            @foreach($banners as $banner)
            <div class="swiper-slide">
                <a href="{{ $banner->duong_dan ?? '#' }}">
                    <img src="{{ $banner->hinh_anh }}" alt="{{ $banner->tieu_de }}">
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @else
        <p class="text-center">Không có banner để hiển thị.</p>
    @endif
    <div id="particles-hero" class="particles-container"></div>
</section>

{{-- 2. Danh mục nổi bật --}}
<section class="featured-categories container mb-5">
    <h2 class="section-title">Danh mục nổi bật</h2>
    @if($categories && (is_object($categories) || is_array($categories)) && (is_object($categories) ? $categories->count() > 0 : count($categories) > 0))
    <div class="category-grid">
        @php
            $categoryIcons = [
                'Nước hoa Nam' => 'fas fa-mars',
                'Nước hoa Nữ' => 'fas fa-venus',
                'Nước hoa Unisex' => 'fas fa-venus-mars',
                'Nước hoa Niche' => 'fas fa-gem',
                'Gift Set' => 'fas fa-gift',
            ];
            $genderMap = [
                'Nước hoa Nam' => 'Nam',
                'Nước hoa Nữ' => 'Nữ',
                'Nước hoa Unisex' => 'Unisex',
            ];
        @endphp

        @foreach($categories as $category)
            @php
                $categoryName = $category->ten_danh_muc ?? '';
                $icon = $categoryIcons[$categoryName] ?? 'fas fa-spray-can';
                $genderFilter = $genderMap[$categoryName] ?? '';
                $link = '/products';
                if ($genderFilter !== '') $link .= '?gender=' . urlencode($genderFilter);
            @endphp
            <a href="{{ $link }}" class="category-card">
                <div class="category-icon"><i class="{{ $icon }}"></i></div>
                <h5 class="category-name">{{ $categoryName }}</h5>
            </a>
        @endforeach
    </div>
    @else
        <p class="text-center">Chưa có danh mục nào.</p>
    @endif
</section>

{{-- 3. Sản phẩm mới nhất --}}
<section class="product-section container mb-5">
    <h2 class="section-title">Sản phẩm mới nhất</h2>
    @if($newProducts && (is_object($newProducts) || is_array($newProducts)) && (is_object($newProducts) ? $newProducts->count() > 0 : count($newProducts) > 0))
    <div class="product-slider-section">
        <div class="swiper product-slider">
            <div class="swiper-wrapper">
                @foreach($newProducts as $product)
                <div class="swiper-slide">
                    @include('partials.product_card', ['product' => $product])
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
        <p class="text-center">Chưa có sản phẩm mới nào.</p>
    @endif
</section>

{{-- 4. Sản phẩm khuyến mãi --}}
<section class="product-section container mb-5">
    <h2 class="section-title">Đang khuyến mãi</h2>
    @if($saleProducts && (is_object($saleProducts) || is_array($saleProducts)) && (is_object($saleProducts) ? $saleProducts->count() > 0 : count($saleProducts) > 0))
    <div class="product-slider-section">
        <div class="swiper sale-product-slider">
            <div class="swiper-wrapper">
                @foreach($saleProducts as $product)
                <div class="swiper-slide">
                    @include('partials.product_card', ['product' => $product])
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
        <p class="text-center">Hiện chưa có sản phẩm khuyến mãi.</p>
    @endif
</section>

{{-- 5. Thương hiệu nổi bật --}}
<section class="brands-section py-5 mb-5">
    <div class="container">
        <h2 class="section-title">Thương hiệu nổi bật</h2>
        @if($brands && (is_object($brands) || is_array($brands)) && (is_object($brands) ? $brands->count() > 0 : count($brands) > 0))
        <div class="swiper brand-slider">
            <div class="swiper-wrapper">
                @foreach($brands as $brand)
                <div class="swiper-slide">
                    <a href="/products?brand_id[]={{ $brand->thuong_hieu_id }}" title="{{ $brand->ten_thuong_hieu }}">
                        <img src="{{ $brand->logo ?? 'https://placehold.co/150x80/ffffff/343a40?text=' . urlencode($brand->ten_thuong_hieu) }}"
                             alt="{{ $brand->ten_thuong_hieu }}" class="brand-logo">
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @else
            <p class="text-center">Chưa có thương hiệu nổi bật.</p>
        @endif
    </div>
</section>

{{-- 6. Bài viết mới nhất --}}
<section class="blog-section container mb-5">
    <h2 class="section-title">Tin tức & Bài viết</h2>
    @if($posts && (is_object($posts) || is_array($posts)) && (is_object($posts) ? $posts->count() > 0 : count($posts) > 0))
    <div class="row">
        @foreach($posts as $post)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="post-card">
                <a href="/blog/{{ $post->bai_viet_id }}" class="post-image-link">
                    <img src="{{ $post->hinh_anh ?? 'https://placehold.co/600x400/f8f9fa/343a40?text=Blog' }}" alt="{{ $post->tieu_de }}">
                </a>
                <div class="post-content">
                    <p class="post-meta">Ngày đăng: {{ \Carbon\Carbon::parse($post->ngay_dang)->format('d/m/Y') }}</p>
                    <h4 class="post-title"><a href="/blog/{{ $post->bai_viet_id }}">{{ $post->tieu_de }}</a></h4>
                    <a href="/blog/{{ $post->bai_viet_id }}" class="read-more">Đọc thêm <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <p class="text-center">Chưa có bài viết nào.</p>
    @endif
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== HERO SLIDER ==========
    if (document.querySelector('.hero-slider')) {
        new Swiper('.hero-slider', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 1000,
        });
    }

    // ========== PRODUCT SLIDERS ==========
    const productSliderConfig = {
        slidesPerView: 1.2,
        spaceBetween: 16,
        loop: false,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        breakpoints: {
            576: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            992: {
                slidesPerView: 4,
                spaceBetween: 24,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 30,
            }
        }
    };

    if (document.querySelector('.product-slider')) {
        new Swiper('.product-slider', productSliderConfig);
    }

    if (document.querySelector('.sale-product-slider')) {
        new Swiper('.sale-product-slider', productSliderConfig);
    }

    // ========== BRAND SLIDER ==========
    if (document.querySelector('.brand-slider')) {
        new Swiper('.brand-slider', {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                576: {
                    slidesPerView: 3,
                    spaceBetween: 40,
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 50,
                },
                992: {
                    slidesPerView: 5,
                    spaceBetween: 60,
                },
                1200: {
                    slidesPerView: 6,
                    spaceBetween: 70,
                }
            }
        });
    }
});
</script>
@endpush
