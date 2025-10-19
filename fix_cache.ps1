# PowerShell script to fix Laravel view cache
$projectPath = "D:\DULIEUSINHVIEN\Nam_4_HK1\Lap_Trinh_Ma_NM\DO_aN_NEW\BanNuocHoa_Beta\perfume-shop-laravel"
$viewCachePath = Join-Path $projectPath "storage\framework\views"

Write-Host "Fixing Laravel view cache..." -ForegroundColor Green
Write-Host "Project path: $projectPath" -ForegroundColor Yellow
Write-Host "View cache path: $viewCachePath" -ForegroundColor Yellow

# Check if view cache directory exists
if (Test-Path $viewCachePath) {
    # Get all PHP files in view cache
    $cacheFiles = Get-ChildItem -Path $viewCachePath -Name "*.php" -ErrorAction SilentlyContinue

    if ($cacheFiles.Count -gt 0) {
        Write-Host "Found $($cacheFiles.Count) cache files. Deleting..." -ForegroundColor Yellow

        # Delete all PHP files in view cache
        Get-ChildItem -Path $viewCachePath -Name "*.php" | ForEach-Object {
            Remove-Item -Path (Join-Path $viewCachePath $_) -Force
        }

        Write-Host "View cache cleared successfully!" -ForegroundColor Green
    } else {
        Write-Host "No view cache files found." -ForegroundColor Yellow
    }
} else {
    Write-Host "View cache directory not found. Creating..." -ForegroundColor Yellow
    New-Item -ItemType Directory -Path $viewCachePath -Force | Out-Null
    Write-Host "View cache directory created." -ForegroundColor Green
}

Write-Host "Laravel view cache fix completed!" -ForegroundColor Green
