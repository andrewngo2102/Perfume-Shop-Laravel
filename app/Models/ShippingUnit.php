<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingUnit extends Model
{
    use HasFactory;

    protected $table = 'don_vi_van_chuyen'; // Assuming this is the table name for shipping units

    protected $primaryKey = 'don_vi_van_chuyen_id'; // Assuming this is the primary key column

    public $timestamps = false; // Set to true if the table has created_at and updated_at columns

    protected $fillable = [
        'ten_dvvc', // Assuming this is the name column for the shipping unit
        // Add other fillable columns as needed
    ];
}
