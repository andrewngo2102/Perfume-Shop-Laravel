@extends('layouts.app')

@section('title', $title ?? 'Liên hệ')

@section('content')
<div class="container py-5">
    <h1 class="section-title">{{ $title ?? 'Liên hệ' }}</h1>

    {{-- Hiển thị thông báo thành công --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Hiển thị thông báo lỗi --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <form action="{{ route('contact.store') }}" method="POST" novalidate class="p-4 bg-white rounded shadow-sm">
                @csrf
                <div class="mb-3">
                    <label for="ho_ten" class="form-label fw-semibold">Họ tên</label>
                    <input type="text" class="form-control form-control-lg" id="ho_ten" name="ho_ten"
                           value="{{ old('ho_ten') }}" required placeholder="Nhập họ tên của bạn">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email"
                           value="{{ old('email') }}" required placeholder="Nhập email của bạn">
                </div>
                <div class="mb-3">
                    <label for="so_dien_thoai" class="form-label fw-semibold">Số điện thoại</label>
                    <input type="tel" class="form-control form-control-lg" id="so_dien_thoai" name="so_dien_thoai"
                           value="{{ old('so_dien_thoai') }}" placeholder="Nhập số điện thoại (không bắt buộc)">
                </div>
                <div class="mb-3">
                    <label for="noi_dung" class="form-label fw-semibold">Nội dung</label>
                    <textarea class="form-control form-control-lg" id="noi_dung" name="noi_dung" rows="6"
                              required placeholder="Nhập nội dung liên hệ">{{ old('noi_dung') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg px-4">Gửi liên hệ</button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="p-4 bg-white rounded shadow-sm h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-semibold mb-3">Thông tin liên hệ</h5>
                    <p class="mb-2"><strong>Hotline:</strong> 0123 456 789</p>
                    <p class="mb-2"><strong>Email:</strong> support@perfumeshop.com</p>
                    <p class="mb-4"><strong>Địa chỉ:</strong> 123 Đường Nước Hoa, Quận 1, TP. Hồ Chí Minh</p>
                </div>
                <div>
                    <h5 class="fw-semibold mb-3">Bản đồ cửa hàng</h5>
                    <div class="map-responsive rounded overflow-hidden shadow-sm">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.1234567890123!2d106.70000000000001!3d10.776000000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f0000000001%3A0x123456789abcdef!2sPerfume%20Shop!5e0!3m2!1sen!2s!4v0000000000000"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.map-responsive {
    overflow: hidden;
    padding-bottom: 56.25%;
    position: relative;
    height: 0;
}
.map-responsive iframe {
    left: 0;
    top: 0;
    height: 100%;
    width: 100%;
    position: absolute;
}
</style>
@endsection
