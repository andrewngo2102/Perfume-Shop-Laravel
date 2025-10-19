<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Hiển thị danh sách sản phẩm với bộ lọc, sắp xếp và phân trang.
     */
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['brand', 'images' => function ($q) {
                $q->where('la_anh_dai_dien', 1);
            }, 'variants'])
            ->where('trang_thai', 1);

        // Xử lý tìm kiếm
        $searchQuery = $request->get('search', '');
        if (!empty($searchQuery)) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('ten_san_pham', 'LIKE', '%' . $searchQuery . '%')
                  ->orWhere('mo_ta', 'LIKE', '%' . $searchQuery . '%')
                  ->orWhereHas('brand', function ($brandQuery) use ($searchQuery) {
                      $brandQuery->where('ten_thuong_hieu', 'LIKE', '%' . $searchQuery . '%');
                  });
            });
        }

        // Bộ lọc giới tính
        if ($request->filled('gender')) {
            $query->where('gioi_tinh', $request->gender);
        }

        // Bộ lọc thương hiệu
        if ($request->filled('brand_id')) {
            $query->whereIn('thuong_hieu_id', (array) $request->brand_id);
        }

        // Bộ lọc giá
        if ($request->filled('price_from')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('gia', '>=', (float) $request->price_from);
            });
        }
        if ($request->filled('price_to')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('gia', '<=', (float) $request->price_to);
            });
        }

        // Sắp xếp
        $sort = $request->get('sort', 'newest');
        if ($sort === 'price_asc') {
            $query->withMin('variants as gia', 'gia')->orderBy('gia', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->withMin('variants as gia', 'gia')->orderBy('gia', 'desc');
        } else {
            $query->orderByDesc('ngay_tao');
        }

        // Phân trang
        $products = $query->paginate(12)->appends($request->query());

        // Sidebar: danh sách thương hiệu + dung tích
        $brands     = Brand::orderBy('ten_thuong_hieu')->get(['thuong_hieu_id', 'ten_thuong_hieu']);
        $capacities = ProductVariant::select('dung_tich')->distinct()->orderBy('dung_tich')->get();

        // Tạo title dựa trên tìm kiếm
        $title = 'Tất cả sản phẩm';
        if (!empty($searchQuery)) {
            $title = 'Kết quả tìm kiếm cho: "' . $searchQuery . '"';
        }

        return view('frontend.products.index', [
            'title'         => $title,
            'products'      => $products,
            'brands'        => $brands,
            'capacities'    => $capacities,
            'totalProducts' => $products->total(),
            'currentPage'   => $products->currentPage(),
            'totalPages'    => $products->lastPage(),
            'currentGender' => $request->get('gender', ''),
            'currentPriceFrom' => $request->get('price_from', ''),
            'currentPriceTo' => $request->get('price_to', ''),
            'currentBrand' => $request->get('brand_id', []),
            'currentCapacity' => $request->get('capacity', []),
            'currentSort' => $request->get('sort', 'newest'),
            'searchQuery' => $searchQuery,
        ]);
    }

    /**
     * Hiển thị trang chi tiết một sản phẩm.
     */
    public function show($slug)
    {
        $product = Product::with([
'brand',
'images',
'variants',
'reviews' => function ($q) {
    $q->with('user')->where('trang_thai', 1)->orderByDesc('ngay_danh_gia');
},
            ])
            ->where('duong_dan', $slug)
            ->where('trang_thai', 1)
            ->first();

        if (!$product) {
            abort(404, 'Sản phẩm không tồn tại.');
        }

        // Sản phẩm liên quan (cùng thương hiệu)
        $relatedProducts = Product::with(['brand', 'images' => function ($q) {
                $q->where('la_anh_dai_dien', 1);
            }])
            ->where('thuong_hieu_id', $product->thuong_hieu_id)
            ->where('san_pham_id', '!=', $product->san_pham_id)
            ->where('trang_thai', 1)
            ->limit(4)
            ->get();

        // Wishlist
        $wishlistProductIds = [];
        if (Session::has('user')) {
            $wishlistItems = Wishlist::where('nguoi_dung_id', Session::get('user.id'))->get();
            $wishlistProductIds = $wishlistItems->pluck('san_pham_id')->toArray();
        }

        $featuredProducts = Product::getNewest(4);

        return view('frontend.products.detail', [
            'title'             => $product->ten_san_pham,
            'product'           => $product,
            'brand'             => $product->brand,
            'images'            => $product->images,
            'variants'          => $product->variants,
            'reviews'           => $product->reviews,
            'relatedProducts'   => $relatedProducts,
            'wishlistProductIds'=> $wishlistProductIds,
            'featuredProducts'  => $featuredProducts,
        ]);
    }

    /**
     * Tìm kiếm sản phẩm cho autocomplete (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $limit = $request->get('limit', 10);

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Debug: Log the query
        Log::info('Search query: ' . $query);

        $products = Product::with(['brand', 'images' => function ($q) {
                $q->where('la_anh_dai_dien', 1);
            }, 'variants'])
            ->where('trang_thai', 1)
            ->where(function ($q) use ($query) {
                $q->where('ten_san_pham', 'LIKE', '%' . $query . '%')
                  ->orWhere('mo_ta', 'LIKE', '%' . $query . '%')
                  ->orWhereHas('brand', function ($brandQuery) use ($query) {
                      $brandQuery->where('ten_thuong_hieu', 'LIKE', '%' . $query . '%');
                  });
            })
            ->limit($limit)
            ->get();

        // Debug: Log the results count
        Log::info('Search results count: ' . $products->count());

        $results = $products->map(function ($product) {
            $imageUrl = $product->images->first() ? asset('uploads/products/' . $product->images->first()->duong_dan_anh) : asset('images/no-image.png');
            $minPrice = $product->variants->min('gia');
            $maxPrice = $product->variants->max('gia');

            return [
                'id' => $product->san_pham_id,
                'name' => $product->ten_san_pham,
                'brand' => $product->brand->ten_thuong_hieu ?? '',
                'image' => $imageUrl,
                'price' => $minPrice === $maxPrice ? number_format($minPrice) . '₫' : number_format($minPrice) . '₫ - ' . number_format($maxPrice) . '₫',
                'slug' => $product->duong_dan,
                'url' => route('products.show', $product->duong_dan)
            ];
        });

        return response()->json($results);
    }
}
