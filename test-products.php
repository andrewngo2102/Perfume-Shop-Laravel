<?php

require_once 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as DB;

try {
    // Cấu hình database connection
    $db = new DB();
    $db->addConnection([
        'driver' => 'mysql',
        'host' => 'localhost',
        'database' => 'ban_nuoc_hoa',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
    ]);
    $db->setAsGlobal();
    $db->bootEloquent();

    echo "=== KIỂM TRA DỮ LIỆU SẢN PHẨM ===\n\n";

    // Kiểm tra tổng số sản phẩm
    $totalProducts = DB::table('san_pham')->count();
    echo "Tổng số sản phẩm: $totalProducts\n";

    // Kiểm tra sản phẩm có trạng thái = 1
    $activeProducts = DB::table('san_pham')->where('trang_thai', 1)->count();
    echo "Sản phẩm đang hoạt động: $activeProducts\n";

    // Lấy 5 sản phẩm đầu tiên
    echo "\n=== 5 SẢN PHẨM ĐẦU TIÊN ===\n";
    $products = DB::table('san_pham')
        ->select('san_pham_id', 'ten_san_pham', 'thuong_hieu_id', 'trang_thai')
        ->limit(5)
        ->get();

    foreach ($products as $product) {
        echo "ID: {$product->san_pham_id}, Tên: {$product->ten_san_pham}, Thương hiệu ID: {$product->thuong_hieu_id}, Trạng thái: {$product->trang_thai}\n";
    }

    // Kiểm tra thương hiệu
    echo "\n=== KIỂM TRA THƯƠNG HIỆU ===\n";
    $brands = DB::table('thuong_hieu')->count();
    echo "Tổng số thương hiệu: $brands\n";

    // Kiểm tra biến thể sản phẩm
    echo "\n=== KIỂM TRA BIẾN THỂ SẢN PHẨM ===\n";
    $variants = DB::table('bien_the_san_pham')->count();
    echo "Tổng số biến thể: $variants\n";

    // Kiểm tra hình ảnh sản phẩm
    echo "\n=== KIỂM TRA HÌNH ẢNH SẢN PHẨM ===\n";
    $images = DB::table('hinh_anh_san_pham')->count();
    echo "Tổng số hình ảnh: $images\n";

    // Test search query
    echo "\n=== TEST SEARCH QUERY ===\n";
    $searchResults = DB::table('san_pham as sp')
        ->leftJoin('thuong_hieu as th', 'sp.thuong_hieu_id', '=', 'th.thuong_hieu_id')
        ->leftJoin('hinh_anh_san_pham as hasp', function($join) {
            $join->on('sp.san_pham_id', '=', 'hasp.san_pham_id')
                 ->where('hasp.la_anh_dai_dien', 1);
        })
        ->leftJoin('bien_the_san_pham as btsp', 'sp.san_pham_id', '=', 'btsp.san_pham_id')
        ->where('sp.trang_thai', 1)
        ->where('sp.ten_san_pham', 'LIKE', '%chanel%')
        ->select(
            'sp.san_pham_id',
            'sp.ten_san_pham',
            'th.ten_thuong_hieu',
            'hasp.duong_dan_anh',
            DB::raw('MIN(btsp.gia) as min_price'),
            DB::raw('MAX(btsp.gia) as max_price')
        )
        ->groupBy('sp.san_pham_id', 'sp.ten_san_pham', 'th.ten_thuong_hieu', 'hasp.duong_dan_anh')
        ->limit(3)
        ->get();

    echo "Kết quả tìm kiếm 'chanel': " . $searchResults->count() . " sản phẩm\n";

    foreach ($searchResults as $result) {
        echo "- {$result->ten_san_pham} ({$result->ten_thuong_hieu})\n";
    }

} catch (Exception $e) {
    echo "LỖI: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
