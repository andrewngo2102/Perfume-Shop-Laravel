<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Address;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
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
     * Hồ sơ cá nhân (gồm tabs: info, orders, addresses, wishlist, reviews)
     */
    public function profile()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $userId   = $this->getAuthUserId();
        $user     = User::find($userId);
        $orders   = Order::with('status')->where('nguoi_dung_id', $userId)->latest('ngay_dat')->get();
        $addresses= Address::where('nguoi_dung_id', $userId)->get();

        // Eager load product and images with reviews
        $reviews  = Review::with('product.images')
            ->where('nguoi_dung_id', $userId)
            ->orderBy('ngay_danh_gia', 'desc')
            ->get()
            ->map(function ($review) {
                $product = $review->product;
                $imageUrl = 'https://placehold.co/80x80';
                if ($product && $product->images && $product->images->count() > 0) {
                    $imageUrl = asset($product->images->first()->duong_dan_anh);
                }
                $review->product_image = $imageUrl;
                $review->ten_san_pham = $product ? $product->ten_san_pham : '';
                return $review;
            });

        $wishlistProductIds = Wishlist::where('nguoi_dung_id', $userId)
            ->pluck('san_pham_id')
            ->toArray();
        $wishlist = Product::whereIn('san_pham_id', $wishlistProductIds)->get();

        return view('frontend.user.profile', [
            'title'     => 'Tài khoản của tôi',
            'user'      => $user,
            'orders'    => $orders,
            'addresses' => $addresses,
            'wishlist'  => $wishlist,
            'reviews'   => $reviews,
        ]);
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'gioi_tinh'     => 'nullable|in:Nam,Nữ,Unisex',
            'ngay_sinh'     => 'nullable|date',
        ]);

        $userId = $this->getAuthUserId();
        $user   = User::find($userId);
        $user->update($request->only('ho_ten', 'so_dien_thoai', 'gioi_tinh', 'ngay_sinh'));

        return redirect('/user/profile')->with('success', 'Đã cập nhật hồ sơ.');
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'old_password'     => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $userId = $this->getAuthUserId();
        $user   = User::find($userId);

        if (!$user || !Hash::check($request->input('old_password'), $user->mat_khau_hash)) {
            return redirect('/user/profile')->withErrors(['error' => 'Mật khẩu cũ không đúng.']);
        }

        $user->update([
            'mat_khau_hash' => Hash::make($request->input('new_password')),
        ]);

        return redirect('/user/profile')->with('success', 'Đã đổi mật khẩu thành công.');
    }

    /**
     * Thêm địa chỉ
     */
    public function addAddress(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:20',
            'tinh_thanh'    => 'required|string|max:255',
            'quan_huyen'    => 'required|string|max:255',
            'phuong_xa'     => 'required|string|max:255',
            'dia_chi_cu_the'=> 'required|string|max:255',
        ]);

        $userId = $this->getAuthUserId();

        // Tạo địa chỉ mới (mặc định không phải mặc định)
        $newAddress = Address::create([
            'nguoi_dung_id'           => $userId,
            'ho_ten_nguoi_nhan'       => $request->input('ho_ten'),
            'so_dien_thoai_nguoi_nhan'=> $request->input('so_dien_thoai'),
            'tinh_thanh'              => $request->input('tinh_thanh'),
            'quan_huyen'              => $request->input('quan_huyen'),
            'phuong_xa'               => $request->input('phuong_xa'),
            'dia_chi_cu_the'          => $request->input('dia_chi_cu_the'),
            'la_dia_chi_mac_dinh'     => 0,
        ]);

        return redirect('/user/profile#tab-addresses')->with('success', 'Đã thêm địa chỉ.');
    }

    public function deleteAddress($id)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        // Set dia_chi_id to null in orders referencing this address to avoid foreign key constraint error
        \App\Models\Order::where('dia_chi_id', $id)->update(['dia_chi_id' => null]);

        Address::where('dia_chi_id', $id)->delete();

        return redirect('/user/profile#tab-addresses')->with('success', 'Đã xóa địa chỉ.');
    }

    /**
     * Hiển thị form chỉnh sửa địa chỉ
     */
    public function editAddress($id)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $userId = $this->getAuthUserId();
        $address = Address::where('dia_chi_id', $id)
                         ->where('nguoi_dung_id', $userId)
                         ->firstOrFail();

        return view('frontend.user.edit_address', compact('address'));
    }

    /**
     * Cập nhật địa chỉ
     */
    public function updateAddress(Request $request, $id)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:20',
            'tinh_thanh'    => 'required|string|max:255',
            'quan_huyen'    => 'required|string|max:255',
            'phuong_xa'     => 'required|string|max:255',
            'dia_chi_cu_the'=> 'required|string|max:255',
        ]);

        $userId = $this->getAuthUserId();
        $address = Address::where('dia_chi_id', $id)
                         ->where('nguoi_dung_id', $userId)
                         ->firstOrFail();

        $isDefault = $request->has('mac_dinh') ? 1 : 0;

        if ($isDefault) {
            // Unset default from other addresses
            Address::where('nguoi_dung_id', $userId)
                   ->where('dia_chi_id', '!=', $id)
                   ->update(['la_dia_chi_mac_dinh' => 0]);
        }

        $address->update([
            'ho_ten_nguoi_nhan'       => $request->input('ho_ten'),
            'so_dien_thoai_nguoi_nhan'=> $request->input('so_dien_thoai'),
            'tinh_thanh'              => $request->input('tinh_thanh'),
            'quan_huyen'              => $request->input('quan_huyen'),
            'phuong_xa'               => $request->input('phuong_xa'),
            'dia_chi_cu_the'          => $request->input('dia_chi_cu_the'),
            'la_dia_chi_mac_dinh'     => $isDefault,
        ]);

        return redirect('/user/profile#tab-addresses')->with('success', 'Đã cập nhật địa chỉ.');
    }

    /**
     * Toggle wishlist item (add or remove)
     * API: POST /user/wishlist/toggle
     */
    public function toggleWishlist(Request $request)
    {
        if (!Session::has('user')) {
            return response()->json(['error' => 'Bạn cần đăng nhập để thực hiện chức năng này.'], 401);
        }

        $userId    = $this->getAuthUserId();
        $productId = $request->input('product_id');

        if (!$productId) {
            return response()->json(['error' => 'Thiếu thông tin sản phẩm.'], 400);
        }

        $exists = Wishlist::where('nguoi_dung_id', $userId)
            ->where('san_pham_id', $productId)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json([
                'status' => 'removed',
                'message' => 'Đã xóa khỏi danh sách yêu thích!'
            ]);
        }

        Wishlist::create([
            'nguoi_dung_id' => $userId,
            'san_pham_id'   => $productId,
            'ngay_tao'      => now(),
        ]);

        return response()->json([
            'status' => 'added',
            'message' => 'Đã thêm vào danh sách yêu thích!'
        ]);
    }

    /**
     * Demo: tạo đơn hàng giả
     */
    public function createOrder()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $userId = $this->getAuthUserId();

        $order = Order::create([
            'nguoi_dung_id'            => $userId,
            'dia_chi_id'               => null,
            'tong_tien_hang'           => 100000,
            'phi_van_chuyen'           => 30000,
            'giam_gia'                 => 0,
            'tong_thanh_toan'          => 130000,
            'trang_thai_don_hang_id'   => 1,
            'trang_thai_thanh_toan_id' => 1,
            'ghi_chu'                  => 'Đơn hàng demo',
        ]);

        return redirect('/user/profile#tab-orders')->with('success', "Đã tạo đơn hàng demo #{$order->don_hang_id}");
    }

    /**
     * Hiển thị trang wishlist riêng biệt
     */
    public function wishlist()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $userId   = $this->getAuthUserId();
        $user     = User::find($userId);

        $wishlistProductIds = Wishlist::where('nguoi_dung_id', $userId)
            ->pluck('san_pham_id')
            ->toArray();
        $wishlist = Product::whereIn('san_pham_id', $wishlistProductIds)->get();

        return view('frontend.user.wishlist', [
            'title'     => 'Sản phẩm yêu thích',
            'user'      => $user,
            'wishlist'  => $wishlist,
            'wishlistProductIds' => $wishlistProductIds, // Pass wishlist IDs to show filled hearts
        ]);
    }

    /**
     * Xử lý gửi đánh giá sản phẩm
     * API: POST /user/review/submit
     */
    public function submitReview(Request $request)
    {
        if (!Session::has('user')) {
            return response()->json(['error' => 'Bạn cần đăng nhập để gửi đánh giá.'], 401);
        }

        $request->validate([
            'product_id' => 'required|integer',
            'rating'     => 'required|integer|min:1|max:5',
            'content'    => 'nullable|string|max:2000',
        ]);

        $userId = $this->getAuthUserId();
        if (!$userId) {
            return response()->json(['error' => 'Người dùng không hợp lệ.'], 401);
        }

        DB::table('danh_gia')->insert([
            'san_pham_id'  => $request->input('product_id'),
            'nguoi_dung_id'=> $userId,
            'so_sao'       => $request->input('rating'),
            'noi_dung'     => $request->input('content'),
            'trang_thai'   => 1,
            'ngay_danh_gia' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Đánh giá đã được gửi thành công.',
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $userId = $this->getAuthUserId();
        $user = User::find($userId);

        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/avatars');
            $image->move($destinationPath, $imageName);

            // Update user's avatar path in database
            $user->anh_dai_dien = 'uploads/avatars/' . $imageName;
            $user->save();
        }

        return redirect('/user/profile')->with('success', 'Đã cập nhật ảnh đại diện.');
    }
}
