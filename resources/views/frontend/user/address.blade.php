@extends('layouts.app')

@section('title', 'Sổ địa chỉ')

@section('content')
<div class="container">
    <h2>Sổ địa chỉ</h2>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Add new address --}}
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addAddressForm" aria-expanded="false" aria-controls="addAddressForm">
        + Thêm địa chỉ mới
    </button>

    <div class="collapse" id="addAddressForm">
        <form action="{{ route('user.addAddress') }}" method="POST" class="mb-4">
            @csrf
            <div class="mb-3">
                <label for="ho_ten" class="form-label">Họ tên người nhận</label>
                <input type="text" class="form-control" id="ho_ten" name="ho_ten" required>
            </div>
            <div class="mb-3">
                <label for="so_dien_thoai" class="form-label">Số điện thoại người nhận</label>
                <input type="text" class="form-control" id="so_dien_thoai" name="so_dien_thoai" required>
            </div>
            <div class="mb-3">
                <label for="tinh_thanh" class="form-label">Tỉnh/Thành phố</label>
                <input type="text" class="form-control" id="tinh_thanh" name="tinh_thanh" required>
            </div>
            <div class="mb-3">
                <label for="quan_huyen" class="form-label">Quận/Huyện</label>
                <input type="text" class="form-control" id="quan_huyen" name="quan_huyen" required>
            </div>
            <div class="mb-3">
                <label for="phuong_xa" class="form-label">Phường/Xã</label>
                <input type="text" class="form-control" id="phuong_xa" name="phuong_xa" required>
            </div>
            <div class="mb-3">
                <label for="dia_chi_cu_the" class="form-label">Địa chỉ cụ thể</label>
                <input type="text" class="form-control" id="dia_chi_cu_the" name="dia_chi_cu_the" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="mac_dinh" name="mac_dinh">
                <label class="form-check-label" for="mac_dinh">
                    Đặt làm địa chỉ mặc định
                </label>
            </div>
            <button type="submit" class="btn btn-success">Lưu địa chỉ</button>
        </form>
    </div>

    {{-- Address list --}}
    <h3>Danh sách địa chỉ</h3>
    @if(!$addresses || (is_object($addresses) && $addresses->isEmpty()) || (is_array($addresses) && count($addresses) === 0))
        <p>Bạn chưa lưu địa chỉ nào.</p>
    @else
        <ul class="list-group">
            @foreach($addresses as $address)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $address->ho_ten_nguoi_nhan }}</strong><br>
                        {{ $address->so_dien_thoai_nguoi_nhan }}<br>
                        {{ $address->dia_chi_cu_the }}, 
                        {{ $address->phuong_xa }}, 
                        {{ $address->quan_huyen }}, 
                        {{ $address->tinh_thanh }}
                        @if($address->la_dia_chi_mac_dinh)
                            <span class="badge bg-primary ms-2">Mặc định</span>
                        @endif
                    </div>
                    <form action="{{ route('user.deleteAddress', $address->dia_chi_id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
