<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'don_hang';
    protected $primaryKey = 'don_hang_id';

    protected $fillable = [
        'nguoi_dung_id',
        'dia_chi_id',
        'ho_ten_nguoi_nhan',
        'so_dien_thoai_nguoi_nhan',
        'dia_chi_cu_the',
        'ghi_chu',
        'tong_tien_hang',
        'phi_van_chuyen',
        'giam_gia',
        'tong_thanh_toan',
        'ma_giam_gia_id',
        'trang_thai_don_hang_id',
        'trang_thai_thanh_toan_id',
        'phuong_thuc_thanh_toan_id',
        'phuong_thuc_van_chuyen_id'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'dia_chi_id', 'dia_chi_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'phuong_thuc_thanh_toan_id', 'phuong_thuc_thanh_toan_id');
    }

    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class, 'phuong_thuc_van_chuyen_id', 'phuong_thuc_van_chuyen_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'trang_thai_don_hang_id', 'trang_thai_don_hang_id');
    }

    public function paymentStatus()
    {
        return $this->belongsTo(PaymentStatus::class, 'trang_thai_thanh_toan_id', 'trang_thai_thanh_toan_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'don_hang_id', 'don_hang_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy đơn hàng kèm chi tiết & quan hệ
     */
    public static function findWithDetails($orderId)
    {
        return self::with([
            'user',
            'address',
            'paymentMethod',
            'shippingMethod',
            'items.product.variants',
            'items.product.images'
        ])->find($orderId);
    }

    /**
     * Lấy danh sách đơn hàng theo user_id
     */
    public static function findByUser($userId)
    {
        return self::with(['paymentMethod', 'shippingMethod'])
            ->where('nguoi_dung_id', $userId)
            ->orderByDesc('don_hang_id')
            ->get();
    }
}
