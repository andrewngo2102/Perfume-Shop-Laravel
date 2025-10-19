<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Redirect category slug to product listing page with appropriate filter.
     *
     * @param string $slug
     * @return RedirectResponse|\Illuminate\Http\Response
     */
    public function show(string $slug)
    {
        // Map slug → gender filter
        $slugToGender = [
            'nuoc-hoa-nam'    => 'Nam',
            'nuoc-hoa-nu'     => 'Nữ',
            'nuoc-hoa-unisex' => 'Unisex',
            // Thêm mapping khác nếu cần
        ];

        $gender = $slugToGender[$slug] ?? null;

        if ($gender) {
            return redirect('/products?gender=' . urlencode($gender));
        }

        // Nếu slug không hợp lệ → trả về 404
        abort(404, 'Trang không tồn tại.');
    }
}
