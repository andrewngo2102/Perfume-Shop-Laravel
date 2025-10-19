<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use App\Models\FragranceGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    /**
     * Danh sách sản phẩm + bộ lọc cơ bản
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('ten_san_pham', 'like', '%' . $request->q . '%')
                  ->orWhere('duong_dan', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('danh_muc_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('thuong_hieu_id', $request->brand_id);
        }

        if ($request->filled('status')) {
            $query->where('trang_thai', $request->status);
        }

        $products   = $query->orderByDesc('ngay_tao')->paginate(15);
        $categories = Category::orderBy('ten_danh_muc')->get();
        $brands     = Brand::orderBy('ten_thuong_hieu')->get();

        return view('backend.products.index', compact('products', 'categories', 'brands'))
            ->with('title', 'Quản lý sản phẩm');
    }

    /**
     * Form thêm sản phẩm
     */
    public function create()
    {
        $categories = Category::orderBy('ten_danh_muc')->get();
        $brands     = Brand::orderBy('ten_thuong_hieu')->get();
        $groups     = FragranceGroup::orderBy('ten_nhom_huong')->get();

        return view('backend.products.create', compact('categories', 'brands', 'groups'))
            ->with('title', 'Thêm sản phẩm');
    }

    /**
     * Lưu sản phẩm mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_san_pham' => 'required|string|max:255',
            'duong_dan'    => 'nullable|string|max:255|unique:san_pham,duong_dan',
        ], [
            'duong_dan.unique' => 'Đường dẫn (slug) đã được sử dụng. Vui lòng chọn đường dẫn khác.',
        ]);

        // Auto-generate slug if empty
        $slug = $request->duong_dan;
        if (!$slug) {
            $slug = Str::slug($request->ten_san_pham);
            $originalSlug = $slug;
            $counter = 1;
            while (Product::where('duong_dan', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        DB::transaction(function () use ($request, $slug) {
            $product = Product::create([
                'ten_san_pham'     => $request->ten_san_pham,
                'duong_dan'        => $slug,
                'danh_muc_id'      => $request->danh_muc_id,
                'thuong_hieu_id'   => $request->thuong_hieu_id,
                'mo_ta'            => $request->mo_ta,
                'gioi_tinh'        => $request->gioi_tinh,
                'nam_ra_mat'       => $request->nam_ra_mat,
                'nong_do'          => $request->nong_do,
                'do_luu_huong'     => $request->do_luu_huong,
                'do_toa_huong'     => $request->do_toa_huong,
                'thoi_diem_khuyen_dung' => $request->thoi_diem_khuyen_dung,
                'huong_dau'        => $request->huong_dau,
                'huong_giua'       => $request->huong_giua,
                'huong_cuoi'       => $request->huong_cuoi,
                'meta_title'       => $request->meta_title,
                'meta_description' => $request->meta_description,
                'trang_thai'       => $request->trang_thai ?? 1,
                'ngay_tao'         => now(),
                'ngay_cap_nhat'    => now(),
            ]);

            // Nhóm hương
            if ($request->filled('nhom_huong_id')) {
                $product->fragranceGroups()->sync($request->nhom_huong_id);
            }

            // Biến thể
            if ($request->filled('dung_tich')) {
                foreach ($request->dung_tich as $i => $capacity) {
                    if ($capacity) {
                        ProductVariant::create([
                            'san_pham_id'   => $product->san_pham_id,
                            'dung_tich'     => $capacity,
                            'ma_sku'        => $request->ma_sku[$i] ?? null,
                            'gia'           => $request->gia[$i] ?? 0,
                            'gia_khuyen_mai'=> $request->gia_khuyen_mai[$i] ?? null,
                            'so_luong_ton'  => $request->so_luong_ton[$i] ?? 0,
                            'ma_vach'       => $request->ma_vach[$i] ?? null,
                        ]);
                    }
                }
            }

            // Ảnh
            if ($request->hasFile('images')) {
                $uploadPath = public_path('uploads/products');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                foreach ($request->file('images') as $i => $image) {
                    $originalName = $image->getClientOriginalName();
                    $filename = time() . '_' . $originalName;
                    $image->move($uploadPath, $filename);
                    DB::table('hinh_anh_san_pham')->insert([
                        'san_pham_id'    => $product->san_pham_id,
                        'duong_dan_anh'  => 'uploads/products/' . $filename,
                        'la_anh_dai_dien'=> !empty($request->la_anh_dai_dien[$i]) ? 1 : 0,
                    ]);
                }
            }
        });

        return redirect('/admin/products')->with('success', 'Đã tạo sản phẩm.');
    }

    /**
     * Form sửa sản phẩm
     */
    public function edit($id)
    {
        $id = (int) $id;
        $product = Product::with(['variants', 'images', 'fragranceGroups'])->find($id);
        if (!$product) {
            return redirect('/admin/products')->withErrors(['error' => 'Không tìm thấy sản phẩm.']);
        }

        $categories = Category::orderBy('ten_danh_muc')->get();
        $brands     = Brand::orderBy('ten_thuong_hieu')->get();
        $groups     = FragranceGroup::orderBy('ten_nhom_huong')->get();

        return view('backend.products.edit', compact('product', 'categories', 'brands', 'groups'))
            ->with('title', 'Chỉnh sửa sản phẩm');
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_san_pham' => 'required|string|max:255',
            'duong_dan'    => "nullable|string|max:255|unique:san_pham,duong_dan,$id,san_pham_id",
        ]);

        $product = Product::find($id);
        if (!$product) {
            return redirect('/admin/products')->withErrors(['error' => 'Không tìm thấy sản phẩm.']);
        }

        // Auto-generate slug if empty
        $slug = $request->duong_dan;
        if (!$slug) {
            $slug = Str::slug($request->ten_san_pham);
            $originalSlug = $slug;
            $counter = 1;
            while (Product::where('duong_dan', $slug)->where('san_pham_id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        DB::transaction(function () use ($request, $product, $slug) {
            $product->update([
                'ten_san_pham'     => $request->ten_san_pham,
                'duong_dan'        => $slug,
                'danh_muc_id'      => $request->danh_muc_id,
                'thuong_hieu_id'   => $request->thuong_hieu_id,
                'mo_ta'            => $request->mo_ta,
                'gioi_tinh'        => $request->gioi_tinh,
                'nam_ra_mat'       => $request->nam_ra_mat,
                'nong_do'          => $request->nong_do,
                'do_luu_huong'     => $request->do_luu_huong,
                'do_toa_huong'     => $request->do_toa_huong,
                'thoi_diem_khuyen_dung' => $request->thoi_diem_khuyen_dung,
                'huong_dau'        => $request->huong_dau,
                'huong_giua'       => $request->huong_giua,
                'huong_cuoi'       => $request->huong_cuoi,
                'meta_title'       => $request->meta_title,
                'meta_description' => $request->meta_description,
                'trang_thai'       => $request->trang_thai ?? 1,
                'ngay_cap_nhat'    => now(),
            ]);

            // Nhóm hương
            $product->fragranceGroups()->sync($request->nhom_huong_id ?? []);

            // Handle variants update/delete/create
            $submittedVariantIds = $request->input('bien_the_id', []);

            // Delete variants not submitted (removed by user)
            if (!empty($submittedVariantIds)) {
                ProductVariant::where('san_pham_id', $product->san_pham_id)
                    ->whereNotIn('bien_the_id', $submittedVariantIds)
                    ->delete();
            } else {
                ProductVariant::where('san_pham_id', $product->san_pham_id)->delete();
            }

            if ($request->filled('dung_tich')) {
                foreach ($request->dung_tich as $i => $capacity) {
                    if ($capacity && $capacity > 0) {
                        $data = [
                            'dung_tich'     => $capacity,
                            'ma_sku'        => $request->ma_sku[$i] ?? null,
                            'gia'           => $request->gia[$i] ?? 0,
                            'gia_khuyen_mai'=> $request->gia_khuyen_mai[$i] ?? null,
                            'so_luong_ton'  => $request->so_luong_ton[$i] ?? 0,
                            'ma_vach'       => $request->ma_vach[$i] ?? null,
                        ];

                        $variantId = $request->bien_the_id[$i] ?? null;
                        if ($variantId) {
                            // Update existing variant
                            ProductVariant::where('bien_the_id', $variantId)
                                ->update($data);
                        } else {
                            // Create new variant
                            $data['san_pham_id'] = $product->san_pham_id;
                            ProductVariant::create($data);
                        }
                    }
                }
            }

            // Handle existing images update and deletion
            $existingImages = DB::table('hinh_anh_san_pham')->where('san_pham_id', $product->san_pham_id)->get();

            $submittedExistingImages = $request->input('existing_images', []);
            $submittedMainImages = $request->input('la_anh_dai_dien', []);

            // Delete images that are not in submitted existing images
            foreach ($existingImages as $existingImage) {
                if (!in_array($existingImage->duong_dan_anh, $submittedExistingImages)) {
                    DB::table('hinh_anh_san_pham')
                        ->where('san_pham_id', $product->san_pham_id)
                        ->where('duong_dan_anh', $existingImage->duong_dan_anh)
                        ->delete();
                }
            }

            // Update la_anh_dai_dien flag for existing images
            foreach ($submittedExistingImages as $imagePath) {
                DB::table('hinh_anh_san_pham')
                    ->where('san_pham_id', $product->san_pham_id)
                    ->where('duong_dan_anh', $imagePath)
                    ->update([
                        'la_anh_dai_dien' => in_array($imagePath, $submittedMainImages) ? 1 : 0,
                    ]);
            }

            // Add new uploaded images
            $mainNew = $request->input('la_anh_dai_dien_new', []);
            if ($request->hasFile('images')) {
                $uploadPath = public_path('uploads/products');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                foreach ($request->file('images') as $i => $image) {
                    $isMain = isset($mainNew[$i]) && $mainNew[$i] == '1' ? 1 : 0;
                    $originalName = $image->getClientOriginalName();
                    $filename = time() . '_' . $originalName;
                    $image->move($uploadPath, $filename);
                    DB::table('hinh_anh_san_pham')->insert([
                        'san_pham_id'    => $product->san_pham_id,
                        'duong_dan_anh'  => 'uploads/products/' . $filename,
                        'la_anh_dai_dien'=> $isMain,
                    ]);
                }
            }
        });

        return redirect("/admin/products/$id/edit")->with('success', 'Đã cập nhật sản phẩm.');
    }

    /**
     * Xóa sản phẩm (hoặc ẩn nếu đã phát sinh đơn hàng)
     */
    public function delete($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect('/admin/products')->withErrors(['error' => 'Không tìm thấy sản phẩm.']);
        }

        $hasOrders = DB::table('chi_tiet_don_hang')
            ->join('bien_the_san_pham', 'bien_the_san_pham.bien_the_id', '=', 'chi_tiet_don_hang.bien_the_id')
            ->where('bien_the_san_pham.san_pham_id', $id)
            ->exists();

        if ($hasOrders) {
            $product->update(['trang_thai' => 0, 'ngay_cap_nhat' => now()]);
            return redirect('/admin/products')->with('success', 'Sản phẩm đã được ẩn (đã phát sinh đơn hàng).');
        }

        DB::transaction(function () use ($product) {
            $product->fragranceGroups()->detach();
            ProductVariant::where('san_pham_id', $product->san_pham_id)->delete();
            DB::table('hinh_anh_san_pham')->where('san_pham_id', $product->san_pham_id)->delete();
            $product->delete();
        });

        return redirect('/admin/products')->with('success', 'Đã xóa sản phẩm.');
    }

    /**
     * Bật/Tắt trạng thái bán
     */
    public function toggle($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect('/admin/products')->withErrors(['error' => 'Không tìm thấy sản phẩm.']);
        }

        $new = $product->trang_thai ? 0 : 1;
        $product->update([
            'trang_thai'    => $new,
            'ngay_cap_nhat' => now(),
        ]);

        return redirect('/admin/products')->with('success', 'Đã ' . ($new ? 'bật bán' : 'ngừng bán') . ' sản phẩm.');
    }
}
