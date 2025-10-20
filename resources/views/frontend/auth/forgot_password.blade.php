@extends('layouts.app')

@section('content')

<body class="auth-forgot">
    <link rel="stylesheet" href="{{ asset('css/auth.forgot.css') }}">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h1 class="h3 mb-2 fw-bold text-primary">Quên Mật Khẩu</h1>
                        <p class="text-muted">Nhập email của bạn để nhận liên kết đặt lại mật khẩu.</p>
                    </div>

                    <form action="{{ route('password.email') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">Địa chỉ Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control"
                                required
                                placeholder="you@example.com"
                                value="{{ old('email') }}">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Gửi liên kết</button>
                        </div>
                    </form>

                    <div class="text-center auth-links">
                        <p class="mt-3 mb-0 text-muted">
                            Nhớ ra mật khẩu?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Quay lại đăng nhập</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
@endsection
