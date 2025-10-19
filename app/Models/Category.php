<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'danh_muc';
    protected $primaryKey = 'danh_muc_id';

    protected $fillable = [
        'ten_danh_muc',
        'duong_dan',
        'danh_muc_cha_id',
        'mo_ta',
        'meta_title',
        'meta_description'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    // Danh mục cha
    public function parentCategory()
    {
        return $this->belongsTo(self::class, 'danh_muc_cha_id', 'danh_muc_id');
    }

    // Danh mục con
    public function subCategories()
    {
        return $this->hasMany(self::class, 'danh_muc_cha_id', 'danh_muc_id');
    }

    // Sản phẩm thuộc danh mục
    public function products()
    {
        return $this->hasMany(Product::class, 'danh_muc_id', 'danh_muc_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy top danh mục cha (không có danh_muc_cha_id)
     */
    public static function getTopCategories($limit = 6)
    {
        return self::whereNull('danh_muc_cha_id')
            ->limit($limit)
            ->get();
    }
}
