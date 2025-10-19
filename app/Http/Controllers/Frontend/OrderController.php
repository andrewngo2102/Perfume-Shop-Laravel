<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function getAuthUserId()
    {
        if (!Session::has('user')) {
            return null;
        }
        $user = Session::get('user');

        if (is_object($user)) {
            return $user->nguoi_dung_id ?? $user->id ?? null;
        }

        if (is_array($user)) {
            return $user['nguoi_dung_id'] ?? $user['id'] ?? null;
        }

        return null;
    }

    /**
     * Danh sách đơn hàng của người dùng hiện tại
     */
    public function index()
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return redirect('/login')->withErrors(['error' => 'Vui lòng đăng nhập để xem đơn hàng.']);
        }

        $orders = Order::with(['status', 'paymentStatus'])
            ->where('nguoi_dung_id', $userId)
            ->orderByDesc('ngay_dat')
            ->get();

        return view('frontend.orders.index', [
            'title'  => 'Đơn hàng của tôi',
            'orders' => $orders,
        ]);
    }

    /**
     * Chi tiết 1 đơn hàng (chỉ cho chính chủ)
     */
    public function show($id)
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return redirect('/login');
        }

        $order = Order::with([
                'status',
                'paymentStatus',
                'paymentMethod',
                'shippingMethod',
                'items.product.images',
                'items.product.brand',
                'items.variant'
            ])
            ->where('nguoi_dung_id', $userId)
            ->find($id);

        if (!$order) {
            return redirect('/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        return view('frontend.orders.detail', [
            'title'   => 'Đơn hàng #' . $id,
            'order'   => $order,
            'items'   => $order->items,
        ]);
    }

    /**
     * Khách hủy đơn nếu còn "Chờ xác nhận"
     */
    public function cancel($id, Request $request)
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return redirect('/login');
        }

        $order = Order::where('nguoi_dung_id', $userId)->find($id);

        if (!$order) {
            return redirect('/orders')->withErrors(['error' => 'Không tìm thấy đơn hàng.']);
        }

        // Lấy trạng thái "Chờ xác nhận"
        $pendingId = DB::table('trang_thai_don_hang')
            ->where('ten_trang_thai', 'Chờ xác nhận')
            ->value('trang_thai_don_hang_id');

        if ((int) $order->trang_thai_don_hang_id !== (int) $pendingId) {
            return redirect("/orders/$id")->withErrors(['error' => 'Đơn hàng không thể hủy ở trạng thái hiện tại.']);
        }

        // Lấy trạng thái "Đã hủy"
        $cancelId = DB::table('trang_thai_don_hang')
            ->where('ten_trang_thai', 'Đã hủy')
            ->value('trang_thai_don_hang_id');

        $order->update([
            'trang_thai_don_hang_id' => $cancelId ?: $order->trang_thai_don_hang_id,
            'ngay_cap_nhat'          => now(),
        ]);

        return redirect("/orders/$id")->with('success', "Bạn đã hủy đơn hàng #$id");
    }
}
