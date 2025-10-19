<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'chien_dich_khuyen_mai';
    protected $primaryKey = 'chien_dich_id';

    protected $fillable = [
        'ten_chien_dich',
        'mo_ta',
        'phan_tram_giam',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
        'ngay_tao',
        'ngay_cap_nhat'
    ];

    // Mapping lại timestamps cho đúng
    const CREATED_AT = 'ngay_tao';
    const UPDATED_AT = 'ngay_cap_nhat';

    public $timestamps = true;

    /* ========== Relationships ========== */

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'chien_dich_san_pham',
            'chien_dich_id',
            'san_pham_id'
        );
    }
}
