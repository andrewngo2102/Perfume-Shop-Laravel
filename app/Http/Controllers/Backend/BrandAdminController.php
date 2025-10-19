<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandAdminController extends Controller
{
    /**
     * Danh sách thương hiệu
     */
    public function index()
    {
        $brands = Brand::orderBy('ten_thuong_hieu')->get();

        return view('backend.brands.index', [
            'title'  => 'Quản lý thương hiệu',
            'brands' => $brands,
        ]);
    }

    /**
     * Form thêm thương hiệu
     */
    public function create()
    {
        return view('backend.brands.create', [
            'title' => 'Thêm thương hiệu mới',
        ]);
    }

    /**
     * Lưu thương hiệu mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_thuong_hieu' => 'required|string|max:255',
            'quoc_gia'        => 'nullable|string|max:255',
            'mo_ta'           => 'nullable|string',
            'logo'            => 'nullable|string|max:255',
        ]);

        Brand::create([
            'ten_thuong_hieu' => $request->ten_thuong_hieu,
            'quoc_gia'        => $request->quoc_gia,
            'mo_ta'           => $request->mo_ta,
            'logo'            => $request->logo,
        ]);

        return redirect('/admin/brands')->with('success', 'Thêm thương hiệu thành công.');
    }

    /**
     * Form chỉnh sửa thương hiệu
     */
    public function edit($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return redirect('/admin/brands')->withErrors(['error' => 'Không tìm thấy thương hiệu.']);
        }

        return view('backend.brands.edit', [
            'title' => 'Chỉnh sửa thương hiệu',
            'brand' => $brand,
        ]);
    }

    /**
     * Cập nhật thương hiệu
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_thuong_hieu' => 'required|string|max:255',
            'quoc_gia'        => 'nullable|string|max:255',
            'mo_ta'           => 'nullable|string',
            'logo'            => 'nullable|string|max:255',
        ]);

        $brand = Brand::find($id);
        if (!$brand) {
            return redirect('/admin/brands')->withErrors(['error' => 'Không tìm thấy thương hiệu.']);
        }

        $brand->update([
            'ten_thuong_hieu' => $request->ten_thuong_hieu,
            'quoc_gia'        => $request->quoc_gia,
            'mo_ta'           => $request->mo_ta,
            'logo'            => $request->logo,
        ]);

        return redirect('/admin/brands')->with('success', 'Cập nhật thương hiệu thành công.');
    }

    /**
     * Xóa thương hiệu
     */
    public function delete($id)
    {
        $brand = Brand::find($id);
        if ($brand) {
            $brand->delete();
        }

        return redirect('/admin/brands')->with('success', 'Xóa thương hiệu thành công.');
    }
}
