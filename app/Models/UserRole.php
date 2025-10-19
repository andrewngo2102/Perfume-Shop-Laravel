<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'nguoi_dung_vai_tro';

    // Pivot không có khóa chính riêng
    protected $primaryKey = null;
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'nguoi_dung_id',
        'vai_tro_id'
    ];

    /* ========== Relationships ========== */

    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'vai_tro_id', 'vai_tro_id');
    }
}
