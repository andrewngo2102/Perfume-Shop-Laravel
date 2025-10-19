@extends('layouts.app')

@section('title', 'Tài khoản của tôi')

@section('content')

<div class="container my-5">
    <div class="account-page">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="account-nav">
                    <div class="user-info">
<div class="user-avatar" style="position: relative; width: 100px; height: 100px; cursor: pointer;">
    <form id="avatarUploadForm" action="{{ route('user.avatar.upload') }}" method="POST" enctype="multipart/form-data" style="display:none;">
        @csrf
        <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none;">
    </form>
    @if($user['anh_dai_dien'])
        <img src="{{ asset($user['anh_dai_dien']) }}?{{ time() }}" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
    @else
        <i class="fas fa-user" style="font-size: 100px; line-height: 100px;"></i>
    @endif
</div>

<script>
    document.querySelector('.user-avatar').addEventListener('click', function() {
        document.getElementById('avatarInput').click();
    });

    document.getElementById('avatarInput').addEventListener('change', function() {
        if(this.files.length > 0) {
            document.getElementById('avatarUploadForm').submit();
        }
    });
</script>
                        <h5 class="user-name">{{ $user['ho_ten'] }}</h5>
                        <p class="text-muted small">{{ $user['email'] }}</p>
                    </div>

                    <div class="nav nav-pills flex-column" role="tablist">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-info"><i class="fas fa-user-circle"></i> Thông tin cá nhân</button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-orders"><i class="fas fa-box"></i> Đơn hàng</button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-addresses"><i class="fas fa-map-marker-alt"></i> Sổ địa chỉ</button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-wishlist"><i class="fas fa-heart"></i> Sản phẩm yêu thích</button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-reviews"><i class="fas fa-star"></i> Đánh giá của tôi</button>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link" style="border: none; background: none; padding: 0.8rem 1.5rem; color: inherit; text-align: left; width: 100%;"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-9">
                <div class="account-content p-4">
                    <div class="tab-content">
                        <!-- Thông tin cá nhân -->
                        <div class="tab-pane fade show active" id="tab-info">
                            <div class="card">
                                <div class="card-header"><h4>Thông tin tài khoản</h4></div>
                                <div class="card-body p-4">
                                    <form action="{{ route('user.profile.update') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Họ tên</label>
                                                <input type="text" name="ho_ten" value="{{ $user['ho_ten'] }}" class="form-control" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" value="{{ $user['email'] }}" class="form-control" disabled>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Số điện thoại</label>
                                                <input type="text" name="so_dien_thoai" value="{{ $user['so_dien_thoai'] }}" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Ngày sinh</label>
                                                <input type="date" name="ngay_sinh" value="{{ $user['ngay_sinh'] }}" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Giới tính</label>
                                                <select name="gioi_tinh" class="form-select">
                                                    <option value="">-- Chọn --</option>
                                                    <option value="Nam" {{ $user['gioi_tinh']==='Nam'?'selected':'' }}>Nam</option>
                                                    <option value="Nữ" {{ $user['gioi_tinh']==='Nữ'?'selected':'' }}>Nữ</option>
                                                </select>
                                            </div>
                                        </div>
                                        <button class="btn btn-primary mt-3">Lưu thay đổi</button>
                                    </form>
                                </div>
                            </div>
                            <div class="card mt-4">
                                <div class="card-header"><h4>Đổi mật khẩu</h4></div>
                                <div class="card-body p-4">
                                    <form action="{{ route('user.password.change') }}" method="POST">
                                        @csrf
                                        <div class="mb-3"><label class="form-label">Mật khẩu cũ</label><input type="password" name="old_password" class="form-control" required></div>
                                        <div class="mb-3"><label class="form-label">Mật khẩu mới</label><input type="password" name="new_password" class="form-control" required></div>
                                        <div class="mb-3"><label class="form-label">Xác nhận mật khẩu mới</label><input type="password" name="new_password_confirmation" class="form-control" required></div>
                                        <button class="btn btn-primary">Đổi mật khẩu</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Đơn hàng -->
                        <div class="tab-pane fade" id="tab-orders">
                            <div class="card">
                                <div class="card-header"><h4>Đơn hàng của tôi</h4></div>
                                <div class="card-body p-0">
                                    @if(!$orders || (is_object($orders) && $orders->isEmpty()) || (is_array($orders) && count($orders) === 0))
                                        <p class="p-4 text-center text-muted">Bạn chưa có đơn hàng nào.</p>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead><tr><th>Mã ĐH</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
                                                <tbody>
                                                    @foreach($orders as $o)
                                                        <tr>
                                                            <td><strong>#{{ $o->don_hang_id }}</strong></td>
                                                            <td>{{ \Carbon\Carbon::parse($o->ngay_dat)->format('d/m/Y') }}</td>
                                                            <td>{{ number_format($o->tong_thanh_toan, 0, ',', '.') }}₫</td>
                                                            <td><span class="status-badge status-delivered">{{ $o->status->ten_trang_thai ?? 'N/A' }}</span></td>
                                                            <td><a href="{{ route('orders.show', $o->don_hang_id) }}" class="btn btn-sm btn-outline-primary">Xem chi tiết</a></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Địa chỉ -->
                        <div class="tab-pane fade" id="tab-addresses">
                             <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4>Sổ địa chỉ</h4>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#addAddressForm"><i class="fas fa-plus"></i> Thêm địa chỉ mới</button>
                                </div>
                                <div class="card-body p-4">
                                    <div class="collapse" id="addAddressForm">
                                        <form action="{{ route('user.address.add') }}" method="POST" class="mb-4">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6 mb-3"><label class="form-label">Họ tên người nhận</label><input type="text" name="ho_ten" class="form-control" required></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">SĐT người nhận</label><input type="text" name="so_dien_thoai" class="form-control" required></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">Tỉnh/Thành phố</label><input type="text" name="tinh_thanh" class="form-control" required></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">Quận/Huyện</label><input type="text" name="quan_huyen" class="form-control" required></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">Phường/Xã</label><input type="text" name="phuong_xa" class="form-control" required></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">Địa chỉ cụ thể</label><input type="text" name="dia_chi_cu_the" class="form-control" required></div>
                                                <!-- Removed mac_dinh checkbox from add form -->
                                                <div class="col-12"><button type="submit" class="btn btn-success">Lưu địa chỉ</button></div>
                                            </div>
                                        </form>
                                    </div>
                                    @if(!$addresses || (is_object($addresses) && $addresses->isEmpty()) || (is_array($addresses) && count($addresses) === 0))
                                        <p class="text-center text-muted">Bạn chưa lưu địa chỉ nào.</p>
                                    @else
                                        <div class="row">
                                            @foreach($addresses as $a)
                                                <div class="col-md-6 mb-3">
                                                    <div class="address-card h-100">
                                                        <div class="d-flex justify-content-between">
                                                            <h6><strong>{{ $a->ho_ten_nguoi_nhan }}</strong></h6>
                                                            @if($a->la_dia_chi_mac_dinh)<span class="badge bg-primary">Mặc định</span>@endif
                                                        </div>
                                                        <p class="text-muted small mb-1">{{ $a->so_dien_thoai_nguoi_nhan }}</p>
                                                        <p class="text-muted small mb-2">{{ $a->dia_chi_cu_the }}, {{ $a->phuong_xa }}, {{ $a->quan_huyen }}, {{ $a->tinh_thanh }}</p>
                                                        <div class="mt-2">
                                                            <a href="{{ route('user.address.edit', $a->dia_chi_id) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                                                            <form action="{{ route('user.address.delete', $a->dia_chi_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Wishlist -->
                        <div class="tab-pane fade" id="tab-wishlist">
                            <div class="card">
                                <div class="card-header"><h4>Sản phẩm yêu thích</h4></div>
                                <div class="card-body p-4">
                                    @if(!$wishlist || (is_object($wishlist) && $wishlist->isEmpty()) || (is_array($wishlist) && count($wishlist) === 0))
                                        <p class="text-center text-muted">Bạn chưa có sản phẩm yêu thích nào.</p>
                                    @else
                                        <div class="row">
                                            @foreach($wishlist as $p)
                                            <div class="col-md-4 mb-3">
                                                @include('partials.product_card', ['product' => $p])
                                            </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Reviews -->
                        <div class="tab-pane fade" id="tab-reviews">
                             <div class="card">
                                <div class="card-header"><h4>Đánh giá của tôi</h4></div>
                                <div class="card-body p-4">
                                    @if(!$reviews || (is_object($reviews) && $reviews->isEmpty()) || (is_array($reviews) && count($reviews) === 0))
                                        <p class="text-center text-muted">Bạn chưa có đánh giá nào.</p>
                                    @else
                                        @foreach($reviews as $r)
                                        <div class="d-flex align-items-start mb-4 border-bottom pb-3">
                                            <img src="{{ $r['product_image'] ?? 'https://placehold.co/80x80' }}" class="me-3 rounded" style="width:80px;height:80px;object-fit:contain;">
                                            <div>
                                                <h6 class="mb-1"><strong>{{ $r['ten_san_pham'] ?? '' }}</strong></h6>
                                                <div class="text-warning mb-1">
                                                    {!! str_repeat("★", $r['so_sao']) . str_repeat("☆", 5 - $r['so_sao']) !!}
                                                </div>
                                                <p class="mb-1 fst-italic">"{{ $r['noi_dung'] }}"</p>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($r['ngay_danh_gia'])->format('d/m/Y') }}</small>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div> <!-- tab-content -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
