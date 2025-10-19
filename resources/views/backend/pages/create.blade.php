@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}">Trang nội dung</a></li>
        <li class="breadcrumb-item active">Thêm trang</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus me-1"></i>
            Thêm trang nội dung mới
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pages.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tieu_de" class="form-label">Tiêu đề *</label>
                            <input type="text" class="form-control" id="tieu_de" name="tieu_de" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="duong_dan" class="form-label">Đường dẫn (slug)</label>
                            <input type="text" class="form-control" id="duong_dan" name="duong_dan" placeholder="vd: gioi-thieu">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="noi_dung" class="form-label">Nội dung *</label>
                    <textarea class="form-control" id="noi_dung" name="noi_dung" rows="10" required></textarea>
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

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="trang_thai" name="trang_thai" value="1" checked>
                        <label class="form-check-label" for="trang_thai">Hiển thị</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Tạo trang</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
