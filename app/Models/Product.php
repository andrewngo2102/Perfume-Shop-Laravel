<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'san_pham';
    protected $primaryKey = 'san_pham_id';

    protected $fillable = [
        'ten_san_pham',
        'duong_dan',
        'danh_muc_id',
        'thuong_hieu_id',
        'mo_ta',
        'gioi_tinh',
        'nam_ra_mat',
        'nong_do',
        'do_luu_huong',
        'do_toa_huong',
        'thoi_diem_khuyen_dung',
        'huong_dau',
        'huong_giua',
        'huong_cuoi',
        'meta_title',
        'meta_description',
        'trang_thai'
    ];

    public $timestamps = false;

    /* ========== Relationships ========== */

    public function category()
    {
        return $this->belongsTo(Category::class, 'danh_muc_id', 'danh_muc_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'thuong_hieu_id', 'thuong_hieu_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'san_pham_id', 'san_pham_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'san_pham_id', 'san_pham_id');
    }

    public function fragranceGroups()
    {
        return $this->belongsToMany(
            FragranceGroup::class,
            'san_pham_nhom_huong',
            'san_pham_id',
            'nhom_huong_id'
        );
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class, 'san_pham_id', 'san_pham_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'san_pham_id', 'san_pham_id');
    }

    public function promotions()
    {
        return $this->belongsToMany(
            Promotion::class,
            'chien_dich_san_pham',
            'san_pham_id',
            'chien_dich_id'
        );
    }

    /* ========== Custom Queries ========== */

    public static function findByBrand($brandId)
    {
        return self::where('thuong_hieu_id', $brandId)->get();
    }

    public static function findByCategory($categoryId, array $filters = [])
    {
        $query = self::where('danh_muc_id', $categoryId)
            ->where('trang_thai', 1);

        if (!empty($filters['gender'])) {
            $query->where('gioi_tinh', $filters['gender']);
        }

        if (!empty($filters['brand_id'])) {
            $query->where('thuong_hieu_id', $filters['brand_id']);
        }

        if (!empty($filters['price_from'])) {
            $query->whereHas('variants', function ($q) use ($filters) {
                $q->where('gia', '>=', $filters['price_from']);
            });
        }

        if (!empty($filters['price_to'])) {
            $query->whereHas('variants', function ($q) use ($filters) {
                $q->where('gia', '<=', $filters['price_to']);
            });
        }

        switch ($filters['sort'] ?? 'newest') {
            case 'price_asc':
                $query->orderByRaw('(SELECT MIN(gia) FROM bien_the_san_pham WHERE san_pham_id = san_pham.san_pham_id) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('(SELECT MIN(gia) FROM bien_the_san_pham WHERE san_pham_id = san_pham.san_pham_id) DESC');
                break;
            default:
                $query->orderByDesc('ngay_tao');
                break;
        }

        return $query->get();
    }

    public static function searchInCategory($categoryId, $keyword)
    {
        return self::where('danh_muc_id', $categoryId)
            ->where('trang_thai', 1)
            ->where('ten_san_pham', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function getNewest($limit = 8)
    {
        return self::with(['brand', 'images', 'variants'])
            ->where('trang_thai', 1)
            ->orderByDesc('ngay_tao')
            ->limit($limit)
            ->get();
    }

    public static function getSaleProducts($limit = 8)
    {
        return self::with(['brand', 'images', 'variants'])
            ->where('trang_thai', 1)
            ->whereHas('variants', function ($q) {
                $q->whereNotNull('gia_khuyen_mai')
                  ->whereColumn('gia_khuyen_mai', '<', 'gia');
            })
            ->orderByDesc('ngay_tao')
            ->limit($limit)
            ->get();
    }

    public static function getByIdWithDetails($id)
    {
        return self::with(['brand', 'images', 'variants'])
            ->find($id);
    }
}
