<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'vai_tro';
    protected $primaryKey = 'vai_tro_id';

    protected $fillable = [
        'ten_vai_tro'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'nguoi_dung_vai_tro',   // tên bảng pivot
            'vai_tro_id',           
            'nguoi_dung_id'      
        );
    }
}
