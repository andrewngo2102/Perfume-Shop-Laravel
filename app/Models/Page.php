<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'trang_noi_dung';
    protected $primaryKey = 'trang_id';

    protected $fillable = [
        'tieu_de',
        'noi_dung',
        'duong_dan',
        'trang_thai',
        'ngay_cap_nhat'
    ];

    // Nếu bảng chỉ có cột "ngay_cap_nhat" mà không có created_at
    const CREATED_AT = null;
    const UPDATED_AT = 'ngay_cap_nhat';

    public $timestamps = true;
}
