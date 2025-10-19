<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'chi_tiet_gio_hang';
    protected $primaryKey = 'id'; // sửa lại nếu khóa chính tên khác

    protected $fillable = [
        'cart_id',
        'bien_the_id',
        'so_luong',
        'ngay_tao',
        'ngay_cap_nhat'
    ];

    public $timestamps = false; // vì bạn đã có cột ngày_tao, ngay_cap_nhat

    /**
     * Quan hệ: CartItem thuộc về 1 giỏ hàng
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    /**
     * Quan hệ: CartItem thuộc về 1 ProductVariant
     */
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'bien_the_id', 'bien_the_id');
    }

    /**
     * Lấy tất cả item theo cart_id
     */
    public static function getItemsByCartId(int $cartId)
    {
        return self::where('cart_id', $cartId)->get();
    }

    /**
     * Lấy 1 item theo cart_id + variant_id
     */
    public static function getItem(int $cartId, int $variantId)
    {
        return self::where('cart_id', $cartId)
            ->where('bien_the_id', $variantId)
            ->first();
    }

    /**
     * Thêm item mới
     */
    public static function addItem(int $cartId, int $variantId, int $quantity)
    {
        return self::create([
            'cart_id'     => $cartId,
            'bien_the_id' => $variantId,
            'so_luong'    => $quantity,
            'ngay_tao'    => now(),
            'ngay_cap_nhat' => now(),
        ]);
    }

    /**
     * Cập nhật số lượng item
     */
    public static function updateItem(int $id, int $quantity)
    {
        return self::where('id', $id)
            ->update([
                'so_luong' => $quantity,
                'ngay_cap_nhat' => now()
            ]);
    }

    /**
     * Xóa 1 item
     */
    public static function deleteItem(int $id)
    {
        return self::where('id', $id)->delete();
    }

    /**
     * Xóa tất cả item theo cart_id
     */
    public static function deleteItemsByCartId(int $cartId)
    {
        return self::where('cart_id', $cartId)->delete();
    }
}
