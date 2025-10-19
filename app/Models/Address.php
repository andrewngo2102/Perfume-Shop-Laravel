<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'so_dia_chi';
    protected $primaryKey = 'dia_chi_id';

    protected $fillable = [
        'nguoi_dung_id',
        'ho_ten_nguoi_nhan',
        'so_dien_thoai_nguoi_nhan',
        'tinh_thanh',
        'quan_huyen',
        'phuong_xa',
        'dia_chi_cu_the',
        'la_dia_chi_mac_dinh'
    ];

    public $timestamps = false;

    // Quan hệ với bảng User
    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    // Hàm lấy danh sách địa chỉ theo user_id
    public static function findByUser($userId)
    {
        return self::where('nguoi_dung_id', $userId)->get();
    }
}
