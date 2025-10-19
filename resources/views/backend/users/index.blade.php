@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Người dùng</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i>
            Danh sách người dùng
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm float-end">Thêm người dùng</a>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="q" class="form-control" placeholder="Tìm kiếm theo tên, email, số điện thoại..." value="{{ request('q') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="role_id" class="form-control">
                            <option value="">Tất cả vai trò</option>
                            @foreach(\App\Models\Role::all() as $role)
                            <option value="{{ $role->vai_tro_id }}" {{ request('role_id') == $role->vai_tro_id ? 'selected' : '' }}>{{ $role->ten_vai_tro }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Khóa</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary">Lọc</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>

            <!-- Users Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->nguoi_dung_id }}</td>
                            <td>{{ $user->ho_ten }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->roles && $user->roles->count() > 0)
                                    {{ $user->roles->pluck('ten_vai_tro')->join(', ') }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $user->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                    {{ $user->trang_thai ? 'Hoạt động' : 'Khóa' }}
                                </span>
                            </td>
                            <td>{{ $user->ngay_tao }}</td>
                            <td>
                                <a href="{{ route('admin.users.edit', $user->nguoi_dung_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                @if($user->trang_thai)
                                    <form method="POST" action="{{ route('admin.users.block', $user->nguoi_dung_id) }}" style="display:inline;">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Khóa user này?')">Khóa</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.users.unblock', $user->nguoi_dung_id) }}" style="display:inline;">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-success btn-sm">Mở khóa</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">Không có người dùng nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
