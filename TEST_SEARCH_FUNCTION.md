# Test Search Function - Hướng dẫn kiểm tra

## ✅ **Đã hoàn thành:**

### 1. **JavaScript Search Button** - ✅
- Đã chỉnh sửa `resources/views/partials/header.blade.php`
- Khi click nút search, sẽ redirect đến trang products với tham số search
- Ví dụ: `/products?search=chanel`

### 2. **ProductController Search Logic** - ✅
- Đã chỉnh sửa `app/Http/Controllers/Frontend/ProductController.php`
- Xử lý tham số `search` từ URL
- Tìm kiếm trong tên sản phẩm, mô tả, và thương hiệu
- Hiển thị title "Kết quả tìm kiếm cho: [từ khóa]"

## 🧪 **Cách test:**

### **Test 1: Search Button**
1. Mở trang chủ: `http://localhost/perfume-shop-laravel/public/`
2. Gõ "chanel" vào ô tìm kiếm
3. Click nút search (nút màu xanh)
4. Kiểm tra URL chuyển thành: `/products?search=chanel`
5. Kiểm tra title trang: "Kết quả tìm kiếm cho: "chanel""

### **Test 2: Search Results**
1. Kiểm tra có sản phẩm nào có tên chứa "chanel" không
2. Kiểm tra có thương hiệu "Chanel" không
3. Kiểm tra kết quả hiển thị đúng

### **Test 3: Autocomplete (vẫn hoạt động)**
1. Gõ "chanel" vào ô tìm kiếm
2. Đợi 300ms
3. Kiểm tra dropdown autocomplete có hiển thị không

## 🔍 **Debug nếu không hoạt động:**

### **Kiểm tra 1: Console Browser**
- Nhấn F12 → tab Console
- Gõ tìm kiếm và click nút search
- Xem có lỗi JavaScript không

### **Kiểm tra 2: Network Tab**
- Nhấn F12 → tab Network
- Click nút search
- Xem request đến `/products?search=...` có thành công không

### **Kiểm tra 3: Database**
- Chạy file `debug-search.php`
- Kiểm tra có sản phẩm nào chứa từ khóa tìm kiếm không

## 📝 **Files đã chỉnh sửa:**

1. **`resources/views/partials/header.blade.php`**
   - Thêm `e.preventDefault()` cho search button
   - Redirect đến `/products?search=...`

2. **`app/Http/Controllers/Frontend/ProductController.php`**
   - Thêm logic xử lý tham số `search`
   - Tìm kiếm trong tên sản phẩm, mô tả, thương hiệu
   - Hiển thị title phù hợp

## 🎯 **Kết quả mong đợi:**

- ✅ Click nút search → chuyển đến trang products với kết quả
- ✅ Hiển thị title "Kết quả tìm kiếm cho: [từ khóa]"
- ✅ Autocomplete vẫn hoạt động bình thường
- ✅ Có thể kết hợp với filter khác (giới tính, giá, thương hiệu)

## 🚀 **Test ngay:**

1. **Mở trình duyệt:** `http://localhost/perfume-shop-laravel/public/`
2. **Gõ:** "chanel" vào ô tìm kiếm
3. **Click nút search** (nút xanh)
4. **Kiểm tra:** URL và kết quả hiển thị

Hãy test và cho tôi biết kết quả nhé! 🎉
