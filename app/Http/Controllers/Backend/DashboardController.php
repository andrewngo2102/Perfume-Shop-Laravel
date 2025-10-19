<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Doanh thu + số đơn hôm nay
        $today = Order::selectRaw('COUNT(*) as so_don_hom_nay, COALESCE(SUM(tong_thanh_toan),0) as doanh_thu_hom_nay')
            ->whereDate('ngay_dat', today())
            ->first();

        // Doanh thu + số đơn tháng này
        $month = Order::selectRaw('COUNT(*) as so_don_thang, COALESCE(SUM(tong_thanh_toan),0) as doanh_thu_thang')
            ->whereYear('ngay_dat', now()->year)
            ->whereMonth('ngay_dat', now()->month)
            ->first();

        // Khách hàng mới trong tháng
        $newUsers = User::whereYear('ngay_tao', now()->year)
            ->whereMonth('ngay_tao', now()->month)
            ->count();

        // Sản phẩm sắp hết hàng (<= 5)
        $lowStock = ProductVariant::with('product')
            ->where('so_luong_ton', '<=', 5)
            ->orderBy('so_luong_ton', 'asc')
            ->limit(20)
            ->get();

        // Đơn hàng gần đây
        $recentOrders = Order::with(['status', 'paymentStatus', 'user'])
            ->orderByDesc('ngay_dat')
            ->limit(10)
            ->get();

        // Biểu đồ doanh thu 12 tháng gần nhất
        $revenueByMonth = Order::select(
                DB::raw("DATE_FORMAT(ngay_dat, '%Y-%m') as thang"),
                DB::raw("COALESCE(SUM(tong_thanh_toan),0) as doanh_thu")
            )
            ->where('ngay_dat', '>=', now()->subMonths(12))
            ->groupBy(DB::raw("DATE_FORMAT(ngay_dat, '%Y-%m')"))
            ->orderBy('thang', 'asc')
            ->get();

        return view('backend.dashboard.index', [
            'title'          => 'Tổng quan',
            'today'          => $today,
            'month'          => $month,
            'newUsers'       => $newUsers,
            'lowStock'       => $lowStock,
            'recentOrders'   => $recentOrders,
            'revenueByMonth' => $revenueByMonth,
        ]);
    }
}
