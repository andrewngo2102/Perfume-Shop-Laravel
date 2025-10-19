@extends('layouts.app')

@section('title', 'Danh mục sản phẩm')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="section-title text-center mb-5">Danh mục sản phẩm</h1>

            @if($categories && (is_object($categories) || is_array($categories)) && (is_object($categories) ? $categories->count() > 0 : count($categories) > 0))
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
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
                            $icon = $categoryIcons[$category['ten_danh_muc'] ?? ''] ?? 'fas fa-spray-can';
                            $genderFilter = $genderMap[$category['ten_danh_muc'] ?? ''] ?? '';
                            $link = route('products.index');
                            if ($genderFilter !== '') {
                                $link .= '?gender=' . urlencode($genderFilter);
                            }
                        @endphp
                        <div class="col">
                            <div class="category-card text-center">
                                <a href="{{ $link }}" class="category-link">
                                    <div class="category-icon">
                                        <i class="{{ $icon }}"></i>
                                    </div>
                                    <h5 class="category-name mt-3">{{ $category['ten_danh_muc'] }}</h5>
                                    <p class="category-product-count text-muted small">
                                        {{ $category['so_san_pham'] ?? 0 }} sản phẩm
                                    </p>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-list fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Hiện chưa có danh mục nào.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.category-card {
    background: white;
    border-radius: 12px;
    padding: 30px 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.category-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.category-icon {
    font-size: 3rem;
    color: #007bff;
    margin-bottom: 15px;
}

.category-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

.category-product-count {
    margin: 0;
    font-size: 0.875rem;
}
</style>
@endsection
