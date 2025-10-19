<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerAdminController extends Controller
{
    /**
     * Danh sách banner
     */
    public function index()
    {
        $banners = Banner::orderByDesc('ngay_tao')->get();

        return view('backend.banners.index', [
            'title'   => 'Quản lý Banner',
            'banners' => $banners,
        ]);
    }

    /**
     * Form tạo banner mới
     */
    public function create()
    {
        return view('backend.banners.create', [
            'title' => 'Thêm Banner mới',
        ]);
    }

    /**
     * Lưu banner mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_banner' => 'required|string|max:255',
            'hinh_anh'   => 'nullable|string|max:255',
            'duong_dan'  => 'nullable|string|max:255',
            'trang_thai' => 'required|in:0,1',
        ]);

        Banner::create([
            'ten_banner' => $request->ten_banner,
            'hinh_anh'   => $request->hinh_anh,
            'duong_dan'  => $request->duong_dan,
            'trang_thai' => $request->trang_thai,
            'ngay_tao'   => now(),
        ]);

        return redirect('/admin/banners')->with('success', 'Banner đã được thêm.');
    }

    /**
     * Form chỉnh sửa banner
     */
    public function edit($id)
    {
        $banner = Banner::find($id);

        if (!$banner) {
            return redirect('/admin/banners')->withErrors(['error' => 'Không tìm thấy banner.']);
        }

        return view('backend.banners.edit', [
            'title'  => 'Chỉnh sửa Banner',
            'banner' => $banner,
        ]);
    }

    /**
     * Cập nhật banner
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_banner' => 'required|string|max:255',
            'hinh_anh'   => 'nullable|string|max:255',
            'duong_dan'  => 'nullable|string|max:255',
            'trang_thai' => 'required|in:0,1',
        ]);

        $banner = Banner::find($id);
        if (!$banner) {
            return redirect('/admin/banners')->withErrors(['error' => 'Không tìm thấy banner.']);
        }

        $banner->update([
            'ten_banner' => $request->ten_banner,
            'hinh_anh'   => $request->hinh_anh,
            'duong_dan'  => $request->duong_dan,
            'trang_thai' => $request->trang_thai,
            'ngay_cap_nhat' => now(),
        ]);

        return redirect('/admin/banners')->with('success', 'Banner đã được cập nhật.');
    }

    /**
     * Xóa banner
     */
    public function delete($id)
    {
        $banner = Banner::find($id);
        if ($banner) {
            $banner->delete();
        }

        return redirect('/admin/banners')->with('success', 'Banner đã bị xóa.');
    }
}
