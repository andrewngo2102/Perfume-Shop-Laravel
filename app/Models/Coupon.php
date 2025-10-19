<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $table = 'ma_giam_gia';
    protected $primaryKey = 'ma_giam_gia_id';

    protected $fillable = [
        'ma_code',
        'mo_ta',
        'loai_giam_gia',      // đúng theo DB
        'gia_tri_giam',       // đúng theo DB
        'dieu_kien_ap_dung',
        'so_luong_phat_hanh',
        'da_su_dung',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai'
    ];

    public $timestamps = false;

    /**
     * Tìm mã giảm giá theo code
     */
    public static function findByCode(string $code): ?self
    {
        return self::where('ma_code', $code)->first();
    }

    /**
     * Giảm số lượng còn lại khi có đơn hàng sử dụng mã này
     */
    public static function decrementQuantity(int $id): bool
    {
        $coupon = self::where('ma_giam_gia_id', $id)
            ->where('so_luong_phat_hanh', '>', 0)
            ->first();

        if ($coupon) {
            $coupon->decrement('so_luong_phat_hanh');
            return true;
        }

        return false;
    }

    /**
     * Kiểm tra mã còn hiệu lực không
     */
    public function isValid(): bool
    {
        $now = Carbon::now();

        if ($this->ngay_bat_dau > $now || $this->ngay_ket_thuc < $now) {
            return false;
        }

        if ($this->so_luong_phat_hanh <= 0) {
            return false;
        }

        return true;
    }
}
