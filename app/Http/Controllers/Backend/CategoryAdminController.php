<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryAdminController extends Controller
{
    /**
     * Danh sách danh mục
     */
    public function index()
    {
        $categories = Category::orderBy('ten_danh_muc')->get();

        return view('backend.categories.index', [
            'title'      => 'Quản lý danh mục',
            'categories' => $categories,
        ]);
    }

    /**
     * Form thêm danh mục
     */
    public function create()
    {
        $parentCategories = Category::orderBy('ten_danh_muc')->get();

        return view('backend.categories.create', [
            'title'            => 'Thêm danh mục',
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Lưu danh mục mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
            'duong_dan'    => 'nullable|string|max:255|unique:categories,duong_dan',
            'danh_muc_cha_id' => 'nullable|integer|exists:categories,id',
            'mo_ta'        => 'nullable|string',
            'meta_title'   => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        Category::create($request->only([
            'ten_danh_muc',
            'duong_dan',
            'danh_muc_cha_id',
            'mo_ta',
            'meta_title',
            'meta_description',
        ]));

        return redirect('/admin/categories')->with('success', 'Thêm danh mục thành công.');
    }

    /**
     * Form chỉnh sửa danh mục
     */
    public function edit($id)
    {
        $category = Category::find($id);
        $parentCategories = Category::orderBy('ten_danh_muc')->get();

        if (!$category) {
            return redirect('/admin/categories')->withErrors(['error' => 'Không tìm thấy danh mục.']);
        }

        return view('backend.categories.edit', [
            'title'            => 'Chỉnh sửa danh mục',
            'category'         => $category,
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
            'duong_dan'    => "nullable|string|max:255|unique:categories,duong_dan,$id,id",
            'danh_muc_cha_id' => 'nullable|integer|exists:categories,id',
            'mo_ta'        => 'nullable|string',
            'meta_title'   => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $category = Category::find($id);
        if (!$category) {
            return redirect('/admin/categories')->withErrors(['error' => 'Không tìm thấy danh mục.']);
        }

        $category->update($request->only([
            'ten_danh_muc',
            'duong_dan',
            'danh_muc_cha_id',
            'mo_ta',
            'meta_title',
            'meta_description',
        ]));

        return redirect('/admin/categories')->with('success', 'Cập nhật danh mục thành công.');
    }

    /**
     * Xóa danh mục
     */
    public function delete($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->delete();
        }

        return redirect('/admin/categories')->with('success', 'Đã xóa danh mục.');
    }
}
