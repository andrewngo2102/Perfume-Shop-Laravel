<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Danh sách thương hiệu
     */
    public function index()
    {
        $brands = Brand::orderBy('ten_thuong_hieu')->get();

        return view('frontend.brands.index', [
            'title'  => 'Danh sách thương hiệu',
            'brands' => $brands,
        ]);
    }

    /**
     * Chi tiết thương hiệu + sản phẩm liên quan
     */
    public function detail($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return redirect('/brands')->withErrors(['error' => 'Thương hiệu không tồn tại.']);
        }

        // Lấy sản phẩm liên quan
        $products = Product::where('thuong_hieu_id', $id)
            ->where('trang_thai', 1)
            ->orderByDesc('ngay_tao')
            ->paginate(12);

        return view('frontend.brands.detail', [
            'title'    => $brand->ten_thuong_hieu,
            'brand'    => $brand,
            'products' => $products,
        ]);
    }

    /**
     * Tìm kiếm thương hiệu
     */
    public function search(Request $request)
    {
        $keyword = $request->get('q', '');

        $brands = Brand::when($keyword, function ($query, $keyword) {
                return $query->where('ten_thuong_hieu', 'LIKE', "%$keyword%");
            })
            ->orderBy('ten_thuong_hieu')
            ->get();

        return view('frontend.brands.index', [
            'title'  => 'Kết quả tìm kiếm',
            'brands' => $brands,
        ]);
    }
}
