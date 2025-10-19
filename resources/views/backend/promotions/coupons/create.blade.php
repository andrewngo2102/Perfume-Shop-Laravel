@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item">Khuyến mãi</li>
        <li class="breadcrumb-item active">Thêm mã giảm giá</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus me-1"></i>
            Thêm mã giảm giá mới
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ma_code" class="form-label">Mã code *</label>
                            <input type="text" class="form-control" id="ma_code" name="ma_code" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="loai_giam_gia" class="form-label">Loại giảm giá *</label>
                            <select class="form-control" id="loai_giam_gia" name="loai_giam_gia" required>
                                <option value="so_tien">Số tiền</option>
                                <option value="phan_tram">Phần trăm</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="gia_tri_giam" class="form-label">Giá trị giảm *</label>
                            <input type="number" class="form-control" id="gia_tri_giam" name="gia_tri_giam" step="0.01" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="so_luong_phat_hanh" class="form-label">Số lượng phát hành</label>
                            <input type="number" class="form-control" id="so_luong_phat_hanh" name="so_luong_phat_hanh" min="0">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu</label>
                            <input type="datetime-local" class="form-control" id="ngay_bat_dau" name="ngay_bat_dau">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc</label>
                            <input type="datetime-local" class="form-control" id="ngay_ket_thuc" name="ngay_ket_thuc">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="dieu_kien_ap_dung" class="form-label">Điều kiện áp dụng</label>
                    <input type="text" class="form-control" id="dieu_kien_ap_dung" name="dieu_kien_ap_dung" placeholder="Ví dụ: Đơn hàng từ 500.000 VND">
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="trang_thai" name="trang_thai" value="1" checked>
                        <label class="form-check-label" for="trang_thai">Kích hoạt</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Tạo mã giảm giá</button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
