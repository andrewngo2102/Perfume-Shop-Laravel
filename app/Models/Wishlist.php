<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $table = 'yeu_thich';

    // Bảng không có id auto increment
    protected $primaryKey = 'nguoi_dung_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nguoi_dung_id',
        'san_pham_id',
        'ngay_tao'
    ];

    /* ========== Relationships ========== */
    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }

    /* ========== Custom Methods ========== */
    public static function findByUser($userId)
    {
        return self::where('nguoi_dung_id', $userId)
            ->orderByDesc('ngay_tao')
            ->get();
    }
}
