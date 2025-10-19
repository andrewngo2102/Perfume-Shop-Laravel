<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banner';
    protected $primaryKey = 'banner_id';

    protected $fillable = [
        'tieu_de',
        'hinh_anh',
        'duong_dan',
        'vi_tri',
        'thu_tu',
        'trang_thai'
    ];

    public $timestamps = false;

    /**
     * Lấy danh sách banner đang hoạt động (trang_thai = 1)
     */
    public static function getActive()
    {
        return self::where('trang_thai', 1)
            ->orderBy('thu_tu', 'asc')
            ->get();
    }
}
