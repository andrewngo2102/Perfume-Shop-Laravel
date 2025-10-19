@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh mục</a></li>
        <li class="breadcrumb-item active">Chỉnh sửa danh mục</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Chỉnh sửa danh mục
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
                @csrf
                @method('POST')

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
                            <label for="ten_danh_muc" class="form-label">Tên danh mục *</label>
                            <input type="text" class="form-control" id="ten_danh_muc" name="ten_danh_muc" value="{{ old('ten_danh_muc', $category->ten_danh_muc) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="duong_dan" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="duong_dan" name="duong_dan" value="{{ old('duong_dan', $category->duong_dan) }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="danh_muc_cha_id" class="form-label">Danh mục cha</label>
                    <select class="form-control" id="danh_muc_cha_id" name="danh_muc_cha_id">
                        <option value="">Không có</option>
                        @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('danh_muc_cha_id', $category->danh_muc_cha_id) == $parent->id ? 'selected' : '' }}>{{ $parent->ten_danh_muc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3">{{ old('mo_ta', $category->mo_ta) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
