@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banner</a></li>
        <li class="breadcrumb-item active">Chỉnh sửa Banner</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Chỉnh sửa Banner
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.banners.update', $banner->id) }}" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="mb-3">
                    <label for="ten_banner" class="form-label">Tên Banner *</label>
                    <input type="text" class="form-control" id="ten_banner" name="ten_banner" value="{{ old('ten_banner', $banner->ten_banner) }}" required>
                </div>

                <div class="mb-3">
                    <label for="hinh_anh" class="form-label">Hình ảnh</label>
                    <input type="file" class="form-control" id="hinh_anh" name="hinh_anh" accept="image/*">
                    @if($banner->hinh_anh)
                    <small class="form-text text-muted">Để trống nếu không muốn thay đổi. Hình ảnh hiện tại:</small>
                    <img src="{{ asset('uploads/banners/' . $banner->hinh_anh) }}" alt="{{ $banner->ten_banner }}" style="max-height: 100px;">
                    @endif
                </div>

                <div class="mb-3">
                    <label for="duong_dan" class="form-label">Đường dẫn</label>
                    <input type="text" class="form-control" id="duong_dan" name="duong_dan" value="{{ old('duong_dan', $banner->duong_dan) }}" placeholder="Ví dụ: /products">
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="trang_thai_1" name="trang_thai" value="1" {{ old('trang_thai', $banner->trang_thai) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="trang_thai_1">Hiển thị</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="trang_thai_0" name="trang_thai" value="0" {{ old('trang_thai', $banner->trang_thai) == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="trang_thai_0">Ẩn</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật Banner</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
