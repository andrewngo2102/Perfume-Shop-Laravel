# Test Search Function
Write-Host "=== TESTING SEARCH FUNCTION ===" -ForegroundColor Green

# Test 1: Check if search API works
Write-Host "1. Testing search API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/products/search?q=chanel&limit=3" -Method GET
    Write-Host "✅ Search API: Status $($response.StatusCode)" -ForegroundColor Green
    $results = $response.Content | ConvertFrom-Json
    Write-Host "✅ Found $($results.Count) products" -ForegroundColor Green
} catch {
    Write-Host "❌ Search API failed: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Check if products page with search works
Write-Host "2. Testing products page with search..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/products?search=chanel" -Method GET
    Write-Host "✅ Products page: Status $($response.StatusCode)" -ForegroundColor Green

    # Check if title contains search results
    if ($response.Content -match "Kết quả tìm kiếm cho") {
        Write-Host "✅ Title shows search results" -ForegroundColor Green
    } else {
        Write-Host "⚠️  Title may not show search results" -ForegroundColor Yellow
    }

    # Check if products are displayed
    if ($response.Content -match "Bleu de Chanel") {
        Write-Host "✅ Products are displayed" -ForegroundColor Green
    } else {
        Write-Host "⚠️  Products may not be displayed" -ForegroundColor Yellow
    }

} catch {
    Write-Host "❌ Products page failed: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 3: Check if autocomplete still works
Write-Host "3. Testing autocomplete..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000/products/search?q=ch&limit=5" -Method GET
    Write-Host "✅ Autocomplete API: Status $($response.StatusCode)" -ForegroundColor Green
    $results = $response.Content | ConvertFrom-Json
    Write-Host "✅ Autocomplete found $($results.Count) suggestions" -ForegroundColor Green
} catch {
    Write-Host "❌ Autocomplete failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host "=== TEST COMPLETE ===" -ForegroundColor Green
