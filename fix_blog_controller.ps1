# PowerShell script để sửa lỗi trong BlogController
$content = Get-Content "app/Http/Controllers/Frontend/BlogController.php" -Raw

# Thay thế tất cả 'ngay_tao' thành 'ngay_dang'
$content = $content -replace 'ngay_tao', 'ngay_dang'

# Ghi lại file
Set-Content -Path "app/Http/Controllers/Frontend/BlogController.php" -Value $content

Write-Host "Đã sửa lỗi trong BlogController.php"
