@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người dùng</a></li>
        <li class="breadcrumb-item active">Chi tiết người dùng</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-user me-1"></i>
            Thông tin người dùng
            <a href="{{ route('admin.users.edit', $user->nguoi_dung_id) }}" class="btn btn-warning btn-sm float-end">Chỉnh sửa</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Thông tin cơ bản</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th>ID:</th>
                            <td>{{ $user->nguoi_dung_id }}</td>
                        </tr>
                        <tr>
                            <th>Họ tên:</th>
                            <td>{{ $user->ho_ten }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Số điện thoại:</th>
                            <td>{{ $user->so_dien_thoai ?: 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Giới tính:</th>
                            <td>{{ $user->gioi_tinh == 1 ? 'Nam' : ($user->gioi_tinh == 0 ? 'Nữ' : 'N/A') }}</td>
                        </tr>
                        <tr>
                            <th>Ngày sinh:</th>
                            <td>{{ $user->ngay_sinh ? \Carbon\Carbon::parse($user->ngay_sinh)->format('d/m/Y') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                <span class="badge {{ $user->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $user->trang_thai ? 'Hoạt động' : 'Khóa' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Ngày tạo:</th>
                            <td>{{ $user->ngay_tao ? \Carbon\Carbon::parse($user->ngay_tao)->format('d/m/Y H:i') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Ngày cập nhật:</th>
                            <td>{{ $user->ngay_cap_nhat ? \Carbon\Carbon::parse($user->ngay_cap_nhat)->format('d/m/Y H:i') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Ảnh đại diện</h5>
                    @if($user->anh_dai_dien)
                    <img src="{{ asset('uploads/avatars/' . $user->anh_dai_dien) }}" alt="{{ $user->ho_ten }}" class="img-fluid rounded" style="max-width: 200px;">
                    @else
                    <p>Không có ảnh đại diện</p>
                    @endif

                    <h5 class="mt-4">Vai trò</h5>
                    <p>
                        @if($user->roles)
                        @foreach($user->roles as $role)
                        <span class="badge bg-primary">{{ $role->ten_vai_tro }}</span>
                        @endforeach
                        @else
                        <span class="badge bg-secondary">Không có vai trò</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-1"></i>
            Đơn hàng gần đây
        </div>
        <div class="card-body">
            <p>Chức năng xem đơn hàng của user sẽ được thêm sau.</p>
        </div>
    </div>
</div>
@endsection
