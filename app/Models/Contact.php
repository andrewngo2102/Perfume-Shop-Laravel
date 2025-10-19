<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'lien_he';
    protected $primaryKey = 'lien_he_id';

    protected $fillable = [
        'ho_ten',
        'email',
        'so_dien_thoai',
        'noi_dung',
        'trang_thai',
        'ngay_gui'
    ];

    // Nếu chỉ có cột "ngay_gui" (không có updated_at)
    const CREATED_AT = 'ngay_gui';
    const UPDATED_AT = null;

    public $timestamps = true; // bật timestamps nhưng dùng field custom
}
