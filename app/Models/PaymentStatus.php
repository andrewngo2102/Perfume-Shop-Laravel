<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    protected $table = 'trang_thai_thanh_toan';
    protected $primaryKey = 'trang_thai_thanh_toan_id';

    protected $fillable = [
        'ten_trang_thai_tt',
    ];

    public $timestamps = false;

    public function orders()
    {
        return $this->hasMany(Order::class, 'trang_thai_thanh_toan_id', 'trang_thai_thanh_toan_id');
    }
}
