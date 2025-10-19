<?php

require_once 'vendor/autoload.php';

// Add missing facade imports
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    // Test database connection
    echo "Testing database connection...\n";
    DB::connection()->getPdo();
    echo "✅ Database connection successful!\n\n";

    // Check users table
    echo "Checking users table...\n";
    $users = DB::table('nguoi_dung')->limit(5)->get();

    if ($users->count() > 0) {
        echo "✅ Found " . $users->count() . " users in database:\n";
        foreach ($users as $user) {
            echo "- ID: {$user->nguoi_dung_id}, Email: {$user->email}, Name: {$user->ho_ten}, Status: {$user->trang_thai}\n";
        }
    } else {
        echo "❌ No users found in database!\n";
    }

    echo "\n";

    // Test specific user
    echo "Testing specific user (Nguyennhuy4435@gmail.com)...\n";
    $testUser = DB::table('nguoi_dung')->where('email', 'Nguyennhuy4435@gmail.com')->first();

    if ($testUser) {
        echo "✅ User found:\n";
        echo "- ID: {$testUser->nguoi_dung_id}\n";
        echo "- Name: {$testUser->ho_ten}\n";
        echo "- Email: {$testUser->email}\n";
        echo "- Status: {$testUser->trang_thai}\n";
        echo "- Password Hash: " . substr($testUser->mat_khau_hash, 0, 20) . "...\n";

        // Test password
        echo "\nTesting password (123456)...\n";
        $isValidPassword = Hash::check('123456', $testUser->mat_khau_hash);
        echo $isValidPassword ? "✅ Password is correct!\n" : "❌ Password is incorrect!\n";
    } else {
        echo "❌ User not found!\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
