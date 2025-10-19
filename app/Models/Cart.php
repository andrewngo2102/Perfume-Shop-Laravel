<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'gio_hang';
    protected $primaryKey = 'cart_id'; // sửa từ 'id' thành 'cart_id' để khớp với migration

    protected $fillable = [
        'nguoi_dung_id',
        'ngay_tao',
        'ngay_cap_nhat'
    ];

    public $timestamps = false; // vì bạn đang tự quản lý ngày_tao, ngay_cap_nhat

    /**
     * Lấy giỏ hàng theo user_id
     */
    public static function getCartByUserId(int $userId)
    {
        return self::where('nguoi_dung_id', $userId)->first();
    }

    /**
     * Tạo giỏ hàng mới cho user
     */
    public static function createCart(int $userId)
    {
        $cart = self::create([
            'nguoi_dung_id' => $userId,
            'ngay_tao'      => now(),
            'ngay_cap_nhat' => now(),
        ]);

        return $cart->getKey(); // trả về id vừa tạo
    }

    /**
     * Quan hệ với User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    /**
     * Quan hệ với CartItem
     */
    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id', 'cart_id');
    }
}
