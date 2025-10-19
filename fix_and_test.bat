@echo off
echo ========================================
echo PERFUME SHOP LARAVEL - FIX & TEST
echo ========================================
echo.

cd /d "D:\DULIEUSINHVIEN\Nam_4_HK1\Lap_Trinh_Ma_NM\DO_aN_NEW\BanNuocHoa_Beta\perfume-shop-laravel"

echo [1/4] Clearing view cache...
if exist storage\framework\views\*.php (
    del /q storage\framework\views\*.php
    echo    ✓ View cache cleared successfully!
) else (
    echo    ✓ No view cache files found.
)

echo.
echo [2/4] Clearing application cache...
php artisan cache:clear
echo    ✓ Application cache cleared!

echo.
echo [3/4] Clearing route cache...
php artisan route:clear
echo    ✓ Route cache cleared!

echo.
echo [4/4] Clearing config cache...
php artisan config:clear
echo    ✓ Config cache cleared!

echo.
echo ========================================
echo ALL CACHES CLEARED SUCCESSFULLY!
echo ========================================
echo.
echo Starting Laravel development server...
echo Server will be available at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.
php artisan serve --host=0.0.0.0 --port=8000
