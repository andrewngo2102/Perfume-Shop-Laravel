<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Models\Cart;
use App\Models\CartItem;

class CartCountController extends Controller
{
    /**
     * API: Trả về số lượng sản phẩm trong giỏ
     */
    public function getCount()
    {
        $count  = 0;
        
        // Sửa lại cách lấy user id cho an toàn
        $user = Session::get('user');
        $userId = null;
        if (is_object($user)) {
            $userId = $user->nguoi_dung_id ?? $user->id ?? null;
        } elseif (is_array($user)) {
            $userId = $user['nguoi_dung_id'] ?? $user['id'] ?? null;
        }

        if ($userId) {
            // Nếu user đã đăng nhập → đếm từ DB
            $cart = Cart::where('nguoi_dung_id', $userId)->first();
            if ($cart) {
                $count = CartItem::where('cart_id', $cart->cart_id)->sum('so_luong');
            }
        } else {
            // Logic cho khách chưa đăng nhập (nếu có)
            // $cartItems = Session::get('cart', []);
            // $count = array_sum(array_column($cartItems, 'quantity'));
        }

        return response()->json(['count' => (int) $count]);
    }
}
