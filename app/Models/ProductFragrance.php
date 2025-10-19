<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFragrance extends Model
{
    protected $table = 'san_pham_nhom_huong';

    // Bảng pivot không có primary key riêng
    protected $primaryKey = null;
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'san_pham_id',
        'nhom_huong_id'
    ];

    /* ========== Relationships ========== */

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }

    public function fragranceGroup()
    {
        return $this->belongsTo(FragranceGroup::class, 'nhom_huong_id', 'nhom_huong_id');
    }
}
