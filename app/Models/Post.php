<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'bai_viet';
    protected $primaryKey = 'bai_viet_id';

    protected $fillable = [
        'tieu_de',
        'noi_dung',
        'hinh_anh',
        'tac_gia',
        'trang_thai',
        'meta_title',
        'meta_description',
        'ngay_dang'
    ];

    // Bảng có cột "ngay_dang" thay cho created_at
    const CREATED_AT = 'ngay_dang';
    const UPDATED_AT = null;

    public $timestamps = true;

    /* ========== Relationships ========== */

    public function comments()
    {
        return $this->hasMany(Comment::class, 'bai_viet_id', 'bai_viet_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy bài viết mới nhất (active)
     */
    public static function getLatest($limit = 3)
    {
        return self::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->limit($limit)
            ->get();
    }

    /**
     * Lấy tất cả bài viết active
     */
    public static function allActive()
    {
        return self::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->get();
    }
}
