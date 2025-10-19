@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Thương hiệu</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-tags me-1"></i>
            Danh sách thương hiệu
            <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm float-end">Thêm thương hiệu</a>
        </div>
        <div class="card-body">
            <!-- Brands Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên thương hiệu</th>
                            <th>Quốc gia</th>
                            <th>Mô tả</th>
                            <th>Logo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($brands as $brand)
                        <tr>
                            <td>{{ $brand->id }}</td>
                            <td>{{ $brand->ten_thuong_hieu }}</td>
                            <td>{{ $brand->quoc_gia }}</td>
                            <td>{{ Str::limit($brand->mo_ta, 50) }}</td>
                            <td>
                                @if($brand->logo)
                                <img src="{{ asset('uploads/logos/' . $brand->logo) }}" alt="{{ $brand->ten_thuong_hieu }}" style="max-height: 50px;">
                                @else
                                N/A
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.brands.delete', $brand->id) }}" style="display:inline;">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">Không có thương hiệu nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
