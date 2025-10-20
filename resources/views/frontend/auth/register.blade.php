@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/auth.register.css') }}">

<body class="auth-register">
    <div class="container">
        <div class="row justify-content-center">
            <div class="d-flex justify-content-center">
                <div class="auth-card shadow-sm p-4 bg-white rounded">
                    <div class="text-center mb-4">
                        <h1 class="h3 mb-2 fw-bold text-primary">Tạo Tài Khoản Mới</h1>
                        <p class="text-muted">Nhanh chóng và dễ dàng để bắt đầu mua sắm.</p>
                    </div>

                    {{-- Flash messages --}}
                    @include('partials.flash_message')

                    <form method="POST" action="{{ route('register.post') }}" id="registerForm" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="ho_ten" class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ho_ten') is-invalid @enderror"
                                id="ho_ten" name="ho_ten"
                                value="{{ old('ho_ten') }}" required
                                placeholder="Nhập họ tên đầy đủ">
                            @error('ho_ten')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email"
                                value="{{ old('email') }}" required
                                placeholder="Nhập email">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="so_dien_thoai" class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('so_dien_thoai') is-invalid @enderror"
                                id="so_dien_thoai" name="so_dien_thoai"
                                value="{{ old('so_dien_thoai') }}" required
                                placeholder="Nhập số điện thoại">
                            @error('so_dien_thoai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Mật khẩu <span class="text-danger">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required minlength="6"
                                    placeholder="Tối thiểu 6 ký tự">
                                <span class="toggle-password" id="togglePassword"><i class="fas fa-eye"></i></span>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control"
                                    id="password_confirmation" name="password_confirmation"
                                    required minlength="6" placeholder="Nhập lại mật khẩu">
                                <span class="toggle-password" id="toggleConfirmPassword"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="terms-agreement-box p-3 border rounded bg-light">
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
                                    <label class="form-check-label fw-bold" for="agree" style="cursor: pointer; font-size: 15px;">
                                        Tôi đồng ý với
                                        <a href="{{ url('/dieu-khoan-dich-vu') }}" target="_blank" class="text-primary text-decoration-underline">Điều khoản dịch vụ</a> và
                                        <a href="{{ url('/chinh-sach-bao-mat') }}" target="_blank" class="text-primary text-decoration-underline">Chính sách bảo mật</a>.
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <strong>Lưu ý:</strong> Khi đăng ký, bạn đã đồng ý với điều khoản và chính sách của chúng tôi.
                                </small>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Đăng ký</button>
                        </div>
                    </form>

                    <div class="text-center auth-links mt-3">
                        <p class="mb-0 text-muted">
                            Đã có tài khoản?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Đăng nhập</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
@endsection

@push('scripts')
<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const hoTen = document.getElementById('ho_ten').value.trim();
        const email = document.getElementById('email').value.trim();
        const soDienThoai = document.getElementById('so_dien_thoai').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const agree = document.getElementById('agree').checked;

        if (!hoTen || !email || !soDienThoai) {
            alert('Vui lòng điền đầy đủ các trường bắt buộc!');
            e.preventDefault();
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Email không hợp lệ!');
            e.preventDefault();
            return;
        }

        const phoneRegex = /^(\+84|84|0)[3|5|7|8|9][0-9]{8}$/;
        if (!phoneRegex.test(soDienThoai.replace(/\s/g, ''))) {
            alert('Số điện thoại không hợp lệ!');
            e.preventDefault();
            return;
        }

        if (password.length < 6) {
            alert('Mật khẩu phải có ít nhất 6 ký tự!');
            e.preventDefault();
            return;
        }

        if (password !== confirmPassword) {
            alert('Mật khẩu xác nhận không khớp!');
            e.preventDefault();
            return;
        }

        if (!agree) {
            alert('Vui lòng đồng ý với điều khoản dịch vụ!');
            e.preventDefault();
            return;
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.innerHTML = type === 'password' ?
                '<i class="fas fa-eye"></i>' :
                '<i class="fas fa-eye-slash"></i>';
        });

        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        toggleConfirmPassword.addEventListener('click', () => {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            toggleConfirmPassword.innerHTML = type === 'password' ?
                '<i class="fas fa-eye"></i>' :
                '<i class="fas fa-eye-slash"></i>';
        });
    });
</script>
@endpush

<style>
    .password-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-wrapper input {
        flex: 1;
        padding-right: 2.5rem;
    }

    .toggle-password {
        position: absolute;
        right: 0.75rem;
        cursor: pointer;
        color: var(--secondary-color, #6c757d);
        font-size: 1.1rem;
        user-select: none;
    }
</style>
