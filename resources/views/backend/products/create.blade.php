@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Sản phẩm</a></li>
        <li class="breadcrumb-item active">Thêm sản phẩm</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus me-1"></i>
            Thêm sản phẩm mới
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ten_san_pham" class="form-label">Tên sản phẩm *</label>
                            <input type="text" class="form-control" id="ten_san_pham" name="ten_san_pham" value="{{ old('ten_san_pham') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="duong_dan" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="duong_dan" name="duong_dan">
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
                                <option value="{{ $category->danh_muc_id }}">{{ $category->ten_danh_muc }}</option>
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
                                <option value="{{ $brand->thuong_hieu_id }}">{{ $brand->ten_thuong_hieu }}</option>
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
                            <input class="form-check-input" type="checkbox" id="group_{{ $group->nhom_huong_id }}" name="nhom_huong_id[]" value="{{ $group->nhom_huong_id }}">
                            <label class="form-check-label" for="group_{{ $group->nhom_huong_id }}">{{ $group->ten_nhom_huong }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" id="meta_description" name="meta_description">
                        </div>
                    </div>
                </div>

                <!-- Additional Product Details -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nam_ra_mat" class="form-label">Năm ra mắt</label>
                            <input type="number" class="form-control" id="nam_ra_mat" name="nam_ra_mat" value="{{ old('nam_ra_mat') }}" min="1900" max="{{ date('Y') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nong_do" class="form-label">Nồng độ</label>
                            <input type="text" class="form-control" id="nong_do" name="nong_do" value="{{ old('nong_do') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="do_luu_huong" class="form-label">Độ lưu hương</label>
                            <input type="text" class="form-control" id="do_luu_huong" name="do_luu_huong" value="{{ old('do_luu_huong') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="do_toa_huong" class="form-label">Độ tỏa hương</label>
                            <input type="text" class="form-control" id="do_toa_huong" name="do_toa_huong" value="{{ old('do_toa_huong') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="thoi_diem_khuyen_dung" class="form-label">Thời điểm khuyến dùng</label>
                            <input type="text" class="form-control" id="thoi_diem_khuyen_dung" name="thoi_diem_khuyen_dung" value="{{ old('thoi_diem_khuyen_dung') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="gioi_tinh" class="form-label">Giới tính</label>
                            <select class="form-control" id="gioi_tinh" name="gioi_tinh">
                                <option value="">Chọn giới tính</option>
                                <option value="Nam" {{ old('gioi_tinh') == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ old('gioi_tinh') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                <option value="Unisex" {{ old('gioi_tinh') == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_dau" class="form-label">Hương đầu</label>
                            <input type="text" class="form-control" id="huong_dau" name="huong_dau" value="{{ old('huong_dau') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_giua" class="form-label">Hương giữa</label>
                            <input type="text" class="form-control" id="huong_giua" name="huong_giua" value="{{ old('huong_giua') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="huong_cuoi" class="form-label">Hương cuối</label>
                            <input type="text" class="form-control" id="huong_cuoi" name="huong_cuoi" value="{{ old('huong_cuoi') }}">
                        </div>
                    </div>
                </div>

                <!-- Variants Section -->
                <div class="mb-3">
                    <label class="form-label">Biến thể sản phẩm</label>
                    <div id="variants-container">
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
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-variant">+ Thêm biến thể</button>
                </div>

                <!-- Images Section -->
                <div class="mb-3">
                    <label class="form-label">Hình ảnh sản phẩm</label>
                    <div id="images-container">
                        <div class="image-item border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="file" class="form-control" name="images[]" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="la_anh_dai_dien[]" value="1">
                                        <label class="form-check-label">Ảnh đại diện</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-image">+ Thêm ảnh</button>
                </div>

                <button type="submit" class="btn btn-primary">Tạo sản phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('add-variant').addEventListener('click', function() {
    const container = document.getElementById('variants-container');
    const newVariant = container.querySelector('.variant-item').cloneNode(true);
    newVariant.querySelectorAll('input').forEach(input => input.value = '');
    container.appendChild(newVariant);
});

document.getElementById('add-image').addEventListener('click', function() {
    const container = document.getElementById('images-container');
    const newImage = container.querySelector('.image-item').cloneNode(true);
    newImage.querySelectorAll('input').forEach(input => input.value = '');
    newImage.querySelector('input[type="checkbox"]').checked = false;
    container.appendChild(newImage);
});
</script>
@endsection
