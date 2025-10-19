@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Banner</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-image me-1"></i>
            Danh sách Banner
            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm float-end">Thêm Banner</a>
        </div>
        <div class="card-body">
            <!-- Banners Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Banner</th>
                            <th>Hình ảnh</th>
                            <th>Đường dẫn</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                        <tr>
                            <td>{{ $banner->id }}</td>
                            <td>{{ $banner->ten_banner }}</td>
                            <td>
                                @if($banner->hinh_anh)
                                <img src="{{ asset('uploads/banners/' . $banner->hinh_anh) }}" alt="{{ $banner->ten_banner }}" style="max-height: 50px;">
                                @else
                                N/A
                                @endif
                            </td>
                            <td>{{ $banner->duong_dan }}</td>
                            <td>
                                <span class="badge {{ $banner->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $banner->trang_thai ? 'Hiển thị' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.banners.delete', $banner->id) }}" style="display:inline;">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">Không có banner nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
