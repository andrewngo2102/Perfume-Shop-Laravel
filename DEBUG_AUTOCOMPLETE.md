# Debug Autocomplete Search

## Vấn đề: Autocomplete không hiển thị kết quả

### Bước 1: Test JavaScript cơ bản
1. Mở file `test-autocomplete.html` trong trình duyệt
2. Gõ vào ô tìm kiếm (từ 2 ký tự trở lên)
3. Kiểm tra xem có kết quả hiển thị không
4. Xem console để debug

### Bước 2: Kiểm tra dữ liệu sản phẩm
1. Mở file `debug-search.php`
2. Copy nội dung và chạy bằng PHP CLI:
   ```bash
   php debug-search.php
   ```
3. Hoặc truy cập: `http://localhost/perfume-shop-laravel/public/debug-search`

### Bước 3: Test API endpoint
1. Mở trình duyệt và truy cập:
   ```
   http://localhost/perfume-shop-laravel/public/products/search?q=chanel&limit=3
   ```
2. Kiểm tra response JSON

### Bước 4: Kiểm tra Laravel logs
1. Xem file `storage/logs/laravel.log`
2. Tìm các log liên quan đến search

### Bước 5: Kiểm tra Browser Console
1. Mở Developer Tools (F12)
2. Chuyển sang tab Console
3. Gõ vào ô tìm kiếm và xem có lỗi nào không

## Các vấn đề thường gặp:

### 1. JavaScript không chạy
- Kiểm tra file `resources/views/partials/header.blade.php`
- Đảm bảo có @push('scripts') và @endpush

### 2. API endpoint không hoạt động
- Kiểm tra route trong `routes/web.php`
- Kiểm tra method `search()` trong `ProductController.php`

### 3. Không có dữ liệu sản phẩm
- Kiểm tra database có sản phẩm với `trang_thai = 1`
- Kiểm tra có thương hiệu và hình ảnh không

### 4. CSS che dropdown
- Kiểm tra z-index của dropdown
- Kiểm tra position relative/absolute

## Test nhanh:

1. **Test HTML thuần**: Mở `test-autocomplete.html`
2. **Test API**: Truy cập `/products/search?q=test`
3. **Test Database**: Chạy `debug-search.php`
4. **Test Console**: Xem browser console khi gõ tìm kiếm

## Nếu vẫn không hoạt động:

1. Tắt debug logs trong `ProductController.php`
2. Xóa các console.log trong JavaScript
3. Kiểm tra lại route và controller
4. Test với dữ liệu mẫu đơn giản

## Cần hỗ trợ thêm?
- Chia sẻ kết quả của các bước debug trên
- Gửi screenshot của browser console
- Gửi nội dung của `storage/logs/laravel.log`
