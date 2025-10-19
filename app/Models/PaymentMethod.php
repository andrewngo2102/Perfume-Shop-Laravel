<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $table = 'phuong_thuc_thanh_toan';
    protected $primaryKey = 'phuong_thuc_thanh_toan_id';

    protected $fillable = [
        'ten_phuong_thuc',
        'mo_ta',
        'trang_thai'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function orders()
    {
        return $this->hasMany(Order::class, 'phuong_thuc_thanh_toan_id', 'phuong_thuc_thanh_toan_id');
    }
}
