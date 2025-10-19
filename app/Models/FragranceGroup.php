<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FragranceGroup extends Model
{
    protected $table = 'nhom_huong';
    protected $primaryKey = 'nhom_huong_id';

    protected $fillable = [
        'ten_nhom_huong',
        'mo_ta'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'san_pham_nhom_huong',   // tên bảng pivot
            'nhom_huong_id',         // khóa ngoại trỏ tới bảng hiện tại
            'san_pham_id'            // khóa ngoại trỏ tới bảng products
        );
    }
}
