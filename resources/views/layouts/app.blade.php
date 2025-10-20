<?php
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Khám phá thế giới nước hoa chính hãng với hàng ngàn sản phẩm từ các thương hiệu nổi tiếng. Mua sắm an toàn, giao hàng nhanh chóng.">
    <title>@yield('title', 'Cửa hàng nước hoa')</title>

    <!-- FIX: Thêm CSRF Token meta tag để gửi kèm trong các request AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- CSS Libraries từ CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css" xintegrity="sha512-qveKnGrvOEXLEMfFeokUUawajVRaxNH9aVHCaaVYlo6iSXrTlYURnhPG6iDMJ++SckPKEisMTlaqrQBHcNZHWQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS Tùy Chỉnh -->
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>

<body>
    @if(Auth::user() && Auth::user()->is_admin)
    <nav>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="/admin/brands">Thương hiệu</a></li>
            <li><a href="/admin/banners">Banner</a></li>
            <li><a href="/admin/posts">Bài viết</a></li>
            <li><a href="/admin/comments">Bình luận</a></li>
            {{-- Thêm các mục khác nếu cần --}}
        </ul>
    </nav>
    @endif
    <!-- Vùng chứa cho các thông báo toast -->
    <div id="toast-container"></div>

    <!-- Modal xác nhận tùy chỉnh -->
    <div class="modal-overlay" id="custom-confirm-modal">
        <div class="modal-box">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="modal-title" id="confirm-modal-title">Xác nhận hành động</h3>
            <p class="modal-message" id="confirm-modal-message">Bạn có chắc chắn muốn thực hiện hành động này không?</p>
            <div class="modal-actions">
                <button class="btn-modal btn-modal-cancel" id="confirm-modal-cancel">Hủy bỏ</button>
                <button class="btn-modal btn-modal-confirm" id="confirm-modal-ok">Xác nhận</button>
            </div>
        </div>
    </div>

    <!-- Header -->
    @include('partials.header')

    <!-- Nội dung chính của trang, được nạp từ các view khác -->
    <main class="main-content">
        @include('partials.flash_message')
        @yield('content')
    </main>

    <!-- Footer của trang web -->
    @if(!isset($showFooter) || $showFooter)
    @include('partials.footer')
    @endif

    <!-- JS Libraries từ CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js" xintegrity="sha512-UOJe4paV6hYWBnS0c9GnIRH8PLm2nFK22uhfAvsTIqd3uwnWsVri1OPn5fJYdLtGY3wB2prjXqkKPdZgWjJoAQ==" crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>

    <!-- JavaScript tùy chỉnh -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {

            const App = {
                formatter: new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }),

                init() {
                    this.initSwiperSliders();
                    this.handleHeaderScroll();
                    this.animateOnScroll();
                    this.setupFilterAccordion();
                    this.initPriceSlider();
                    this.handleWishlistButtons();
                    this.handleAddToCartForms();
                    this.handleQuantityUpdaters();
                    this.handleConfirmations();
                    this.initParticles();
                    this.initParallax();
                    // Khởi tạo các chức năng riêng của trang
                    if (document.body.querySelector('.checkout-page')) {
                        this.initCheckoutPage();
                    }
                    if (document.body.querySelector('.account-page')) {
                        this.initAccountPage();
                    }
                    if (document.getElementById('fireworks-canvas')) {
                        this.initThankYouPage();
                    }
                },

                initSwiperSliders() {
                    if (typeof Swiper === 'undefined') return;
                    const createContinuousSlider = (selector, options = {}) => {
                        if (document.querySelector(selector)) {
                            new Swiper(selector, {
                                loop: true,
                                speed: 6000,
                                autoplay: {
                                    delay: 1,
                                    disableOnInteraction: false,
                                    pauseOnMouseEnter: true
                                },
                                allowTouchMove: false,
                                centeredSlides: true, // Thêm để căn giữa banner
                                ...options,
                            });
                        }
                    };
                    createContinuousSlider('.hero-slider', {
                        slidesPerView: 'auto',
                        spaceBetween: 30
                    });
                    createContinuousSlider('.brand-slider', {
                        slidesPerView: 'auto',
                        spaceBetween: 60,
                        allowTouchMove: true,
                        centeredSlides: false,
                        breakpoints: {
                            576: {
                                slidesPerView: 3
                            },
                            768: {
                                slidesPerView: 4
                            },
                            992: {
                                slidesPerView: 5
                            },
                            1200: {
                                slidesPerView: 6
                            }
                        }
                    });
                    const productSliderOptions = {
                        spaceBetween: 24,
                        allowTouchMove: true,
                        centeredSlides: false,
                        breakpoints: {
                            320: {
                                slidesPerView: 1.5,
                                spaceBetween: 16
                            },
                            576: {
                                slidesPerView: 2.5,
                                spaceBetween: 16
                            },
                            992: {
                                slidesPerView: 3.5
                            },
                            1200: {
                                slidesPerView: 4.5
                            }
                        }
                    };
                    createContinuousSlider('.product-slider', productSliderOptions);
                    createContinuousSlider('.sale-product-slider', productSliderOptions);
                },

                handleHeaderScroll() {
                    const header = document.querySelector(".app-header");
                    if (header) {
                        window.addEventListener("scroll", () => header.classList.toggle("scrolled", window.scrollY > 50), {
                            passive: true
                        });
                    }
                },

                animateOnScroll() {
                    const animatedElements = document.querySelectorAll(".product-card, .category-card, .post-card, .auth-card, .footer-column, .checkout-card, .account-content .card, .address-card");
                    if (!("IntersectionObserver" in window)) {
                        animatedElements.forEach(el => el.classList.add('is-visible'));
                        return;
                    }
                    const observer = new IntersectionObserver((entries, obs) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                obs.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.1
                    });
                    animatedElements.forEach(el => {
                        el.classList.add('animated-item');
                        observer.observe(el);
                    });
                },

                setupFilterAccordion() {
                    document.querySelectorAll('.accordion-header').forEach(header => {
                        const body = header.nextElementSibling;
                        if (!body) return;

                        // Function to run after transition ends
                        const onTransitionEnd = () => {
                            if (header.classList.contains('active')) {
                                body.style.overflow = 'visible';
                            }
                        };

                        body.addEventListener('transitionend', onTransitionEnd);

                        // Click event to toggle
                        header.addEventListener('click', function() {
                            const isActive = this.classList.toggle('active');

                            // Set overflow to hidden before animation starts
                            body.style.overflow = 'hidden';

                            if (isActive) {
                                body.style.maxHeight = body.scrollHeight + "px";
                                body.style.paddingTop = '0.75rem';
                            } else {
                                body.style.maxHeight = null;
                                body.style.paddingTop = null;
                            }
                        });

                        // Set initial state for any pre-opened accordions on page load
                        if (header.classList.contains('active')) {
                            body.style.maxHeight = body.scrollHeight + "px";
                            body.style.paddingTop = '0.75rem';
                            body.style.overflow = 'visible'; // Set to visible immediately if already active
                        }
                    });
                },

                initPriceSlider() {
                    if (typeof noUiSlider === 'undefined') return;
                    const sliderEl = document.getElementById('price-slider');
                    if (!sliderEl) return;
                    const fromInput = document.getElementById('price_from');
                    const toInput = document.getElementById('price_to');
                    const lowerLabel = document.getElementById('price-lower');
                    const upperLabel = document.getElementById('price-upper');
                    const startValues = [parseInt(fromInput.value) || 500000, parseInt(toInput.value) || 10000000];
                    noUiSlider.create(sliderEl, {
                        start: startValues,
                        connect: true,
                        step: 50000,
                        range: {
                            'min': 500000,
                            'max': 10000000
                        },
                        format: {
                            to: v => Math.round(v),
                            from: v => Number(v)
                        }
                    });
                    sliderEl.noUiSlider.on('update', (values, handle) => {
                        const input = handle === 0 ? fromInput : toInput;
                        const label = handle === 0 ? lowerLabel : upperLabel;
                        input.value = values[handle];
                        label.innerHTML = this.formatter.format(values[handle]);
                    });
                },

                handleWishlistButtons() {
                    // Dùng event delegation để lắng nghe click trên body
                    document.body.addEventListener('click', (e) => {
                        const btn = e.target.closest('.wishlist-btn');
                        if (!btn) return;

                        e.preventDefault();
                        const productId = btn.dataset.productId;
                        const icon = btn.querySelector('i');
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                        if (!productId) {
                            this.showToast("Không tìm thấy ID sản phẩm.", 'error');
                            return;
                        }

                        // Ngăn double click khi đang xử lý
                        if (btn.disabled) return;
                        btn.disabled = true;

                        fetch('/user/wishlist/toggle', {
                                method: 'POST',
                                credentials: 'same-origin', // QUAN TRỌNG: gửi kèm cookie session
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: 'product_id=' + encodeURIComponent(productId)
                            })
                            .then(res => {
                                if (res.status === 401) {
                                    // Nếu chưa login → chuyển hướng đến trang đăng nhập
                                    window.location.href = '/login';
                                    return;
                                }
                                if (!res.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return res.json();
                            })
                            .then(data => {
                                if (!data) return; // đã redirect thì không xử lý tiếp

                                if (data.status === 'added') {
                                    btn.classList.add('active');
                                    if (icon) {
                                        icon.classList.remove('far');
                                        icon.classList.add('fas');
                                    }
                                    this.showToast(data.message || 'Đã thêm vào yêu thích!', 'success');

                                } else if (data.status === 'removed') {
                                    btn.classList.remove('active');
                                    if (icon) {
                                        icon.classList.remove('fas');
                                        icon.classList.add('far');
                                    }
                                    this.showToast(data.message || 'Đã xóa khỏi yêu thích.', 'success');

                                    // Nếu đang ở trang wishlist, xóa card sản phẩm
                                    const wishlistItemCard = btn.closest('.col-lg-4, .col-md-6');
                                    if (wishlistItemCard && window.location.pathname.includes('wishlist')) {
                                        wishlistItemCard.style.transition = 'opacity 0.3s ease';
                                        wishlistItemCard.style.opacity = '0';
                                        setTimeout(() => wishlistItemCard.remove(), 300);
                                    }

                                } else if (data.error) {
                                    this.showToast(data.error, 'error');
                                }
                            })
                            .catch(err => {
                                console.error('Lỗi Wishlist:', err);
                                this.showToast('Có lỗi xảy ra, vui lòng thử lại.', 'error');
                            })
                            .finally(() => {
                                btn.disabled = false;
                            });
                    });
                },


                handleAddToCartForms() {
                    document.querySelectorAll('.add-to-cart-form').forEach(form => {
                        form.addEventListener('submit', async (e) => {
                            e.preventDefault();
                            const button = form.querySelector('button[type="submit"]');
                            if (!button) return;
                            const buttonTextEl = button.querySelector('span');
                            const buttonIconEl = button.querySelector('i');
                            const originalText = buttonTextEl?.textContent || 'Thêm vào giỏ';
                            const originalIconClass = buttonIconEl?.className || 'fas fa-cart-plus';
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                            button.disabled = true;
                            if (buttonTextEl) buttonTextEl.textContent = 'Đang thêm...';

                            try {
                                const formData = new FormData(form);
                                if (!formData.get('bien_the_id') || formData.get('bien_the_id') === '') {
                                    throw new Error('Vui lòng chọn một biến thể sản phẩm.');
                                }

                                // FIX: Chuyển FormData thành URL-encoded để tương thích với Laravel CSRF
                                const urlEncodedData = new URLSearchParams();
                                for (let [key, value] of formData.entries()) {
                                    urlEncodedData.append(key, value);
                                }

                                const response = await fetch('/cart/add', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/x-www-form-urlencoded',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken
                                    },
                                    body: urlEncodedData.toString()
                                });

                                if (!response.ok) {
                                    if (response.status === 419) {
                                        throw new Error('Phiên làm việc đã hết hạn. Vui lòng tải lại trang.');
                                    }
                                    if (response.status === 401) {
                                        // User is not authenticated, redirect to login page
                                        this.showToast('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.', 'error');
                                        setTimeout(() => {
                                            window.location.href = '/login';
                                        }, 1500);
                                        return;
                                    }
                                    throw new Error('Lỗi từ server: ' + response.statusText);
                                }

                                const data = await response.json();

                                if (data.success) {
                                    this.showToast(data.message || 'Thêm vào giỏ hàng thành công!', 'success');
                                    // FIX: Truy cập đúng key `data.cart.count` để cập nhật số lượng
                                    this.updateCartCount(data.cart.count);

                                    if (buttonIconEl) buttonIconEl.className = 'fas fa-check';
                                    if (buttonTextEl) buttonTextEl.textContent = 'Đã thêm!';

                                    setTimeout(() => {
                                        if (buttonIconEl) buttonIconEl.className = originalIconClass;
                                        if (buttonTextEl) buttonTextEl.textContent = originalText;
                                        button.disabled = false;
                                    }, 2000);

                                } else {
                                    throw new Error(data.message || 'Có lỗi xảy ra.');
                                }
                            } catch (error) {
                                this.showToast(error.message, 'error');
                                if (buttonTextEl) buttonTextEl.textContent = originalText;
                                button.disabled = false;
                            }
                        });
                    });
                },


                handleQuantityUpdaters() {
                    const detailContainer = document.querySelector('.product-info-content');
                    if (detailContainer) {
                        const quantityInput = detailContainer.querySelector('.quantity-input');
                        const priceEl = detailContainer.querySelector('.sale-price, .price');
                        const basePrice = parseFloat(priceEl.dataset.basePrice || priceEl.textContent.replace(/\D/g, ''));

                        priceEl.dataset.basePrice = basePrice;
                        const updateDetailPrice = () => {
                            const quantity = parseInt(quantityInput.value);
                            priceEl.textContent = this.formatter.format(quantity * basePrice);
                        };
                        detailContainer.addEventListener('click', (e) => {
                            if (e.target.closest('.btn-quantity')) setTimeout(updateDetailPrice, 0);
                        });
                        quantityInput.addEventListener('change', updateDetailPrice);
                    }

                    const cartContainer = document.querySelector('.cart-items-list');
                    if (cartContainer) {
                        const updateItem = (input) => {
                            setTimeout(() => this.updateCartItem(input), 50);
                        }
                        cartContainer.addEventListener('change', e => {
                            if (e.target.matches('.quantity-input')) this.updateCartItem(e.target);
                        });
                        cartContainer.addEventListener('click', e => {
                            const btn = e.target.closest('.btn-quantity');
                            if (btn) updateItem(btn.parentElement.querySelector('.quantity-input'));
                        });
                    }
                },

                initCheckoutPage() {
                    this.handleAddressSelector();
                    this.handleCheckoutOptions();
                },

                initAccountPage() {
                    // Hiện tại chưa có JS cụ thể cho trang tài khoản,
                    // nhưng có thể thêm vào đây sau này, ví dụ: xử lý form, modal,...
                },

                initThankYouPage() {
                    const canvas = document.getElementById('fireworks-canvas');
                    if (!canvas) return;

                    const ctx = canvas.getContext('2d');
                    let width = canvas.width = window.innerWidth;
                    let height = canvas.height = window.innerHeight;
                    let fireworks = [];
                    let particles = [];
                    let stopAnimation = false;

                    function Firework(sx, sy, tx, ty) {
                        this.x = sx;
                        this.y = sy;
                        this.sx = sx;
                        this.sy = sy;
                        this.tx = tx;
                        this.ty = ty;
                        this.distanceToTarget = Math.sqrt(Math.pow(tx - sx, 2) + Math.pow(ty - sy, 2));
                        this.distanceTraveled = 0;
                        this.coordinates = [];
                        this.coordinateCount = 3;
                        while (this.coordinateCount--) {
                            this.coordinates.push([this.x, this.y]);
                        }
                        this.angle = Math.atan2(ty - sy, tx - sx);
                        this.speed = 2;
                        this.acceleration = 1.05;
                        this.brightness = Math.random() * 50 + 50;
                    }

                    Firework.prototype.update = function(index) {
                        this.coordinates.pop();
                        this.coordinates.unshift([this.x, this.y]);
                        this.speed *= this.acceleration;
                        let vx = Math.cos(this.angle) * this.speed;
                        let vy = Math.sin(this.angle) * this.speed;
                        this.distanceTraveled = Math.sqrt(Math.pow(this.x - this.sx, 2) + Math.pow(this.y - this.sy, 2));
                        if (this.distanceTraveled >= this.distanceToTarget) {
                            createParticles(this.tx, this.ty);
                            fireworks.splice(index, 1);
                        } else {
                            this.x += vx;
                            this.y += vy;
                        }
                    };

                    Firework.prototype.draw = function() {
                        ctx.beginPath();
                        ctx.moveTo(this.coordinates[this.coordinates.length - 1][0], this.coordinates[this.coordinates.length - 1][1]);
                        ctx.lineTo(this.x, this.y);
                        ctx.strokeStyle = `hsl(${Math.random() * 360}, 100%, ${this.brightness}%)`;
                        ctx.stroke();
                    };

                    function Particle(x, y) {
                        this.x = x;
                        this.y = y;
                        this.coordinates = [];
                        this.coordinateCount = 5;
                        while (this.coordinateCount--) {
                            this.coordinates.push([this.x, this.y]);
                        }
                        this.angle = Math.random() * Math.PI * 2;
                        this.speed = Math.random() * 10 + 3; // Nhanh hơn
                        this.friction = 0.97; // Ít ma sát hơn
                        this.gravity = 1;
                        this.hue = Math.floor(Math.random() * 360);
                        this.brightness = Math.random() * 30 + 70; // Sáng hơn
                        this.alpha = 1;
                        this.decay = Math.random() * 0.02 + 0.01; // Tàn chậm hơn
                    }

                    Particle.prototype.update = function(index) {
                        this.coordinates.pop();
                        this.coordinates.unshift([this.x, this.y]);
                        this.speed *= this.friction;
                        this.x += Math.cos(this.angle) * this.speed;
                        this.y += Math.sin(this.angle) * this.speed + this.gravity;
                        this.alpha -= this.decay;
                        if (this.alpha <= this.decay) {
                            particles.splice(index, 1);
                        }
                    };

                    Particle.prototype.draw = function() {
                        ctx.beginPath();
                        ctx.moveTo(this.coordinates[this.coordinates.length - 1][0], this.coordinates[this.coordinates.length - 1][1]);
                        ctx.lineTo(this.x, this.y);
                        ctx.strokeStyle = `hsla(${this.hue}, 100%, ${this.brightness}%, ${this.alpha})`;
                        ctx.stroke();
                    };

                    function createParticles(x, y) {
                        let particleCount = 100; // Nhiều hạt hơn
                        while (particleCount--) {
                            particles.push(new Particle(x, y));
                        }
                    }

                    function loop() {
                        if (stopAnimation) return;
                        requestAnimationFrame(loop);
                        ctx.globalCompositeOperation = 'destination-out';
                        ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
                        ctx.fillRect(0, 0, width, height);
                        ctx.globalCompositeOperation = 'lighter';
                        let i = fireworks.length;
                        while (i--) {
                            fireworks[i].draw();
                            fireworks[i].update(i);
                        }
                        i = particles.length;
                        while (i--) {
                            particles[i].draw();
                            particles[i].update(i);
                        }
                    }

                    let launchInterval = setInterval(() => {
                        if (fireworks.length < 15) {
                            fireworks.push(new Firework(width / 2, height, Math.random() * width, Math.random() * height / 3));
                        }
                    }, 400); // Bắn thường xuyên hơn

                    // Dừng bắn pháo hoa sau 5 giây
                    setTimeout(() => {
                        clearInterval(launchInterval);
                    }, 5000);

                    // Bắt đầu làm mờ và dừng hoàn toàn sau 6 giây
                    setTimeout(() => {
                        let fadeOutInterval = setInterval(() => {
                            canvas.style.opacity = parseFloat(canvas.style.opacity || 1) - 0.05;
                            if (canvas.style.opacity <= 0) {
                                clearInterval(fadeOutInterval);
                                stopAnimation = true;
                                canvas.style.display = 'none';
                            }
                        }, 50);
                    }, 6000);

                    window.addEventListener('resize', () => {
                        width = canvas.width = window.innerWidth;
                        height = canvas.height = window.innerHeight;
                    });

                    loop();
                },

                handleAddressSelector() {
                    const addressSelect = document.getElementById('addressSelect');
                    if (!addressSelect || typeof savedAddresses === 'undefined') return;

                    addressSelect.addEventListener('change', (e) => {
                        const selectedId = e.target.value;
                        const form = document.getElementById('checkoutForm');
                        if (!selectedId) {
                            form.reset();
                            return;
                        }

                        const selectedAddress = savedAddresses.find(addr => addr.dia_chi_id == selectedId);

                        if (selectedAddress) {
                            form.querySelector('[name="ho_ten"]').value = selectedAddress.ho_ten_nguoi_nhan || '';
                            form.querySelector('[name="so_dien_thoai"]').value = selectedAddress.so_dien_thoai_nguoi_nhan || '';
                            const fullAddress = `${selectedAddress.dia_chi_cu_the}, ${selectedAddress.phuong_xa}, ${selectedAddress.quan_huyen}, ${selectedAddress.tinh_thanh}`;
                            form.querySelector('[name="dia_chi"]').value = fullAddress.trim();
                        }
                    });
                },

                handleCheckoutOptions() {
                    const options = document.querySelectorAll('.checkout-page .checkout-card .form-check');
                    options.forEach(option => {
                        option.addEventListener('click', () => {
                            const radio = option.querySelector('input[type="radio"]');
                            if (radio) {
                                radio.checked = true;
                            }
                        });
                    });
                },

                updateCartItem(inputElement) {
                    const itemCard = inputElement.closest('.cart-item-card');
                    if (!itemCard || !itemCard.dataset.price) return;

                    const pricePerItem = parseFloat(itemCard.dataset.price);
                    const quantity = parseInt(inputElement.value);
                    itemCard.querySelector('.cart-item-total').textContent = this.formatter.format(pricePerItem * quantity);

                    this.updateCartSummary();
                },

                updateCartSummary() {
                    const allItems = document.querySelectorAll('.cart-item-card');
                    let subtotal = 0;
                    allItems.forEach(item => {
                        const totalText = item.querySelector('.cart-item-total').textContent;
                        subtotal += parseFloat(totalText.replace(/[^\d]/g, ''));
                    });

                    const summarySubtotal = document.querySelector('.summary-subtotal');
                    const summaryGrandtotal = document.querySelector('.summary-grandtotal');
                    if (summarySubtotal) summarySubtotal.textContent = this.formatter.format(subtotal);
                    if (summaryGrandtotal) summaryGrandtotal.textContent = this.formatter.format(subtotal);
                },

                showToast(message, type = 'success') {
                    const container = document.getElementById('toast-container');
                    if (!container) return;
                    const toast = document.createElement('div');
                    toast.className = `toast-notification ${type}`;
                    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-times-circle';
                    toast.innerHTML = `<i class="fas ${iconClass} toast-icon"></i><div class="toast-message">${message}</div>`;
                    container.appendChild(toast);
                    setTimeout(() => toast.classList.add('show'), 100);
                    setTimeout(() => {
                        toast.classList.remove('show');
                        toast.addEventListener('transitionend', () => toast.remove());
                    }, 4000); // Tăng thời gian hiển thị thông báo
                },

                updateCartCount(count) {
                    const cartCountElement = document.getElementById('cart-item-count');
                    if (cartCountElement) {
                        const newCount = parseInt(count) || 0;
                        cartCountElement.textContent = newCount;
                        cartCountElement.style.transform = 'scale(1.3)';
                        setTimeout(() => cartCountElement.style.transform = 'scale(1)', 150);
                        cartCountElement.style.display = newCount > 0 ? 'flex' : 'none';
                    }
                },

                handleConfirmations() {
                    document.body.addEventListener('click', async (e) => {
                        const confirmTrigger = e.target.closest('[data-confirm]');
                        if (!confirmTrigger) return;

                        e.preventDefault();

                        const message = confirmTrigger.dataset.confirm || "Bạn có chắc chắn?";
                        const title = confirmTrigger.dataset.confirmTitle || "Xác nhận hành động";

                        const isConfirmed = await this.showCustomConfirm(message, title);

                        if (isConfirmed) {
                            if (confirmTrigger.tagName === 'BUTTON' && confirmTrigger.closest('form')) {
                                confirmTrigger.closest('form').submit();
                            } else if (confirmTrigger.tagName === 'A' && confirmTrigger.href) {
                                window.location.href = confirmTrigger.href;
                            }
                        }
                    });
                },

                showCustomConfirm(message, title) {
                    return new Promise((resolve) => {
                        const modal = document.getElementById('custom-confirm-modal');
                        const titleEl = document.getElementById('confirm-modal-title');
                        const messageEl = document.getElementById('confirm-modal-message');
                        const okBtn = document.getElementById('confirm-modal-ok');
                        const cancelBtn = document.getElementById('confirm-modal-cancel');

                        titleEl.textContent = title;
                        messageEl.textContent = message;

                        modal.classList.add('show');

                        const cleanup = () => {
                            modal.classList.remove('show');
                            okBtn.replaceWith(okBtn.cloneNode(true));
                            cancelBtn.replaceWith(cancelBtn.cloneNode(true));
                        };

                        okBtn.addEventListener('click', () => {
                            cleanup();
                            resolve(true);
                        });

                        cancelBtn.addEventListener('click', () => {
                            cleanup();
                            resolve(false);
                        });
                    });
                },



                initParallax() {
                    const hero = document.querySelector('.hero-section.parallax-hero');
                    if (!hero) return;

                    let ticking = false;

                    function updateParallax() {
                        const scrolled = window.pageYOffset;
                        const rate = scrolled * -0.5;
                        hero.style.transform = `translateY(${rate}px)`;
                        ticking = false;
                    }

                    window.addEventListener('scroll', () => {
                        if (!ticking) {
                            requestAnimationFrame(updateParallax);
                            ticking = true;
                        }
                    }, {
                        passive: true
                    });
                }
            };

            window.App = App; // Expose App globally

            App.init();
        });
    </script>
    @stack('scripts')
</body>

</html>
