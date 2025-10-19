@echo off
cd /d "D:\DULIEUSINHVIEN\Nam_4_HK1\Lap_Trinh_Ma_NM\DO_aN_NEW\BanNuocHoa_Beta\perfume-shop-laravel"
echo Clearing view cache...
if exist storage\framework\views\*.php (
    del /q storage\framework\views\*.php
    echo View cache cleared successfully!
) else (
    echo No view cache files found.
)
echo Done!
