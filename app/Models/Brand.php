<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'thuong_hieu';
    protected $primaryKey = 'thuong_hieu_id';

    protected $fillable = [
        'ten_thuong_hieu',
        'quoc_gia',
        'mo_ta',
        'logo'
    ];

    public $timestamps = false;

    /**
     * Tìm kiếm thương hiệu theo tên
     */
    public static function search($keyword)
    {
        return self::where('ten_thuong_hieu', 'LIKE', '%' . $keyword . '%')->get();
    }

    /**
     * Lấy danh sách thương hiệu nổi bật (random)
     */
    public static function getFeatured($limit = 6)
    {
        return self::inRandomOrder()
            ->limit($limit)
            ->get();
    }
}
