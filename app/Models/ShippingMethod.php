<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $table = 'phuong_thuc_van_chuyen';
    protected $primaryKey = 'phuong_thuc_van_chuyen_id';

    protected $fillable = [
        'ten_phuong_thuc',
        'mo_ta',
        'phi_van_chuyen',
        'thoi_gian_du_kien',
        'trang_thai'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function orders()
    {
        return $this->hasMany(Order::class, 'phuong_thuc_van_chuyen_id', 'phuong_thuc_van_chuyen_id');
    }
}
