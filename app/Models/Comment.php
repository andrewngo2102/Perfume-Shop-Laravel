<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'binh_luan_bai_viet';
    protected $primaryKey = 'binh_luan_id';

    protected $fillable = [
        'bai_viet_id',
        'nguoi_dung_id',
        'noi_dung',
        'ngay_binh_luan'
    ];

    public $timestamps = false; // vì bảng có sẵn trường ngày_binh_luan, không phải created_at/updated_at

    /* ========== Relationships ========== */

    // Bình luận thuộc về 1 bài viết
    public function post()
    {
        return $this->belongsTo(Post::class, 'bai_viet_id', 'bai_viet_id');
    }

    // Bình luận thuộc về 1 user
    public function user()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id', 'nguoi_dung_id');
    }

    /* ========== Custom Methods ========== */

    /**
     * Lấy tất cả bình luận theo bài viết
     */
    public static function findByPost($postId)
    {
        return self::where('bai_viet_id', $postId)
            ->orderByDesc('ngay_binh_luan')
            ->get();
    }
}
