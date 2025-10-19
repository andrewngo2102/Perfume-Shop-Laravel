<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    /**
     * Danh sách tất cả trang đang công khai (trang_thai = 1)
     */
    public function index()
    {
        $pages = Page::where('trang_thai', 1)
            ->orderByDesc('ngay_cap_nhat')
            ->get();

        return view('frontend.pages.index', [
            'title' => 'Trang thông tin',
            'pages' => $pages,
        ]);
    }

    /**
     * Hiển thị chi tiết 1 trang theo slug (duong_dan) hoặc id
     * Route ví dụ: /page/{slug} hoặc /page/id/{id}
     */
    public function show($key)
    {
        if (is_numeric($key)) {
            $page = Page::where('trang_id', $key)
                ->where('trang_thai', 1)
                ->first();
        } else {
            $page = Page::where('duong_dan', $key)
                ->where('trang_thai', 1)
                ->first();
        }

        if (!$page) {
            return redirect('/pages')->withErrors(['error' => 'Trang không tồn tại hoặc đã bị ẩn.']);
        }

        return view('frontend.pages.show', [
            'title' => $page->tieu_de,
            'page'  => $page,
        ]);
    }
}
