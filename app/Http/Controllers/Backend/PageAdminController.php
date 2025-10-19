<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageAdminController extends Controller
{
    /**
     * Danh sách trang (có bộ lọc trạng thái nếu cần)
     */
    public function index(Request $request)
    {
        $query = Page::query();

        if ($request->filled('status')) {
            $query->where('trang_thai', $request->status);
        }

        $pages = $query->orderByDesc('ngay_cap_nhat')->get();

        return view('backend.pages.index', [
            'title' => 'Quản lý trang nội dung',
            'pages' => $pages,
        ]);
    }

    /**
     * Form tạo mới
     */
    public function create()
    {
        return view('backend.pages.create', [
            'title' => 'Thêm trang mới',
        ]);
    }

    /**
     * Lưu trang mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'tieu_de'  => 'required|string|max:255',
            'duong_dan'=> 'nullable|string|max:255|unique:trang_noi_dung,duong_dan',
            'noi_dung' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'trang_thai' => 'nullable|in:0,1',
        ]);

        Page::create([
            'tieu_de'          => $request->tieu_de,
            'duong_dan'        => $request->duong_dan,
            'noi_dung'         => $request->noi_dung,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'trang_thai'       => $request->trang_thai ?? 1,
            'ngay_cap_nhat'    => now(),
        ]);

        return redirect('/admin/pages')->with('success', 'Đã tạo trang mới.');
    }

    /**
     * Form chỉnh sửa
     */
    public function edit($id)
    {
        $page = Page::find($id);

        if (!$page) {
            return redirect('/admin/pages')->withErrors(['error' => 'Không tìm thấy trang.']);
        }

        return view('backend.pages.edit', [
            'title' => 'Chỉnh sửa trang',
            'page'  => $page,
        ]);
    }

    /**
     * Cập nhật trang
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tieu_de'  => 'required|string|max:255',
            'duong_dan'=> "nullable|string|max:255|unique:trang_noi_dung,duong_dan,$id,trang_id",
            'noi_dung' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'trang_thai' => 'nullable|in:0,1',
        ]);

        $page = Page::find($id);
        if (!$page) {
            return redirect('/admin/pages')->withErrors(['error' => 'Không tìm thấy trang.']);
        }

        $page->update([
            'tieu_de'          => $request->tieu_de,
            'duong_dan'        => $request->duong_dan,
            'noi_dung'         => $request->noi_dung,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'trang_thai'       => $request->trang_thai ?? 1,
            'ngay_cap_nhat'    => now(),
        ]);

        return redirect('/admin/pages')->with('success', 'Đã cập nhật trang.');
    }

    /**
     * Xóa trang
     */
    public function delete($id)
    {
        $page = Page::find($id);
        if ($page) {
            $page->delete();
        }

        return redirect('/admin/pages')->with('success', 'Đã xóa trang.');
    }

    /**
     * Bật/Tắt trạng thái hiển thị (nhanh)
     */
    public function toggle($id)
    {
        $page = Page::find($id);

        if (!$page) {
            return redirect('/admin/pages')->withErrors(['error' => 'Không tìm thấy trang.']);
        }

        $new = $page->trang_thai ? 0 : 1;
        $page->update([
            'trang_thai'    => $new,
            'ngay_cap_nhat' => now(),
        ]);

        return redirect('/admin/pages')->with('success', 'Đã ' . ($new ? 'hiển thị' : 'ẩn') . ' trang.');
    }
}
