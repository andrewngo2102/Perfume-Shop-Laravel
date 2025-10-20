@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/auth.login.css') }}">

<body class="auth-login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card shadow-sm p-4 bg-white rounded">
                    <div class="text-center mb-4">
                        <h1 class="h3 mb-2 fw-bold text-primary">Đăng Nhập</h1>
                        <p class="text-muted">Chào mừng bạn quay trở lại!</p>
                    </div>

                    {{-- Flash message --}}
                    @include('partials.flash_message')

                    <form method="POST" action="{{ route('login.post') }}" id="loginForm" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="Nhập email của bạn">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Mật khẩu</label>
                            <input type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                required
                                placeholder="Nhập mật khẩu">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Ghi nhớ tôi</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-decoration-none small">Quên mật khẩu?</a>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Đăng nhập</button>
                        </div>
                    </form>

                    <div class="text-center auth-links mt-3">
                        <p class="mb-0 text-muted">
                            Chưa có tài khoản?
                            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Đăng ký ngay</a>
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
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();

        if (!email) {
            alert('Vui lòng nhập email!');
            e.preventDefault();
            return;
        }

        if (!password) {
            alert('Vui lòng nhập mật khẩu!');
            e.preventDefault();
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Email không hợp lệ!');
            e.preventDefault();
        }
    });
</script>
@endpush
