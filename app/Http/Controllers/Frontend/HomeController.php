<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Post;
use App\Models\ProductVariant;

class HomeController extends Controller
{
    /**
     * Trang chủ: hiển thị tổng quan
     */
    public function index()
    {
        // Banner đang hoạt động
        $banners = Banner::where('trang_thai', 1)
            ->orderBy('thu_tu')
            ->get();

        // Danh mục chính (giới hạn 6)
        $categories = Category::getTopCategories(6);

        // Sản phẩm mới nhất - KHÔNG gọi toArray() để giữ relationships
        $newProducts = Product::getNewest(8);
        $this->attachDefaultVariantToCollection($newProducts);

        // Sản phẩm khuyến mãi - KHÔNG gọi toArray() để giữ relationships
        $saleProducts = Product::getSaleProducts(8);
        $this->attachDefaultVariantToCollection($saleProducts);

        // Thương hiệu nổi bật
        $brands = Brand::getFeatured(6);

        // Bài viết mới nhất
        $posts = Post::getLatest(3);

        return view('frontend.home.index', [
            'pageTitle'    => 'Trang chủ',
            'banners'      => $banners,
            'categories'   => $categories,
            'newProducts'  => $newProducts,
            'saleProducts' => $saleProducts,
            'brands'       => $brands,
            'posts'        => $posts,
        ]);
    }

    /**
     * Gán biến thể mặc định cho collection sản phẩm
     * @param \Illuminate\Database\Eloquent\Collection $products
     */
    private function attachDefaultVariantToCollection($products)
    {
        if ($products->isEmpty()) {
            return;
        }

        foreach ($products as $product) {
            // Sử dụng variants đã được eager load sẵn
            if ($product->variants && $product->variants->count() > 0) {
                // Lấy variant có giá thấp nhất
                $defaultVariant = $product->variants->sortBy('gia')->first();
                $product->variants = [$defaultVariant];
            } else {
                $product->variants = [];
            }
        }
    }
}
