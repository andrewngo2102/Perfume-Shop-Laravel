@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Trang nội dung</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-file-alt me-1"></i>
            Danh sách trang nội dung
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm float-end">Thêm trang</a>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('admin.pages.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Pages Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tiêu đề</th>
                            <th>Đường dẫn</th>
                            <th>Trạng thái</th>
                            <th>Ngày cập nhật</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                        <tr>
                            <td>{{ $page->trang_id }}</td>
                            <td>{{ $page->tieu_de }}</td>
                            <td>{{ $page->duong_dan }}</td>
                            <td>
                                <span class="badge {{ $page->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $page->trang_thai ? 'Hiển thị' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>{{ $page->ngay_cap_nhat }}</td>
                            <td>
                                <a href="{{ route('admin.pages.edit', $page->trang_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.pages.toggle', $page->trang_id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ $page->trang_thai ? 'Ẩn' : 'Hiện' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.pages.delete', $page->trang_id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa trang này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">Không có trang nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
