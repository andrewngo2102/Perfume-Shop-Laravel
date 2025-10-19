<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'hinh_anh_san_pham';
    protected $primaryKey = 'hinh_anh_id';

    protected $fillable = [
        'san_pham_id',
        'duong_dan_anh',
        'la_anh_dai_dien'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy ảnh đại diện chính của 1 sản phẩm
     */
    public static function getMainImageByProductId($productId)
    {
        return self::where('san_pham_id', $productId)
            ->where('la_anh_dai_dien', 1)
            ->first();
    }
}
