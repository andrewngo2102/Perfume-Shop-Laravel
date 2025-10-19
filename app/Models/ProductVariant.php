<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'bien_the_san_pham';
    protected $primaryKey = 'bien_the_id';

    protected $fillable = [
        'san_pham_id',
        'dung_tich',
        'ma_sku',
        'gia',
        'gia_khuyen_mai',
        'so_luong_ton',
        'ma_vach'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class, 'bien_the_id', 'bien_the_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'bien_the_id', 'bien_the_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy tất cả biến thể theo product_id
     */
    public static function findByProductId($productId)
    {
        return self::where('san_pham_id', $productId)->get();
    }
}
