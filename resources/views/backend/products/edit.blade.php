@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Sản phẩm</a></li>
        <li class="breadcrumb-item active">Chỉnh sửa sản phẩm</li>
    </ol>

    <div class="card mb-4 shadow-lg">
        <div class="card-header bg-gradient-primary text-white">
            <i class="fas fa-edit me-2"></i>
            Chỉnh sửa sản phẩm
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.update', $product->san_pham_id) }}" enctype="multipart/form-data" class="luxury-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ten_san_pham" class="form-label fw-bold text-primary">Tên sản phẩm *</label>
                            <input type="text" class="form-control form-control-lg" id="ten_san_pham" name="ten_san_pham" value="{{ old('ten_san_pham', $product->ten_san_pham) }}" required style="border: 2px solid #dee2e6; border-radius: 8px; transition: all 0.3s ease;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="duong_dan" class="form-label fw-bold text-primary">Slug</label>
                            <input type="text" class="form-control form-control-lg" id="duong_dan" name="duong_dan" value="{{ old('duong_dan', $product->duong_dan) }}" style="border: 2px solid #dee2e6; border-radius: 8px; transition: all 0.3s ease;">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="danh_muc_id" class="form-label">Danh mục</label>
                            <select class="form-control" id="danh_muc_id" name="danh_muc_id">
                                <option value="">Chọn danh mục</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->danh_muc_id }}" {{ old('danh_muc_id', $product->danh_muc_id) == $category->danh_muc_id ? 'selected' : '' }}>{{ $category->ten_danh_muc }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="thuong_hieu_id" class="form-label">Thương hiệu</label>
                            <select class="form-control" id="thuong_hieu_id" name="thuong_hieu_id">
                                <option value="">Chọn thương hiệu</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand->thuong_hieu_id }}" {{ old('thuong_hieu_id', $product->thuong_hieu_id) == $brand->thuong_hieu_id ? 'selected' : '' }}>{{ $brand->ten_thuong_hieu }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhóm hương</label>
                    <div>
                        @foreach($groups as $group)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="group_{{ $group->nhom_huong_id }}" name="nhom_huong_id[]" value="{{ $group->nhom_huong_id }}" {{ $product->fragranceGroups->contains('nhom_huong_id', $group->nhom_huong_id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="group_{{ $group->nhom_huong_id }}">{{ $group->ten_nhom_huong }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3">{{ old('mo_ta', $product->mo_ta) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}">
                        </div>
                    </div>
                </div>

                <!-- Additional Product Details -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nam_ra_mat" class="form-label">Năm ra mắt</label>
                            <input type="number" class="form-control" id="nam_ra_mat" name="nam_ra_mat" value="{{ old('nam_ra_mat', $product->nam_ra_mat) }}" min="1900" max="{{ date('Y') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nong_do" class="form-label">Nồng độ</label>
                            <input type="text" class="form-control" id="nong_do" name="nong_do" value="{{ old('nong_do', $product->nong_do) }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="do_luu_huong" class="form-label">Độ lưu hương</label>
                            <input type="text" class="form-control" id="do_luu_huong" name="do_luu_huong" value="{{ old('do_luu_huong', $product->do_luu_huong) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="do_toa_huong" class="form-label">Độ tỏa hương</label>
                            <input type="text" class="form-control" id="do_toa_huong" name="do_toa_huong" value="{{ old('do_toa_huong', $product->do_toa_huong) }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="thoi_diem_khuyen_dung" class="form-label">Thời điểm khuyến dùng</label>
                            <input type="text" class="form-control" id="thoi_diem_khuyen_dung" name="thoi_diem_khuyen_dung" value="{{ old('thoi_diem_khuyen_dung', $product->thoi_diem_khuyen_dung) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="gioi_tinh" class="form-label">Giới tính</label>
                            <select class="form-control" id="gioi_tinh" name="gioi_tinh">
                                <option value="">Chọn giới tính</option>
                                <option value="Nam" {{ old('gioi_tinh', $product->gioi_tinh) == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ old('gioi_tinh', $product->gioi_tinh) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                <option value="Unisex" {{ old('gioi_tinh', $product->gioi_tinh) == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_dau" class="form-label">Hương đầu</label>
                            <input type="text" class="form-control" id="huong_dau" name="huong_dau" value="{{ old('huong_dau', $product->huong_dau) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_giua" class="form-label">Hương giữa</label>
                            <input type="text" class="form-control" id="huong_giua" name="huong_giua" value="{{ old('huong_giua', $product->huong_giua) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_cuoi" class="form-label">Hương cuối</label>
                            <input type="text" class="form-control" id="huong_cuoi" name="huong_cuoi" value="{{ old('huong_cuoi', $product->huong_cuoi) }}">
                        </div>
                    </div>
                </div>

                <!-- Variants Section -->
                <div class="mb-3">
                    <label class="form-label">Biến thể sản phẩm</label>
                    <div id="variants-container">
                        @if($product->variants->count() > 0)
                            @foreach($product->variants as $variant)
                            <div class="variant-item border p-3 mb-3">
                                <input type="hidden" name="bien_the_id[]" value="{{ $variant->bien_the_id }}">
                                <div class="row">
                                    <div class="col-md-2">
                                        <label>Dung tích (ml)</label>
                                        <input type="number" class="form-control" name="dung_tich[]" value="{{ $variant->dung_tich }}" step="0.01">
                                    </div>
                                    <div class="col-md-2">
                                        <label>SKU</label>
                                        <input type="text" class="form-control" name="ma_sku[]" value="{{ $variant->ma_sku }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Giá (VND)</label>
                                        <input type="number" class="form-control" name="gia[]" value="{{ $variant->gia }}" step="1000">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Giá KM (VND)</label>
                                        <input type="number" class="form-control" name="gia_khuyen_mai[]" value="{{ $variant->gia_khuyen_mai }}" step="1000">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Tồn kho</label>
                                        <input type="number" class="form-control" name="so_luong_ton[]" value="{{ $variant->so_luong_ton }}" min="0">
                                    </div>
                                    <div class="col-md-2">
                                        <label>Mã vạch</label>
                                        <input type="text" class="form-control" name="ma_vach[]" value="{{ $variant->ma_vach }}">
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn btn-danger btn-sm remove-variant">Xóa biến thể</button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="variant-item border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Dung tích (ml)</label>
                                    <input type="number" class="form-control" name="dung_tich[]" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label>SKU</label>
                                    <input type="text" class="form-control" name="ma_sku[]">
                                </div>
                                <div class="col-md-2">
                                    <label>Giá (VND)</label>
                                    <input type="number" class="form-control" name="gia[]" step="1000">
                                </div>
                                <div class="col-md-2">
                                    <label>Giá KM (VND)</label>
                                    <input type="number" class="form-control" name="gia_khuyen_mai[]" step="1000">
                                </div>
                                <div class="col-md-2">
                                    <label>Tồn kho</label>
                                    <input type="number" class="form-control" name="so_luong_ton[]" min="0">
                                </div>
                                <div class="col-md-2">
                                    <label>Mã vạch</label>
                                    <input type="text" class="form-control" name="ma_vach[]">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12 text-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-variant">Xóa biến thể</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div id="new-variant-template" style="display: none;">
                        <div class="variant-item border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Dung tích (ml)</label>
                                    <input type="number" class="form-control" name="dung_tich[]" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label>SKU</label>
                                    <input type="text" class="form-control" name="ma_sku[]">
                                </div>
                                <div class="col-md-2">
                                    <label>Giá (VND)</label>
                                    <input type="number" class="form-control" name="gia[]" step="1000">
                                </div>
                                <div class="col-md-2">
                                    <label>Giá KM (VND)</label>
                                    <input type="number" class="form-control" name="gia_khuyen_mai[]" step="1000">
                                </div>
                                <div class="col-md-2">
                                    <label>Tồn kho</label>
                                    <input type="number" class="form-control" name="so_luong_ton[]" min="0">
                                </div>
                                <div class="col-md-2">
                                    <label>Mã vạch</label>
                                    <input type="text" class="form-control" name="ma_vach[]">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12 text-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-variant">Xóa biến thể</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-variant">+ Thêm biến thể</button>
                </div>

                <!-- Images Section -->
                <div class="mb-3">
                    <label class="form-label">Hình ảnh sản phẩm</label>
                    <div id="images-container">
                        @if($product->images->count() > 0)
                            @foreach($product->images as $image)
                            <div class="image-item border p-3 mb-3">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="{{ str_starts_with($image->duong_dan_anh, 'storage/') ? asset($image->duong_dan_anh) : asset('storage/' . $image->duong_dan_anh) }}" alt="" style="max-width: 100px;">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="hidden" name="existing_images[]" value="{{ $image->duong_dan_anh }}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="la_anh_dai_dien[]" value="{{ $image->duong_dan_anh }}" {{ $image->la_anh_dai_dien ? 'checked' : '' }}>
                                            <label class="form-check-label">Ảnh đại diện</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-danger btn-sm remove-existing">Xóa</button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="image-item border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="file" class="form-control" name="images[]" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input new-main-checkbox" type="checkbox" name="la_anh_dai_dien_new[0]" value="1">
                                        <label class="form-check-label">Ảnh đại diện</label>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-new-image">Xóa</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div id="new-image-template" style="display: none;">
                        <div class="image-item border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="file" class="form-control new-file-input" name="images[]" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input new-main-checkbox" type="checkbox" value="1">
                                        <label class="form-check-label">Ảnh đại diện</label>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-new-image">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-image">+ Thêm ảnh</button>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật sản phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('add-variant').addEventListener('click', function() {
    const template = document.getElementById('new-variant-template').firstElementChild.cloneNode(true);
    const container = document.getElementById('variants-container');
    container.appendChild(template);
});

document.getElementById('add-image').addEventListener('click', function() {
    const template = document.getElementById('new-image-template').firstElementChild;
    const newItem = template.cloneNode(true);
    const container = document.getElementById('images-container');
    const fileInputs = container.querySelectorAll('input[type="file"]');
    const index = fileInputs.length;
    const checkbox = newItem.querySelector('.new-main-checkbox');
    checkbox.name = `la_anh_dai_dien_new[${index}]`;
    newItem.querySelector('input[type="file"]').value = '';
    checkbox.checked = false;
    container.appendChild(newItem);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-existing') || e.target.classList.contains('remove-new-image')) {
        e.target.closest('.image-item').remove();
    }
    if (e.target.classList.contains('remove-variant')) {
        e.target.closest('.variant-item').remove();
    }
});
</script>
@endsection
