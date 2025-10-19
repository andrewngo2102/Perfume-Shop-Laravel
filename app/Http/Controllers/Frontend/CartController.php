<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator; // Thêm Validator
use Illuminate\Support\Facades\DB; // Thêm DB Facade để dùng transaction

class CartController extends Controller
{
    /**
     * Helper: Lấy ID người dùng đang đăng nhập một cách an toàn
     * Sửa lỗi không lấy được ID nếu session lưu user dưới dạng object.
     */
    private function getAuthUserId()
    {
        if (!Session::has('user')) {
            return null;
        }
        $user = Session::get('user');

        // Nếu $user là object (Eloquent Model hoặc stdClass)
        if (is_object($user)) {
            // Ưu tiên dùng method getKey() nếu là Eloquent Model
            if (method_exists($user, 'getKey')) {
                return $user->getKey();
            }
            // Fallback cho stdClass hoặc object thường
            return $user->nguoi_dung_id ?? $user->id ?? null;
        }

        // Nếu $user là mảng - FIXED: Check 'id' first since AuthController stores it as 'id'
        if (is_array($user)) {
            return $user['id'] ?? $user['nguoi_dung_id'] ?? null;
        }

        return null;
    }

    /**
     * Hiển thị trang giỏ hàng
     */
    public function index()
    {
        $cart = $this->getCartData();
        return view('frontend.cart.index', [
            'pageTitle' => '',
            'cart'      => $cart
        ]);
    }

    /**
     * API: Trả về dữ liệu giỏ hàng
     */
    public function data()
    {
        return response()->json($this->getCartData());
    }

    /**
     * Thêm sản phẩm vào giỏ
     */
    public function add(Request $request)
    {
        // Sử dụng helper function để lấy user ID
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.'], 401);
        }

        // Cải thiện validation
        $validator = Validator::make($request->all(), [
            'bien_the_id' => 'required|integer|exists:bien_the_san_pham,bien_the_id',
            'so_luong'    => 'required|integer|min:1',
        ], [
            'bien_the_id.required' => 'Thiếu ID sản phẩm.',
            'bien_the_id.exists'   => 'Sản phẩm không tồn tại.',
            'so_luong.required'    => 'Vui lòng nhập số lượng.',
            'so_luong.min'         => 'Số lượng phải lớn hơn 0.',
        ]);


        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $variantId = $request->input('bien_the_id');
        $quantity  = (int) $request->input('so_luong');

        $variant = ProductVariant::find($variantId);

        // Dùng transaction để đảm bảo toàn vẹn dữ liệu
        try {
            DB::beginTransaction();

            $cart = Cart::firstOrCreate(['nguoi_dung_id' => $userId]);

            $cartItem = CartItem::where('cart_id', $cart->cart_id)
                ->where('bien_the_id', $variantId)
                ->first();

            $newQty = $cartItem ? $cartItem->so_luong + $quantity : $quantity;

            if ($newQty > $variant->so_luong_ton) {
                return response()->json(['success' => false, 'message' => 'Số lượng tồn kho không đủ. Chỉ còn ' . $variant->so_luong_ton . ' sản phẩm.'], 400);
            }

            if ($cartItem) {
                $cartItem->update(['so_luong' => $newQty]);
            } else {
                CartItem::create([
                    'cart_id'     => $cart->cart_id,
                    'bien_the_id' => $variantId,
                    'so_luong'    => $quantity
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // Ghi log lỗi ở đây nếu cần
            // Log::error('Add to cart failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Đã có lỗi xảy ra, không thể thêm sản phẩm.'], 500);
        }

        // Không cần cập nhật session thủ công vì getCartData sẽ đọc lại từ DB
        // Session::put('cart', $this->loadCartSession($userId));

        return response()->json([
            'success' => true,
            'message' => 'Đã thêm sản phẩm vào giỏ hàng!',
            'cart'    => $this->getCartData()
        ]);
    }

    /**
     * Cập nhật số lượng sản phẩm
     */
    public function update(Request $request)
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $items  = $request->input('items', []);

        $cart = Cart::where('nguoi_dung_id', $userId)->first();
        if (!$cart) {
             return response()->json(['success' => true, 'message' => 'Giỏ hàng trống.', 'cart' => $this->getCartData()]);
        }

        foreach ($items as $variantId => $quantity) {
            $quantity = (int) $quantity;
            $variant  = ProductVariant::find($variantId);
            if (!$variant) continue;

            $cartItem = CartItem::where('cart_id', $cart->cart_id)
                ->where('bien_the_id', $variantId)
                ->first();

            if ($cartItem) {
                if ($quantity > 0 && $quantity <= $variant->so_luong_ton) {
                    $cartItem->update(['so_luong' => $quantity]);
                } else {
                    $cartItem->delete();
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Giỏ hàng đã được cập nhật.',
            'cart'    => $this->getCartData()
        ]);
    }

    /**
     * Xóa sản phẩm khỏi giỏ
     */
    public function remove(Request $request)
    {
        $userId = $this->getAuthUserId();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $variantId = $request->input('variant_id');
        $cart = Cart::where('nguoi_dung_id', $userId)->first();
        if ($cart) {
            CartItem::where('cart_id', $cart->cart_id)
                ->where('bien_the_id', $variantId)
                ->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.',
            'cart'    => $this->getCartData()
        ]);
    }


    /**
     * Áp dụng mã giảm giá
     */
    public function applyCoupon(Request $request)
    {
        $code = trim($request->input('coupon_code'));

        // Tìm mã trong DB
        $coupon = Coupon::findByCode($code);

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá không tồn tại.'
            ]);
        }

        // Kiểm tra còn hiệu lực không
        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá đã hết hạn hoặc hết lượt sử dụng.'
            ]);
        }

        // Kiểm tra điều kiện áp dụng (ví dụ tổng giỏ hàng tối thiểu)
        $cart = $this->getCartData();
        if ($cart['subtotal'] < ($coupon->dieu_kien_ap_dung ?? 0)) {
            return response()->json([
                'success' => false,
                'message' => "Mã này chỉ áp dụng cho đơn hàng từ " 
                            . number_format($coupon->dieu_kien_ap_dung) . "đ."
            ]);
        }

        // Lưu coupon vào session
        Session::put('cart_coupon', $coupon);

        return response()->json([
            'success' => true,
            'message' => 'Áp dụng mã giảm giá thành công!',
            'cart'    => $this->getCartData()
        ]);
    }


    /**
     * Xóa mã giảm giá
     */
    public function removeCoupon()
    {
        Session::forget('cart_coupon');
        return response()->json([
            'success' => true,
            'message' => 'Đã xóa mã giảm giá.',
            'cart'    => $this->getCartData()
        ]);
    }

    /**
     * Helper: Tính toán dữ liệu giỏ hàng
     */
    private function getCartData(): array
    {
        $userId    = $this->getAuthUserId();
        $cartItems = [];
        $totalCount = 0;
        $subtotal   = 0;

        if ($userId) {
            $cart = Cart::with('items.variant.product.images')->where('nguoi_dung_id', $userId)->first();
            if ($cart) {
                 foreach ($cart->items as $item) {
                    if (!$item->variant || !$item->variant->product) continue;

                    $variant = $item->variant;
                    $product = $variant->product;
                    $price = (float)($variant->gia_khuyen_mai ?? $variant->gia);

                    // Get main image using ProductImage model
                    $mainImage = \App\Models\ProductImage::getMainImageByProductId($product->san_pham_id);
                    if (!$mainImage) {
                        // Fallback: get first image if no main image set
                        $mainImage = \App\Models\ProductImage::where('san_pham_id', $product->san_pham_id)->first();
                    }
                    if ($mainImage) {
                        $imagePath = $mainImage->duong_dan_anh;
                        if (str_starts_with($imagePath, 'uploads/products/')) {
                            $imageUrl = url($imagePath);
                        } else {
                            $imageUrl = url('uploads/products/' . $imagePath);
                        }
                    } else {
                        $imageUrl = 'https://placehold.co/100x100';
                    }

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
            }
        }
        // Logic cho giỏ hàng của khách (không đăng nhập) có thể thêm ở đây nếu cần
        // else { ... }

        $coupon   = Session::get('cart_coupon');
        $discount = 0;
        if ($coupon && $subtotal >= ($coupon->dieu_kien_ap_dung ?? 0)) {
            if (in_array($coupon->loai_giam_gia, ['percentage', 'phan_tram'])) {
                $discount = $subtotal * ($coupon->gia_tri_giam / 100);
            } else { // fixed, shipping
                $discount = $coupon->gia_tri_giam;
            }
        } else {
            Session::forget('cart_coupon');
            $coupon = null;
        }

        $grandTotal = max($subtotal - $discount, 0);

        // Convert coupon model to array with needed properties for JSON response
        $couponData = null;
        if ($coupon) {
            $couponData = [
                'ma_giam_gia' => $coupon->ma_giam_gia,
                'loai_giam_gia' => $coupon->loai_giam_gia,
                'gia_tri_giam' => $coupon->gia_tri_giam,
                'dieu_kien_ap_dung' => $coupon->dieu_kien_ap_dung,
            ];
        }

        return [
            'items'      => $cartItems,
            'count'      => $totalCount,
            'subtotal'   => $subtotal,
            'discount'   => $discount,
            'grandTotal' => $grandTotal,
            'coupon'     => $couponData
        ];
    }
}
