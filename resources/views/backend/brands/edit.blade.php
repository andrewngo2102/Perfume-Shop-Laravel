@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">Thương hiệu</a></li>
        <li class="breadcrumb-item active">Chỉnh sửa thương hiệu</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Chỉnh sửa thương hiệu
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.brands.update', $brand->id) }}" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="mb-3">
                    <label for="ten_thuong_hieu" class="form-label">Tên thương hiệu *</label>
                    <input type="text" class="form-control" id="ten_thuong_hieu" name="ten_thuong_hieu" value="{{ old('ten_thuong_hieu', $brand->ten_thuong_hieu) }}" required>
                </div>

                <div class="mb-3">
                    <label for="quoc_gia" class="form-label">Quốc gia</label>
                    <input type="text" class="form-control" id="quoc_gia" name="quoc_gia" value="{{ old('quoc_gia', $brand->quoc_gia) }}">
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3">{{ old('mo_ta', $brand->mo_ta) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    @if($brand->logo)
                    <small class="form-text text-muted">Để trống nếu không muốn thay đổi. Logo hiện tại:</small>
                    <img src="{{ asset('uploads/logos/' . $brand->logo) }}" alt="{{ $brand->ten_thuong_hieu }}" style="max-height: 50px;">
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật thương hiệu</button>
                <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
