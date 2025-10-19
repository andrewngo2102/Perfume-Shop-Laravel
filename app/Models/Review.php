<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'danh_gia';
    protected $primaryKey = 'danh_gia_id';

    protected $fillable = [
        'san_pham_id',
        'nguoi_dung_id',
        'so_sao',
        'noi_dung',
        'trang_thai'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function product()
    {
        return $this->belongsTo(Product::class, 'san_pham_id', 'san_pham_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy danh sách đánh giá theo người dùng
     */
    public static function findByUser(int $userId)
    {
        return self::with('product')
            ->where('nguoi_dung_id', $userId)
            ->orderByDesc('danh_gia_id')
            ->get();
    }

    /**
     * Lấy danh sách đánh giá theo sản phẩm
     */
    public static function findByProduct(int $productId, bool $onlyApproved = true)
    {
        $query = self::with('user')
            ->where('san_pham_id', $productId);

        if ($onlyApproved) {
            $query->where('trang_thai', 1);
        }

        return $query->orderByDesc('danh_gia_id')->get();
    }

    /**
     * Thêm đánh giá mới
     */
    public static function createReview(array $data): self
    {
        return self::create([
            'san_pham_id'   => $data['san_pham_id'],
            'nguoi_dung_id' => $data['nguoi_dung_id'],
            'so_sao'        => $data['so_sao'],
            'noi_dung'      => $data['noi_dung'],
            'trang_thai'    => $data['trang_thai'] ?? 0
        ]);
    }

    /**
     * Cập nhật trạng thái duyệt đánh giá
     */
    public static function updateStatus(int $reviewId, int $status): bool
    {
        return self::where('danh_gia_id', $reviewId)
            ->update(['trang_thai' => $status]) > 0;
    }

    /**
     * Xóa review
     */
    public static function deleteReview(int $reviewId): bool
    {
        return self::where('danh_gia_id', $reviewId)->delete() > 0;
    }
}
