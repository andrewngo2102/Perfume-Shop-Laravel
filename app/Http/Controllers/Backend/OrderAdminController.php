<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderAdminController extends Controller
{
    /**
     * Danh sách đơn hàng với bộ lọc
     */
    public function index(Request $request)
    {
        $query = Order::with(['status', 'paymentStatus', 'user']);

        if ($request->filled('status_id')) {
            $query->where('trang_thai_don_hang_id', $request->status_id);
        }

        if ($request->filled('payment_status_id')) {
            $query->where('trang_thai_thanh_toan_id', $request->payment_status_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('ngay_dat', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('ngay_dat', '<=', $request->date_to);
        }

        $orders = $query->orderByDesc('ngay_dat')->get();

        return view('backend.orders.index', [
            'title'  => 'Quản lý đơn hàng',
            'orders' => $orders,
        ]);
    }

    /**
     * Xem chi tiết đơn hàng
     */
    public function show($id)
    {
        $order = Order::with([
                'status',
                'paymentStatus',
                'paymentMethod',
                'shippingMethod',
                //'shippingUnit', // Removed undefined relationship to fix error
                'user',
                'items.variant.product',
                'address'
            ])
            ->find($id);

        if (!$order) {
            return redirect('/admin/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        return view('backend.orders.show', [
            'title'   => "Chi tiết đơn hàng #$id",
            'order'   => $order,
            'items'   => $order->items,
            'address' => $order->address,
        ]);
    }

    /**
     * Cập nhật trạng thái đơn hàng / vận đơn
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'order_id'              => 'required|integer',
            'trang_thai_don_hang_id'=> 'required|integer',
            'ma_van_don'            => 'nullable|string|max:255',
            'don_vi_van_chuyen_id'  => 'nullable|integer',
        ]);

        $order = Order::find($request->order_id);
        if (!$order) {
            return redirect('/admin/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        $order->update([
            'trang_thai_don_hang_id' => $request->trang_thai_don_hang_id,
            'ma_van_don'             => $request->ma_van_don ?: null,
            'don_vi_van_chuyen_id'   => $request->don_vi_van_chuyen_id ?: null,
            'ngay_cap_nhat'          => now(),
        ]);

        return redirect("/admin/orders/{$order->don_hang_id}")->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    /**
     * Cập nhật trạng thái thanh toán
     */
    public function updatePayment(Request $request)
    {
        $request->validate([
            'order_id'                => 'required|integer',
            'trang_thai_thanh_toan_id'=> 'required|integer',
        ]);

        $order = Order::find($request->order_id);
        if (!$order) {
            return redirect('/admin/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        $order->update([
            'trang_thai_thanh_toan_id' => $request->trang_thai_thanh_toan_id,
            'ngay_cap_nhat'            => now(),
        ]);

        return redirect("/admin/orders/{$order->don_hang_id}")->with('success', 'Đã cập nhật trạng thái thanh toán.');
    }

    /**
     * Hủy đơn (admin)
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
        ]);

        $order = Order::find($request->order_id);
        if (!$order) {
            return redirect('/admin/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        $statusCancel = DB::table('trang_thai_don_hang')
            ->where('ten_trang_thai', 'Đã hủy')
            ->value('trang_thai_don_hang_id');

        $order->update([
            'trang_thai_don_hang_id' => $statusCancel ?: $order->trang_thai_don_hang_id,
            'ngay_cap_nhat'          => now(),
        ]);

        return redirect("/admin/orders/{$order->don_hang_id}")->with('success', 'Đơn hàng đã được hủy.');
    }
}
