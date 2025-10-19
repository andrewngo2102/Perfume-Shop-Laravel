<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class PromotionAdminController extends Controller
{
    // List all coupons
    public function couponsIndex()
    {
        $coupons = Coupon::all();
        $title = 'Danh sách mã giảm giá';
        return view('backend.promotions.coupons.index', compact('coupons', 'title'));
    }

    // Show create coupon form
    public function couponsCreate()
    {
        return view('backend.promotions.coupons.create');
    }

    // Store new coupon
    public function couponsStore(Request $request)
    {
        $request->validate([
            'ma_code' => 'required|unique:ma_giam_gia,ma_code',
            'loai_giam_gia' => 'required|in:phan_tram,so_tien',
            'gia_tri_giam' => 'required|numeric|min:0',
            'so_luong_phat_hanh' => 'nullable|integer|min:0',
            'ngay_bat_dau' => 'nullable|date',
            'ngay_ket_thuc' => 'nullable|date|after_or_equal:ngay_bat_dau',
            'mo_ta' => 'nullable|string',
            'dieu_kien_ap_dung' => 'nullable|string',
            'trang_thai' => 'nullable|boolean',
        ]);

        $coupon = new Coupon();
        $coupon->ma_code = $request->ma_code;
        $coupon->loai_giam_gia = $request->loai_giam_gia;
        $coupon->gia_tri_giam = $request->gia_tri_giam;
        $coupon->so_luong_phat_hanh = $request->so_luong_phat_hanh ?? 0;
        $coupon->ngay_bat_dau = $request->ngay_bat_dau;
        $coupon->ngay_ket_thuc = $request->ngay_ket_thuc;
        $coupon->mo_ta = $request->mo_ta;
        $coupon->dieu_kien_ap_dung = $request->dieu_kien_ap_dung;
        $coupon->trang_thai = $request->has('trang_thai') ? 1 : 0;

        $coupon->save();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    // Show edit coupon form
    public function couponsEdit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $title = 'Sửa mã giảm giá';
        return view('backend.promotions.coupons.edit', compact('coupon', 'title'));
    }

    // Update coupon
    public function couponsUpdate(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'ma_code' => 'required|unique:ma_giam_gia,ma_code,' . $coupon->ma_giam_gia_id . ',ma_giam_gia_id',
            'loai_giam_gia' => 'required|in:phan_tram,so_tien',
            'gia_tri_giam' => 'required|numeric|min:0',
            'so_luong_phat_hanh' => 'nullable|integer|min:0',
            'ngay_bat_dau' => 'nullable|date',
            'ngay_ket_thuc' => 'nullable|date|after_or_equal:ngay_bat_dau',
            'mo_ta' => 'nullable|string',
            'dieu_kien_ap_dung' => 'nullable|string',
            'trang_thai' => 'nullable|boolean',
        ]);

        $coupon->ma_code = $request->ma_code;
        $coupon->loai_giam_gia = $request->loai_giam_gia;
        $coupon->gia_tri_giam = $request->gia_tri_giam;
        $coupon->so_luong_phat_hanh = $request->so_luong_phat_hanh ?? 0;
        $coupon->ngay_bat_dau = $request->ngay_bat_dau;
        $coupon->ngay_ket_thuc = $request->ngay_ket_thuc;
        $coupon->mo_ta = $request->mo_ta;
        $coupon->dieu_kien_ap_dung = $request->dieu_kien_ap_dung;
        $coupon->trang_thai = $request->has('trang_thai') ? 1 : 0;

        $coupon->save();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    // Delete coupon
    public function couponsDelete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }

    // Toggle coupon status
    public function couponsToggle($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->trang_thai = !$coupon->trang_thai;
        $coupon->save();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon status updated successfully.');
    }
}
