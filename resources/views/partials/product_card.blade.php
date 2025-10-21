@php
    // Xử lý slug & URL sản phẩm
    $productSlug = $product['duong_dan'] ?? $product['url'] ?? '';
    $productUrl  = url('product/' . $productSlug);

    // Xử lý hình ảnh - ưu tiên lấy từ relationship images đã được eager load
    $imagePath = 'https://placehold.co/400x400/f8f9fa/343a40?text=No+Image';

    if (is_object($product) && isset($product->images) && (is_object($product->images) ? $product->images->count() > 0 : count($product->images) > 0)) {
        // Tìm ảnh đại diện từ collection images
        if (is_object($product->images)) {
            $mainImage = $product->images->where('la_anh_dai_dien', 1)->first();
            if ($mainImage) {
                $imagePath = $mainImage->duong_dan_anh;
            } else {
                // Nếu không có ảnh đại diện, lấy ảnh đầu tiên
                $imagePath = $product->images->first()->duong_dan_anh;
            }
        } else {
            // Xử lý trường hợp images là array
            $images = $product->images;
            $mainImage = array_filter($images, function($img) { return $img['la_anh_dai_dien'] ?? false; });
            if (!empty($mainImage)) {
                $imagePath = reset($mainImage)['duong_dan_anh'];
            } else {
                $imagePath = $images[0]['duong_dan_anh'] ?? $imagePath;
            }
        }
    } elseif (is_array($product) && isset($product['hinh_anh_dai_dien']) && !empty($product['hinh_anh_dai_dien'])) {
        $imagePath = $product['hinh_anh_dai_dien'];
    } elseif (isset($product['image']) && !empty($product['image'])) {
        $imagePath = $product['image'];
    }

    if (!str_starts_with($imagePath, 'http') && !str_starts_with($imagePath, 'uploads/') && !str_starts_with($imagePath, 'public/') && !str_starts_with($imagePath, 'storage/')) {
        $imagePath = 'uploads/products/' . $imagePath;
    }
    $imageUrl = str_starts_with($imagePath, 'http') ? $imagePath : asset($imagePath);

    // Brand & name - Xử lý cho cả model và array
    $brandName = 'N/A';
    if (is_object($product) && method_exists($product, 'getAttribute') && isset($product->brand) && isset($product->brand->ten_thuong_hieu)) {
        // Xử lý cho Eloquent model
        $brandName = $product->brand->ten_thuong_hieu;
    } elseif (is_array($product)) {
        // Xử lý cho array data
        if (array_key_exists('ten_thuong_hieu', $product) && isset($product['ten_thuong_hieu'])) {
            $brandName = is_array($product['ten_thuong_hieu']) ? ($product['ten_thuong_hieu'][0] ?? 'N/A') : $product['ten_thuong_hieu'];
        } elseif (array_key_exists('brand', $product) && isset($product['brand'])) {
            $brandName = is_array($product['brand']) ? ($product['brand'][0] ?? 'N/A') : $product['brand'];
        }
    }

    $productName = 'N/A';
    if (is_object($product) && method_exists($product, 'getAttribute') && isset($product->ten_san_pham)) {
        // Xử lý cho Eloquent model
        $productName = $product->ten_san_pham;
    } elseif (is_array($product)) {
        // Xử lý cho array data
        if (array_key_exists('ten_san_pham', $product) && isset($product['ten_san_pham'])) {
            $productName = is_array($product['ten_san_pham']) ? ($product['ten_san_pham'][0] ?? 'N/A') : $product['ten_san_pham'];
        } elseif (array_key_exists('name', $product) && isset($product['name'])) {
            $productName = is_array($product['name']) ? ($product['name'][0] ?? 'N/A') : $product['name'];
        }
    }

    // Giá - xử lý cho cả model và array
    $salePrice = null;
    $originalPrice = 0;

    // Xử lý cho Eloquent model (HomeController đã gán variants)
    if (is_object($product) && property_exists($product, 'variants') && is_array($product->variants) && !empty($product->variants)) {
        $variant = $product->variants[0];
        // Kiểm tra xem variant có phải là object hay array
        if (is_object($variant)) {
            $salePrice = $variant->gia_khuyen_mai ?? null;
            $originalPrice = $variant->gia ?? 0;
        } elseif (is_array($variant)) {
            $salePrice = $variant['gia_khuyen_mai'] ?? null;
            $originalPrice = $variant['gia'] ?? 0;
        }
    }
    // Xử lý cho array data
    elseif (is_array($product) && isset($product['variants']) && is_array($product['variants']) && !empty($product['variants'])) {
        $salePrice = $product['variants'][0]['gia_khuyen_mai'] ?? null;
        $originalPrice = $product['variants'][0]['gia'] ?? 0;
    }

    // Fallback cho các trường hợp khác
    if (!$salePrice && is_array($product)) {
        $salePrice = $product['gia_khuyen_mai'] ?? $product['sale_price'] ?? null;
    } elseif (!$salePrice && is_object($product)) {
        $salePrice = $product->gia_khuyen_mai ?? $product->sale_price ?? null;
    }

    if (!$originalPrice && is_array($product)) {
        $originalPrice = $product['gia'] ?? $product['price'] ?? 0;
    } elseif (!$originalPrice && is_object($product)) {
        $originalPrice = $product->gia ?? $product->price ?? 0;
    }

    // Đảm bảo giá không bao giờ là 0 - kiểm tra trực tiếp database nếu cần
    if ($originalPrice == 0 && is_object($product) && method_exists($product, 'variants')) {
        $dbVariants = $product->variants()->first();
        if ($dbVariants) {
            $originalPrice = $dbVariants->gia ?? 0;
            $salePrice = $dbVariants->gia_khuyen_mai ?? null;
        }
    }
@endphp

<link rel="stylesheet" href="{{ asset('css/product-card.css') }}">

<div class="product-card {{ isset($smallImage) && $smallImage ? 'small-image' : '' }}">
    <div class="product-image {{ isset($smallImage) && $smallImage ? 'small-image' : '' }}">
        <!-- Liên kết chính bao quanh hình ảnh -->
        <a href="{{ $productUrl }}">
            <img src="{{ $imageUrl }}" alt="{{ $productName }}" class="{{ isset($smallImage) && $smallImage ? 'small-image-img' : '' }}">
        </a>

        @if ($salePrice && $salePrice < $originalPrice)
            <div class="sale-badge">SALE</div>
        @endif

        <div class="product-actions">
            <button class="action-btn wishlist-btn" data-product-id="{{ $product['san_pham_id'] ?? '' }}">
                <i class="{{ in_array($product['san_pham_id'], $wishlistProductIds ?? []) ? 'fas' : 'far' }} fa-heart"></i>
            </button>
            <a href="{{ $productUrl }}" class="action-btn"><i class="far fa-eye"></i></a>
        </div>
    </div>
    <div class="product-info">
        <p class="product-brand">{{ $brandName }}</p>
        <!-- Liên kết cho tên sản phẩm -->
        <h5 class="product-name">
            <a href="{{ $productUrl }}">{{ $productName }}</a>
        </h5>
        <div class="product-price">
            @if ($salePrice && $salePrice < $originalPrice)
                <span class="sale-price">{{ number_format($salePrice, 0, ',', '.') }}đ</span>
                <span class="original-price">{{ number_format($originalPrice, 0, ',', '.') }}đ</span>
            @else
                <span class="price">{{ number_format($originalPrice, 0, ',', '.') }}đ</span>
            @endif
        </div>
        <!-- Form thêm vào giỏ bằng AJAX -->
        <form class="add-to-cart-form">
            <!-- FIX: Thêm @csrf directive để tạo token -->
            @csrf
            <input type="hidden" name="bien_the_id" value="{{ is_array($product) && isset($product['variants'][0]['bien_the_id']) ? $product['variants'][0]['bien_the_id'] : (is_object($product) && isset($product->variants[0]['bien_the_id']) ? $product->variants[0]['bien_the_id'] : '') }}">
            <input type="hidden" name="so_luong" value="1">
            <button type="submit" class="btn btn-add-to-cart">
                <i class="fas fa-cart-plus"></i>
                <span>Thêm vào giỏ</span>
            </button>
        </form>
    </div>
</div>
