@extends('layouts.app')

@section('title', 'Thương hiệu')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="section-title text-center mb-5">Thương hiệu nổi bật</h1>

            @if($brands && (is_object($brands) || is_array($brands)) && (is_object($brands) ? $brands->count() > 0 : count($brands) > 0))
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
                @foreach($brands as $brand)
                <div class="col">
                    <div class="brand-card text-center">
                        <a href="{{ route('products.index', ['brand_id' => [$brand->thuong_hieu_id]]) }}" class="brand-link">
                            <div class="brand-logo-container">
                                <img src="{{ $brand->logo ?? 'https://placehold.co/150x80/ffffff/343a40?text=' . urlencode($brand->ten_thuong_hieu) }}"
                                    alt="{{ $brand->ten_thuong_hieu }}"
                                    class="brand-logo">
                            </div>
                            <h6 class="brand-name mt-3">{{ $brand->ten_thuong_hieu }}</h6>
                            <p class="brand-product-count text-muted small">
                                {{ $brand->so_san_pham ?? 0 }} sản phẩm
                            </p>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-store fa-3x text-muted mb-3"></i>
                <p class="text-muted">Hiện chưa có thương hiệu nào.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .brand-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .brand-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }

    .brand-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .brand-logo-container {
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .brand-logo {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }

    .brand-name {
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 5px;
    }

    .brand-product-count {
        margin: 0;
        font-size: 0.875rem;
        color: var(--color-secondary);
    }
</style>
@endsection
