@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="container product-listing-page py-5">
    <div class="row">
        <!-- Sidebar Bộ lọc -->
        <aside class="col-lg-3">
            <div class="filter-sidebar">
                <h4 class="filter-title">Bộ lọc</h4>
                <form id="filter-form" action="{{ route('products.index') }}" method="GET">
                    <!-- Filter Giới tính -->
                    <div class="filter-block">
                        <div class="accordion-header active">Giới tính</div>
                        <div class="accordion-body expanded">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_all" value="" {{ $currentGender == '' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_all">Tất cả</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_male" value="Nam" {{ $currentGender == 'Nam' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_male">Nước hoa Nam</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_female" value="Nữ" {{ $currentGender == 'Nữ' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_female">Nước hoa Nữ</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="gender_unisex" value="Unisex" {{ $currentGender == 'Unisex' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_unisex">Nước hoa Unisex</label>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Giá -->
                    <div class="filter-block">
                        <div class="accordion-header active">Khoảng giá (VNĐ)</div>
                        <div class="accordion-body expanded">
                            <div class="price-slider-container">
                                <div id="price-slider"></div>
                                <div class="price-values">
                                    <span id="price-lower"></span>
                                    <span id="price-upper"></span>
                                </div>
                            </div>
                            <input type="hidden" name="price_from" id="price_from" value="{{ $currentPriceFrom }}">
                            <input type="hidden" name="price_to" id="price_to" value="{{ $currentPriceTo }}">
                        </div>
                    </div>

                    <!-- Filter Thương hiệu -->
                    <div class="filter-block">
                        <div class="accordion-header active">Thương hiệu</div>
                        <div class="accordion-body filter-list">
                            @if($brands && (is_object($brands) || is_array($brands)) && (is_object($brands) ? $brands->count() > 0 : count($brands) > 0))
                                @foreach($brands as $brand)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brand_id[]" value="{{ $brand->thuong_hieu_id }}" id="brand_{{ $brand->thuong_hieu_id }}" {{ is_array($currentBrand) && in_array($brand->thuong_hieu_id, $currentBrand) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="brand_{{ $brand->thuong_hieu_id }}">
                                            {{ $brand->ten_thuong_hieu }}
                                        </label>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted small">Không có dữ liệu</p>
                            @endif
                        </div>
                    </div>

                    <!-- Filter Dung tích -->
                    <div class="filter-block">
                        <div class="accordion-header active">Dung tích</div>
                        <div class="accordion-body filter-list">
                            @if($capacities && (is_object($capacities) || is_array($capacities)) && (is_object($capacities) ? $capacities->count() > 0 : count($capacities) > 0))
                                @foreach($capacities as $capacity)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="capacity[]" value="{{ $capacity->dung_tich }}" id="cap_{{ $capacity->dung_tich }}" {{ is_array($currentCapacity) && in_array($capacity->dung_tich, $currentCapacity) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cap_{{ $capacity->dung_tich }}">
                                            {{ $capacity->dung_tich }} ml
                                        </label>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted small">Không có dữ liệu</p>
                            @endif
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold">Áp dụng</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Xóa bộ lọc</a>
                    </div>

                    <!-- giữ sort -->
                    <input type="hidden" name="sort" value="{{ $currentSort }}">
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-lg-9" style="min-height:600px;">
            <!-- Top controls -->
            <div class="top-bar d-flex justify-content-between align-items-center mb-4">
                <div class="product-count">
                    Hiển thị <strong>{{ $products && (is_object($products) || is_array($products)) ? (is_object($products) ? $products->count() : count($products)) : 0 }}</strong> trên tổng <strong>{{ $totalProducts ?? 0 }}</strong> sản phẩm
                </div>
                <div class="sort-options">
                    <form id="sort-form" action="{{ route('products.index') }}" method="GET">
                        @foreach(request()->except(['sort','page','price_from','price_to']) as $key => $value)
                            @if(is_array($value))
                                @foreach($value as $item)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach

                        <select name="sort" class="form-select" onchange="document.getElementById('sort-form').submit()">
                            <option value="newest" {{ $currentSort == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="price_asc" {{ $currentSort == 'price_asc' ? 'selected' : '' }}>Giá: Tăng dần</option>
                            <option value="price_desc" {{ $currentSort == 'price_desc' ? 'selected' : '' }}>Giá: Giảm dần</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div id="product-grid" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @if(!$products || !($products && (is_object($products) || is_array($products))) || (is_object($products) ? $products->count() == 0 : count($products) == 0))
                    <div class="col-12">
                        <div class="alert alert-info text-center">Không tìm thấy sản phẩm nào phù hợp với tiêu chí của bạn.</div>
                    </div>
                @else
                    @foreach($products as $product)
                        <div class="col">
                            @include('partials.product_card', ['product' => $product])
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Pagination -->
            @if($totalPages > 1)
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        @php
                            $queryParams = request()->except('page');
                            $queryString = http_build_query($queryParams);
                        @endphp

                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="?page={{ $currentPage - 1 }}&{{ $queryString }}">Trước</a>
                        </li>

                        @for($i=1; $i <= $totalPages; $i++)
                            <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="?page={{ $i }}&{{ $queryString }}">{{ $i }}</a>
                            </li>
                        @endfor

                        <li class="page-item {{ $currentPage >= $totalPages ? 'disabled' : '' }}">
                            <a class="page-link" href="?page={{ $currentPage + 1 }}&{{ $queryString }}">Sau</a>
                        </li>
                    </ul>
                </nav>
            @endif
        </main>
    </div>
</div>
@endsection
