<footer class="app-footer mt-5" role="contentinfo"">
    <div class="container">
    <div class="footer-main">
        <!-- Cột 1: Logo + mô tả ngắn -->
        <div class="footer-column about">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center mb-3">
                <i class="fas fa-spray-can me-2 text-primary"></i>
                <span class="h5 mb-0">PerfumeShop</span>
            </a>
            <p class="footer-text">
                Cửa hàng nước hoa chính hãng uy tín, mang đến những mùi hương đẳng cấp và sang trọng nhất cho bạn.
            </p>
        </div>

        <!-- Cột 2: Liên kết nhanh -->
        <div class="footer-column links">
            <h5 class="footer-title">Liên kết nhanh</h5>
            <nav aria-label="Liên kết nhanh">
                <ul class="footer-links">
                    <li><a href="{{ url('/about') }}">Về chúng tôi</a></li>
                    <li><a href="{{ url('/faq') }}">Câu hỏi thường gặp</a></li>
                    <li><a href="{{ url('/policy') }}">Chính sách bảo mật</a></li>
                    <li><a href="{{ url('/terms') }}">Điều khoản dịch vụ</a></li>
                </ul>
            </nav>
        </div>

        <!-- Cột 3: Thông tin liên hệ -->
        <div class="footer-column contact">
            <h5 class="footer-title">Liên hệ</h5>
            <ul class="footer-contact">
                <li><i class="fas fa-map-marker-alt"></i><span>123 Đường ABC, Quận 1, TP.HCM</span></li>
                <li><i class="fas fa-phone"></i><span>Hotline: 0987 654 321</span></li>
                <li><i class="fas fa-envelope"></i><span>Email: support@perfumeshop.com</span></li>
            </ul>
        </div>

        <!-- Cột 4: Mạng xã hội -->
        <div class="footer-column social">
            <h5 class="footer-title">Kết nối với chúng tôi</h5>
            <p class="footer-text">Theo dõi PerfumeShop trên mạng xã hội để cập nhật ưu đãi mới nhất.</p>
            <div class="social-links" role="list">
                <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" class="social-link" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>

    <!-- Dòng cuối cùng -->
    <div class="footer-divider" aria-hidden="true"></div>
    <div class="footer-bottom">
        <p class="mb-0">&copy; {{ now()->year }} PerfumeShop – All Rights Reserved.</p>
    </div>
    </div>
    <div id="particles-footer" class="particles-container"></div>
</footer>
