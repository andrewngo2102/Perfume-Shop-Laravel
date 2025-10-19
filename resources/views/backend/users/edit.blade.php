@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người dùng</a></li>
        <li class="breadcrumb-item active">Chỉnh sửa người dùng</li>
    </ol>

    <div class="card mb-4 shadow-lg">
        <div class="card-header bg-gradient-primary text-white">
            <i class="fas fa-edit me-2"></i>
            Chỉnh sửa người dùng
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user->nguoi_dung_id) }}" class="luxury-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ho_ten" class="form-label fw-bold text-primary">Họ tên *</label>
                            <input type="text" class="form-control form-control-lg" id="ho_ten" name="ho_ten" value="{{ old('ho_ten', $user->ho_ten) }}" required style="border: 2px solid #dee2e6; border-radius: 8px; transition: all 0.3s ease;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="form-label fw-bold text-primary">Email</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email', $user->email) }}" readonly style="border: 2px solid #dee2e6; border-radius: 8px; transition: all 0.3s ease; background-color: #f8f9fa;">
                            <small class="form-text text-muted">Email không thể thay đổi</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                            <input type="text" class="form-control" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai', $user->so_dien_thoai) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Trạng thái</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="trang_thai_1" name="trang_thai" value="1" {{ old('trang_thai', $user->trang_thai) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="trang_thai_1">Hoạt động</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="trang_thai_0" name="trang_thai" value="0" {{ old('trang_thai', $user->trang_thai) == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="trang_thai_0">Khóa</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <div>
                        @foreach($roles as $role)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="role_{{ $role->vai_tro_id }}" name="vai_tro_id" value="{{ $role->vai_tro_id }}" {{ $user->roles->first()->vai_tro_id == $role->vai_tro_id ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_{{ $role->vai_tro_id }}">{{ $role->ten_vai_tro }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <form method="POST" action="{{ route('admin.users.resetPassword', $user->nguoi_dung_id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Đặt lại mật khẩu về 123456?')">Reset mật khẩu</button>
                    </form>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật người dùng</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
