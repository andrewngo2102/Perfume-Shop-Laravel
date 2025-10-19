@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item">Khuyến mãi</li>
        <li class="breadcrumb-item active">Mã giảm giá</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-tags me-1"></i>
            Danh sách mã giảm giá
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm float-end">Thêm mã giảm giá</a>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('admin.coupons.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="q" class="form-control" placeholder="Tìm kiếm mã code hoặc mô tả..." value="{{ request('q') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tạm dừng</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Coupons Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Mã code</th>
                            <th>Mô tả</th>
                            <th>Giá trị giảm</th>
                            <th>Loại</th>
                            <th>Số lượng phát hành</th>
                            <th>Đã sử dụng</th>
                            <th>Trạng thái</th>
                            <th>Ngày bắt đầu</th>
                            <th>Ngày kết thúc</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon->ma_giam_gia_id }}</td>
                            <td>{{ $coupon->ma_code }}</td>
                            <td>{{ $coupon->mo_ta }}</td>
                            <td>{{ $coupon->loai_giam_gia == 'phan_tram' ? $coupon->gia_tri_giam . '%' : number_format($coupon->gia_tri_giam) . ' VND' }}</td>
                            <td>{{ $coupon->loai_giam_gia == 'phan_tram' ? 'Phần trăm' : 'Số tiền' }}</td>
                            <td>{{ $coupon->so_luong_phat_hanh }}</td>
                            <td>{{ $coupon->da_su_dung }}</td>
                            <td>
                                <span class="badge {{ $coupon->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $coupon->trang_thai ? 'Hoạt động' : 'Tạm dừng' }}
                                </span>
                            </td>
                            <td>{{ $coupon->ngay_bat_dau }}</td>
                            <td>{{ $coupon->ngay_ket_thuc }}</td>
                            <td>
                                <a href="{{ route('admin.coupons.edit', $coupon->ma_giam_gia_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('admin.coupons.toggle', $coupon->ma_giam_gia_id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ $coupon->trang_thai ? 'Tắt' : 'Bật' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.coupons.delete', $coupon->ma_giam_gia_id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa mã giảm giá này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11">Không có mã giảm giá nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
