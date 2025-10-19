<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'trang_thai_don_hang';
    protected $primaryKey = 'trang_thai_don_hang_id';

    protected $fillable = [
        'ten_trang_thai',
    ];

    public $timestamps = false;

    public function orders()
    {
        return $this->hasMany(Order::class, 'trang_thai_don_hang_id', 'trang_thai_don_hang_id');
    }
}
