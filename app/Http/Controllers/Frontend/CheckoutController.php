<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\ShippingMethod;
use App\Models\PaymentMethod;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    /**
     * Hiển thị trang Checkout
     */
    public function index()
    {
        // Fetch cart data from DB if user is authenticated (matching CartController logic)
        $userId = $this->getAuthUserId();
        $cartData = [];
        if ($userId) {
            $cart = Cart::with('items.variant.product.images')->where('nguoi_dung_id', $userId)->first();
            if ($cart) {
                $cartItems = [];
                $totalCount = 0;
                $subtotal = 0;

                foreach ($cart->items as $item) {
                    if (!$item->variant || !$item->variant->product) continue;

                    $variant = $item->variant;
                    $product = $variant->product;
                    $price = (float)($variant->gia_khuyen_mai ?? $variant->gia);

                    // Get main image
                    $mainImage = \App\Models\ProductImage::getMainImageByProductId($product->san_pham_id);
                    if (!$mainImage) {
                        $mainImage = \App\Models\ProductImage::where('san_pham_id', $product->san_pham_id)->first();
                    }
                    $imageUrl = $mainImage ? url(str_starts_with($mainImage->duong_dan_anh, 'uploads/') ? $mainImage->duong_dan_anh : 'uploads/products/' . $mainImage->duong_dan_anh) : 'https://placehold.co/100x100';

                    $cartItems[] = [
                        'variant_id' => $item->bien_the_id,
                        'product_id' => $product->san_pham_id,
                        'name'       => $product->ten_san_pham,
                        'capacity'   => $variant->dung_tich,
                        'price'      => $price,
                        'quantity'   => $item->so_luong,
                        'image'      => $imageUrl,
                        'url'        => url('product/' . $product->duong_dan),
                        'total_price'=> $item->so_luong * $price,
                    ];
                    $totalCount += $item->so_luong;
                    $subtotal += $item->so_luong * $price;
                }

                $coupon = Session::get('cart_coupon');
                $discount = 0;
                if ($coupon && $subtotal >= ($coupon->dieu_kien_ap_dung ?? 0)) {
                    if (in_array($coupon->loai_giam_gia, ['percentage', 'phan_tram'])) {
                        $discount = $subtotal * ($coupon->gia_tri_giam / 100);
                    } else {
                        $discount = $coupon->gia_tri_giam;
                    }
                } else {
                    Session::forget('cart_coupon');
                    $coupon = null;
                }

                $grandTotal = max($subtotal - $discount, 0);

                $couponData = null;
                if ($coupon) {
                    $couponData = [
                        'ma_giam_gia_id'   => $coupon->ma_giam_gia_id,
                        'ma_code'          => $coupon->ma_code, // thêm dòng này
                        'loai_giam_gia'    => $coupon->loai_giam_gia,
                        'gia_tri_giam'     => $coupon->gia_tri_giam,
                        'dieu_kien_ap_dung'=> $coupon->dieu_kien_ap_dung,
                    ];

                }

                $cartData = [
                    'items'      => $cartItems,
                    'count'      => $totalCount,
                    'subtotal'   => $subtotal,
                    'discount'   => $discount,
                    'grandTotal' => $grandTotal,
                    'coupon'     => $couponData
                ];
            }
        }

        // Fallback to session cart for guests (if implemented)
        if (empty($cartData['items'])) {
            $sessionCart = Session::get('cart', []);
            if (!empty($sessionCart)) {
                $cartData = [
                    'items' => $sessionCart,
                    'count' => count($sessionCart),
                    'subtotal' => array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $sessionCart)),
                    // Add other calculations as needed
                ];
            }
        }

        if (empty($cartData['items'])) {
            return redirect('/cart')->withErrors(['error' => 'Giỏ hàng của bạn đang trống.']);
        }

        $totals = [
            'subtotal' => $cartData['subtotal'],
            'discount' => $cartData['discount'],
            'grandTotal' => $cartData['grandTotal'],
        ];

        $addresses = [];
        if ($userId) {
            $addresses = Address::where('nguoi_dung_id', $userId)->get();
        }

        $shippingMethods = ShippingMethod::all();
        $defaultShippingFee = $shippingMethods->first()?->phi_van_chuyen ?? 0;
        $paymentMethods  = PaymentMethod::all();

        return view('frontend.checkout.index', [
            'title'           => 'Thanh toán',
            'cart'            => $cartData,
            'coupon'          => $couponData,
            'totals'          => $totals,
            'addresses'       => $addresses,
            'shippingMethods' => $shippingMethods,
            'defaultShippingFee' => $defaultShippingFee,
            'paymentMethods'  => $paymentMethods,
        ]);
    }

    /**
     * Helper: Get authenticated user ID (copied from CartController for consistency)
     */
    private function getAuthUserId()
    {
        if (!Session::has('user')) {
            return null;
        }
        $user = Session::get('user');

        if (is_object($user)) {
            if (method_exists($user, 'getKey')) {
                return $user->getKey();
            }
            return $user->nguoi_dung_id ?? $user->id ?? null;
        }

        if (is_array($user)) {
            return $user['id'] ?? $user['nguoi_dung_id'] ?? null;
        }

        return null;
    }

    /**
     * Đặt hàng
     */
    public function placeOrder(Request $request)
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return redirect('/login')->withErrors(['error' => 'Vui lòng đăng nhập để đặt hàng.']);
        }

        // Fetch cart from DB
        $cart = Cart::with('items.variant')->where('nguoi_dung_id', $userId)->first();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect('/cart')->withErrors(['error' => 'Giỏ hàng của bạn đang trống.']);
        }

        $coupon = Session::get('cart_coupon');

        $request->validate([
            'payment_method'  => 'required|integer',
            'shipping_method' => 'required|integer',
        ]);

        $addressId = $request->input('address_id');
        $hoTen     = $request->input('ho_ten');
        $sdt       = $request->input('so_dien_thoai');
        $tinhThanh = $request->input('tinh_thanh');
        $quanHuyen = $request->input('quan_huyen');
        $phuongXa  = $request->input('phuong_xa');
        $diaChiCuThe = $request->input('dia_chi_cu_the');
        $ghiChu    = $request->input('ghi_chu');
        $payment   = $request->input('payment_method');
        $shipping  = $request->input('shipping_method');

        $shippingFee = 0;
        $shippingData = ShippingMethod::find($shipping);
        if ($shippingData) {
            $shippingFee = $shippingData->phi_van_chuyen;
        }

        if (empty($addressId)) {
            if (empty($hoTen) || empty($sdt) || empty($tinhThanh) || empty($quanHuyen) || empty($phuongXa) || empty($diaChiCuThe)) {
                return redirect('/checkout')->withErrors(['error' => 'Vui lòng nhập đầy đủ thông tin giao hàng.']);
            }

            $newAddress = Address::create([
                'nguoi_dung_id' => $userId,
                'ho_ten_nguoi_nhan' => $hoTen,
                'so_dien_thoai_nguoi_nhan' => $sdt,
                'tinh_thanh' => $tinhThanh,
                'quan_huyen' => $quanHuyen,
                'phuong_xa' => $phuongXa,
                'dia_chi_cu_the' => $diaChiCuThe,
            ]);
            $addressId = $newAddress->dia_chi_id;
        }

        // Validate stock
        foreach ($cart->items as $item) {
            if ($item->so_luong > $item->variant->so_luong_ton) {
                return redirect('/cart')->withErrors(['error' => "Sản phẩm {$item->variant->product->ten_san_pham} không đủ số lượng tồn kho."]);
            }
        }

        $subtotal = $cart->items->sum(fn($item) => $item->so_luong * ($item->variant->gia_khuyen_mai ?? $item->variant->gia));
        $discount = 0;
        if ($coupon && $subtotal >= ($coupon->dieu_kien_ap_dung ?? 0)) {
            if (in_array($coupon->loai_giam_gia, ['percentage', 'phan_tram'])) {
                $discount = $subtotal * ($coupon->gia_tri_giam / 100);
            } else {
                $discount = $coupon->gia_tri_giam;
            }
        }
        $grandTotal = max($subtotal - $discount, 0) + $shippingFee;

        $order = Order::create([
            'nguoi_dung_id'             => $userId,
            'dia_chi_id'                => $addressId,
            'tong_tien_hang'            => $subtotal,
            'phi_van_chuyen'            => $shippingFee,
            'giam_gia'                  => $discount,
            'tong_thanh_toan'           => $grandTotal,
            'ma_giam_gia_id'            => $coupon ? $coupon->ma_giam_gia_id : null,
            'trang_thai_don_hang_id'    => 1,
            'trang_thai_thanh_toan_id'  => 1,
            'phuong_thuc_thanh_toan_id' => $payment,
            'phuong_thuc_van_chuyen_id' => $shipping,
            'ghi_chu'                   => $ghiChu,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'don_hang_id' => $order->don_hang_id,
                'bien_the_id' => $item->bien_the_id,
                'so_luong'    => $item->so_luong,
                'don_gia'     => $item->variant->gia_khuyen_mai ?? $item->variant->gia,
            ]);

            $item->variant->decrement('so_luong_ton', $item->so_luong);
        }

        if ($coupon) {
            Coupon::where('ma_giam_gia_id', $coupon->ma_giam_gia_id)->decrement('so_luong_phat_hanh');
        }

        Session::forget('cart_coupon');
        CartItem::where('cart_id', $cart->cart_id)->delete();

        return redirect('/thank-you?order_id=' . $order->don_hang_id)
            ->with('success', "Đặt hàng thành công! Mã đơn hàng: #{$order->don_hang_id}");
    }

    /**
     * Trang cảm ơn
     */
    public function thankYou(Request $request, $id = null)
    {
        $orderId = $id ?? $request->query('order_id');
        $order   = null;

        if ($orderId) {
            $order = Order::with(['address', 'items.variant.product.images', 'user', 'status'])->find($orderId);
        }

        return view('frontend.checkout.thank_you', [
            'title' => 'Cảm ơn bạn đã đặt hàng',
            'order' => $order,
        ]);
    }

    // Removed calculateTotals as it's now inline in index() and placeOrder()

    /**
     * AJAX: lấy địa chỉ
     */
    public function getAddress(Request $request)
    {
        $addressId = $request->input('address_id');
        if (!$addressId) {
            return response()->json(['status' => 'error', 'message' => 'Thiếu ID địa chỉ']);
        }

        $address = Address::find($addressId);
        if ($address) {
            return response()->json(['status' => 'success', 'data' => $address]);
        }
        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy địa chỉ']);
    }

    /**
     * AJAX: lấy phí ship
     */
    public function getShippingFee(Request $request)
    {
        $shippingId = $request->input('shipping_id');
        if (!$shippingId) {
            return response()->json(['status' => 'error', 'message' => 'Thiếu ID vận chuyển']);
        }

        $shipping = ShippingMethod::find($shippingId);
        if ($shipping) {
            return response()->json([
                'status' => 'success',
                'fee'    => $shipping->phi_van_chuyen,
                'name'   => $shipping->ten_phuong_thuc_vc,
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy phương thức vận chuyển']);
    }
}
