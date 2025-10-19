@extends('layouts.app')

@section('title', 'Chỉnh sửa địa chỉ')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chỉnh sửa địa chỉ</h4>
                </div>
                <div class="card-body">
                    @include('partials.flash_message')

                    <form action="{{ route('user.address.update', $address->dia_chi_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ho_ten" class="form-label">Họ tên người nhận</label>
                                <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" id="ho_ten" name="ho_ten" value="{{ old('ho_ten', $address->ho_ten_nguoi_nhan) }}" required>
                                @error('ho_ten')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="so_dien_thoai" class="form-label">Số điện thoại người nhận</label>
                                <input type="text" class="form-control @error('so_dien_thoai') is-invalid @enderror" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai', $address->so_dien_thoai_nguoi_nhan) }}" required>
                                @error('so_dien_thoai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tinh_thanh" class="form-label">Tỉnh/Thành phố</label>
                                <input type="text" class="form-control @error('tinh_thanh') is-invalid @enderror" id="tinh_thanh" name="tinh_thanh" value="{{ old('tinh_thanh', $address->tinh_thanh) }}" required>
                                @error('tinh_thanh')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="quan_huyen" class="form-label">Quận/Huyện</label>
                                <input type="text" class="form-control @error('quan_huyen') is-invalid @enderror" id="quan_huyen" name="quan_huyen" value="{{ old('quan_huyen', $address->quan_huyen) }}" required>
                                @error('quan_huyen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phuong_xa" class="form-label">Phường/Xã</label>
                                <input type="text" class="form-control @error('phuong_xa') is-invalid @enderror" id="phuong_xa" name="phuong_xa" value="{{ old('phuong_xa', $address->phuong_xa) }}" required>
                                @error('phuong_xa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dia_chi_cu_the" class="form-label">Địa chỉ cụ thể</label>
                                <input type="text" class="form-control @error('dia_chi_cu_the') is-invalid @enderror" id="dia_chi_cu_the" name="dia_chi_cu_the" value="{{ old('dia_chi_cu_the', $address->dia_chi_cu_the) }}" required>
                                @error('dia_chi_cu_the')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="mac_dinh" name="mac_dinh" {{ old('mac_dinh', $address->la_dia_chi_mac_dinh) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mac_dinh">
                                        Đặt làm địa chỉ mặc định
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success me-2">Lưu thay đổi</button>
                                <a href="{{ url('/user/profile#tab-addresses') }}" class="btn btn-secondary">Quay lại</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
