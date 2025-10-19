@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="wishlist-page container py-4">
    <h3>Sản phẩm yêu thích</h3>

    @if($wishlist && (is_object($wishlist) || is_array($wishlist)) && (is_object($wishlist) ? $wishlist->count() > 0 : count($wishlist) > 0))
        <div class="row">
            @foreach($wishlist as $product)
                <div class="col-md-3 mb-4" data-product-id="{{ $product['san_pham_id'] }}">
                    {{-- Debug (nếu cần kiểm tra đường dẫn ảnh) --}}
                    {{-- <pre>Image path: {{ $product['hinh_anh_dai_dien'] ?? '' }}</pre> --}}
                    
                    @include('partials.product_card', [
                        'product' => $product,
                        'wishlistProductIds' => $wishlistProductIds ?? []
                    ])
                </div>
            @endforeach
        </div>
    @else
        <p>Bạn chưa có sản phẩm yêu thích nào.</p>
    @endif
</div>
@endsection
