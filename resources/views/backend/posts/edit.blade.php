@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Bài viết</a></li>
        <li class="breadcrumb-item active">Sửa bài viết</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Sửa bài viết
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.posts.update', $post->bai_viet_id) }}" enctype="multipart/form-data">
                @csrf
                <!-- Removed @method('PUT') to match route POST method -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tieu_de" class="form-label">Tiêu đề *</label>
                            <input type="text" class="form-control" id="tieu_de" name="tieu_de" value="{{ old('tieu_de', $post->tieu_de) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="danh_muc_id" class="form-label">Danh mục</label>
                            <select class="form-control" id="danh_muc_id" name="danh_muc_id">
                                <option value="">Chọn danh mục</option>
                                @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->danh_muc_id }}" {{ old('danh_muc_id', $post->danh_muc_id) == $category->danh_muc_id ? 'selected' : '' }}>{{ $category->ten_danh_muc }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tom_tat" class="form-label">Tóm tắt</label>
                    <textarea class="form-control" id="tom_tat" name="tom_tat" rows="3">{{ old('tom_tat', $post->tom_tat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="noi_dung" class="form-label">Nội dung *</label>
                    <textarea class="form-control" id="noi_dung" name="noi_dung" rows="10" required>{{ old('noi_dung', $post->noi_dung) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hinh_anh" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" id="hinh_anh" name="hinh_anh" accept="image/*">
                            @if($post->hinh_anh)
                                <img src="{{ asset('uploads/posts/' . $post->hinh_anh) }}" alt="" style="max-width: 100px; margin-top: 10px;">
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $post->meta_description) }}">
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="trang_thai" name="trang_thai" value="1" {{ old('trang_thai', $post->trang_thai) ? 'checked' : '' }}>
                        <label class="form-check-label" for="trang_thai">Xuất bản</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật bài viết</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
