@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Bài viết</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-blog me-1"></i>
            Danh sách bài viết
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm float-end">Thêm bài viết</a>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('admin.posts.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Xuất bản</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Nháp</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Posts Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tiêu đề</th>
                            <th>Tác giả</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts ?? [] as $post)
                        <tr>
                            <td>{{ $post->bai_viet_id }}</td>
                            <td>{{ $post->tieu_de }}</td>
                            <td>{{ $post->user->ho_ten ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $post->trang_thai ? 'bg-success' : 'bg-warning' }}">
                                    {{ $post->trang_thai ? 'Xuất bản' : 'Nháp' }}
                                </span>
                            </td>
                            <td>{{ $post->ngay_tao }}</td>
                            <td>
                                <a href="{{ route('admin.posts.edit', $post->bai_viet_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.posts.toggle', $post->bai_viet_id) }}" style="display:inline;">
                                    @csrf
                                    <!-- Changed method from PATCH to POST to match route -->
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ $post->trang_thai ? 'Nháp' : 'Xuất bản' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.posts.delete', $post->bai_viet_id) }}" style="display:inline;">
                                    @csrf
                                    <!-- Changed method from DELETE to POST to match route -->
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bài viết này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">Không có bài viết nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
