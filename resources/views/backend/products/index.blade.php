@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Sản phẩm</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-box me-1"></i>
            Danh sách sản phẩm
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm float-end">Thêm sản phẩm</a>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('admin.products.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" name="q" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="{{ request('q') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="category_id" class="form-control">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->danh_muc_id }}" {{ request('category_id') == $category->danh_muc_id ? 'selected' : '' }}>{{ $category->ten_danh_muc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="brand_id" class="form-control">
                            <option value="">Tất cả thương hiệu</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->thuong_hieu_id }}" {{ request('brand_id') == $brand->thuong_hieu_id ? 'selected' : '' }}>{{ $brand->ten_thuong_hieu }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Ngừng bán</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Products Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Thương hiệu</th>
                            <th>Giá thấp nhất</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $product->san_pham_id }}</td>
                            <td>{{ $product->ten_san_pham }}</td>
                            <td>{{ $product->category->ten_danh_muc ?? 'N/A' }}</td>
                            <td>{{ $product->brand->ten_thuong_hieu ?? 'N/A' }}</td>
                            <td>{{ $product->variants->min('gia') ? number_format($product->variants->min('gia')) . ' VND' : 'N/A' }}</td>
                            <td>{{ $product->variants->sum('so_luong_ton') }}</td>
                            <td>
                                <span class="badge {{ $product->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->trang_thai ? 'Hoạt động' : 'Ngừng bán' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->san_pham_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.products.delete', $product->san_pham_id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">Không có sản phẩm nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
