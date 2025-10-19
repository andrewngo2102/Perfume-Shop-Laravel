<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionProduct extends Model
{
    protected $table = 'chien_dich_san_pham';

    // Pivot table không có khóa chính
    protected $primaryKey = null;
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'chien_dich_id',
        'san_pham_id'
    ];

    /* ========== Relationships ========== */

    public function promotion()
    {
        return $this->belongsTo(Promotion::class, 'chien_dich_id', 'chien_dich_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }
}
