<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'chi_tiet_don_hang';
    protected $primaryKey = 'chi_tiet_id';

    protected $fillable = [
        'don_hang_id',
        'bien_the_id',
        'so_luong',
        'don_gia'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function order()
    {
        return $this->belongsTo(Order::class, 'don_hang_id', 'don_hang_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'bien_the_id', 'bien_the_id');
    }

    public function product()
    {
        // Thông qua ProductVariant → Product
        return $this->hasOneThrough(
            Product::class,
            ProductVariant::class,
            'san_pham_id',   // Foreign key trong ProductVariant trỏ đến Product
            'san_pham_id',   // Primary key của Product
            'bien_the_id',   // Local key ở OrderItem
            'san_pham_id'    // Local key ở ProductVariant
        );
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy tất cả item theo order_id (eager load quan hệ)
     */
    public static function getItemsByOrderId($orderId)
    {
        return self::with(['variant', 'product'])
            ->where('don_hang_id', $orderId)
            ->get();
    }
}
