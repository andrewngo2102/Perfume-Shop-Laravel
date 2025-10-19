<?php

namespace App\Models;

use App\Http\Middleware\Authenticate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'nguoi_dung';
    protected $primaryKey = 'nguoi_dung_id';

    public $timestamps = false;

    protected $fillable = [
        'ho_ten',
        'email',
        'so_dien_thoai',
        'mat_khau_hash',
        'gioi_tinh',
        'ngay_sinh',
        'anh_dai_dien',
        'trang_thai',
        'ngay_tao',
        'ngay_cap_nhat'
    ];

    /* ========== Relationships ========== */

    public function addresses()
    {
        return $this->hasMany(Address::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'nguoi_dung_vai_tro',   // bảng pivot
            'nguoi_dung_id',        // khóa ngoại tới User
            'vai_tro_id'            // khóa ngoại tới Role
        );
    }

    /* ========== Custom Methods ========== */

    public static function findByEmail(string $email): ?self
    {
        return self::where('email', $email)->first();
    }

    public static function createUser(array $data): self
    {
        if (isset($data['mat_khau_hash'])) {
            $data['mat_khau_hash'] = Hash::make($data['mat_khau_hash']);
        }
        return self::create($data);
    }

    public static function updateUser(int $id, array $data): bool
    {
        $user = self::find($id);
        if (!$user) {
            return false;
        }

        if (isset($data['mat_khau_hash'])) {
            $data['mat_khau_hash'] = Hash::make($data['mat_khau_hash']);
        }

        return $user->update($data);
    }

    public static function deleteUser(int $id): bool
    {
        $user = self::find($id);
        return $user ? (bool) $user->delete() : false;
    }
}
