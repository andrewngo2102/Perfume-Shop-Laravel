<footer class="app-footer bg-dark text-light py-5 mt-5">
    <div class="container">
        <div class="row">
            <!-- Cột 1: Logo + mô tả ngắn -->
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="{{ url('/') }}" class="logo d-flex align-items-center mb-3">
                    <i class="fas fa-spray-can me-2 text-primary"></i>
                    <span class="h5 mb-0">PerfumeShop</span>
                </a>
                <p class="mb-0">
                    Cửa hàng nước hoa chính hãng uy tín, mang đến những mùi hương đẳng cấp và sang trọng nhất cho bạn.
                </p>
            </div>

            <!-- Cột 2: Liên kết nhanh -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Liên kết nhanh</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/about') }}" class="text-light text-decoration-none">Về chúng tôi</a></li>
                    <li class="mb-2"><a href="{{ url('/faq') }}" class="text-light text-decoration-none">Câu hỏi thường gặp</a></li>
                    <li class="mb-2"><a href="{{ url('/policy') }}" class="text-light text-decoration-none">Chính sách bảo mật</a></li>
                    <li class="mb-2"><a href="{{ url('/terms') }}" class="text-light text-decoration-none">Điều khoản dịch vụ</a></li>
                </ul>
            </div>

            <!-- Cột 3: Thông tin liên hệ -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Liên hệ</h5>
                <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Đường ABC, Quận 1, TP.HCM</p>
                <p class="mb-2"><i class="fas fa-phone me-2"></i> Hotline: 0987 654 321</p>
                <p class="mb-0"><i class="fas fa-envelope me-2"></i> Email: support@perfumeshop.com</p>
            </div>

            <!-- Cột 4: Mạng xã hội -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Kết nối với chúng tôi</h5>
                <div class="social-links d-flex">
                    <a href="#" class="text-light me-3 fs-4" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-light me-3 fs-4" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light me-3 fs-4" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-light fs-4" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>

        <!-- Dòng cuối cùng -->
        <hr class="my-4">
        <div class="text-center">
            <p class="mb-0">&copy; {{ now()->year }} PerfumeShop – All Rights Reserved.</p>
        </div>
    </div>
    <div id="particles-footer" class="particles-container"></div>
</footer>
