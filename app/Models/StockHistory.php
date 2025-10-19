<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $table = 'lich_su_kho';
    protected $primaryKey = 'lich_su_id';

    protected $fillable = [
        'bien_the_id',
        'so_luong_thay_doi',
        'ly_do',
        'ngay_thay_doi'
    ];

    // Map lại cột thời gian
    const CREATED_AT = 'ngay_thay_doi';
    const UPDATED_AT = null;

    public $timestamps = true;

    /* ========== Relationships ========== */

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'bien_the_id', 'bien_the_id');
    }
}
