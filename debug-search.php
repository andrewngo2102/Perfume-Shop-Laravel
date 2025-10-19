<?php
echo "=== DEBUG SEARCH ===\n";

// Test 1: Check if we can access the search route
echo "1. Testing search route accessibility...\n";
$searchUrl = "http://localhost/perfume-shop-laravel/public/products/search?q=chanel&limit=3";
echo "Search URL: $searchUrl\n";

// Test 2: Check if we have products in database
echo "\n2. Checking database connection...\n";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ban_nuoc_hoa', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM san_pham WHERE trang_thai = 1");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Active products: " . $result['count'] . "\n";

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM thuong_hieu");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total brands: " . $result['count'] . "\n";

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM bien_the_san_pham");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total variants: " . $result['count'] . "\n";

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM hinh_anh_san_pham");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total images: " . $result['count'] . "\n";

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}

// Test 3: Show some sample products
echo "\n3. Sample products:\n";
try {
    $stmt = $pdo->query("
        SELECT sp.san_pham_id, sp.ten_san_pham, th.ten_thuong_hieu
        FROM san_pham sp
        LEFT JOIN thuong_hieu th ON sp.thuong_hieu_id = th.thuong_hieu_id
        WHERE sp.trang_thai = 1
        LIMIT 5
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['ten_san_pham']} ({$row['ten_thuong_hieu']})\n";
    }

} catch (PDOException $e) {
    echo "Error fetching products: " . $e->getMessage() . "\n";
}

echo "\n=== DEBUG COMPLETE ===\n";
