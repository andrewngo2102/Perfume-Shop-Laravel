<header class="app-header fixed-top">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Logo bên trái -->
        <a href="{{ url('/') }}" class="logo d-flex align-items-center">
            <i class="fas fa-spray-can me-2"></i>
            <span>PerfumeShop</span>
        </a>

        <!-- Menu điều hướng ở giữa -->
        <nav class="main-nav d-none d-lg-flex" role="navigation" aria-label="Điều hướng chính">
            <ul class="d-flex mb-0">
                <li><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Trang chủ</a></li>
                <li><a href="{{ url('/products') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">Sản phẩm</a></li>
                <li><a href="{{ url('/blog') }}" class="nav-link {{ request()->is('blog*') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact*') ? 'active' : '' }}">Liên hệ</a></li>
            </ul>
        </nav>

        <!-- Search bar giữa header -->
        <div class="search-bar d-none d-md-block position-relative" role="search">
            <div class="d-flex">
                <input type="text" id="search-input" class="form-control" placeholder="Tìm kiếm nước hoa, thương hiệu..." aria-label="Search" autocomplete="off" maxlength="100">
                <button type="button" id="search-btn" class="btn btn-outline-primary" title="Tìm kiếm">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <!-- Autocomplete dropdown -->
            <div id="search-dropdown" class="search-dropdown position-absolute bg-white border rounded shadow-sm" style="display: none; top: 100%; left: 0; right: 0; z-index: 1000; max-height: 400px; overflow-y: auto;">
                <div id="search-loading" class="p-3 text-center" style="display: none;">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                        <span class="visually-hidden">Đang tìm kiếm...</span>
                    </div>
                    <div class="mt-1">Đang tìm kiếm...</div>
                </div>
                <div id="search-no-results" class="p-3 text-center text-muted" style="display: none;">
                    Không tìm thấy sản phẩm nào.
                </div>
                <div id="search-results" class="search-results"></div>
            </div>
        </div>

        <!-- Icon giỏ hàng và yêu thích ở góc phải -->
        <div class="header-icons">
            <a href="{{ url('/cart') }}" class="icon-link position-relative" aria-label="Giỏ hàng">
                <i class="fas fa-shopping-cart modern-icon"></i>
                <span id="cart-count-badge" class="badge bg-danger position-absolute top-0 start-100 translate-middle modern-badge" style="display:none;">0</span>
            </a>

            <a href="{{ url('/user/profile') }}" class="icon-link" aria-label="Tài khoản">
                <i class="fas fa-user modern-icon"></i>
            </a>

            <!-- Hamburger menu cho mobile -->
            <button class="hamburger-menu btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav collapse d-lg-none" id="mobileNav" role="navigation" aria-label="Điều hướng trên di động">
        <div class="container">
            <ul class="list-unstyled mb-0 py-3">
                <li><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Trang chủ</a></li>
                <li><a href="{{ url('/products') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">Sản phẩm</a></li>
                <li><a href="{{ url('/blog') }}" class="nav-link {{ request()->is('blog*') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact*') ? 'active' : '' }}">Liên hệ</a></li>
                <li><a href="{{ url('/user/profile') }}" class="nav-link {{ request()->is('user/profile*') ? 'active' : '' }}">Tài khoản</a></li>
            </ul>

            <!-- Search bar cho mobile -->
            <div class="search-bar-mobile py-3 border-top position-relative" role="search">
                <div class="d-flex">
                    <input type="text" id="search-input-mobile" class="form-control" placeholder="Tìm kiếm nước hoa, thương hiệu..." aria-label="Search" autocomplete="off" maxlength="100">
                    <button type="button" id="search-btn-mobile" class="btn btn-outline-primary" title="Tìm kiếm">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <!-- Autocomplete dropdown cho mobile -->
                <div id="search-dropdown-mobile" class="search-dropdown position-absolute bg-white border rounded shadow-sm" style="display: none; top: 100%; left: 0; right: 0; z-index: 1000; max-height: 300px; overflow-y: auto;">
                    <div id="search-loading-mobile" class="p-3 text-center" style="display: none;">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Đang tìm kiếm...</span>
                        </div>
                        <div class="mt-1">Đang tìm kiếm...</div>
                    </div>
                    <div id="search-no-results-mobile" class="p-3 text-center text-muted" style="display: none;">
                        Không tìm thấy sản phẩm nào.
                    </div>
                    <div id="search-results-mobile" class="search-results"></div>
                </div>
            </div>
        </div>
    </nav>
</header>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Cart count functionality
        async function fetchCartCount() {
            try {
                const response = await fetch("{{ url('/cart/count') }}");
                const data = await response.json();
                const count = data.count || 0;
                const cartCountBadge = document.getElementById('cart-count-badge');
                if (cartCountBadge) {
                    cartCountBadge.textContent = count;
                    cartCountBadge.style.display = count > 0 ? 'inline-flex' : 'none';
                }
            } catch (error) {
                console.error('Failed to fetch cart count:', error);
            }
        }
        fetchCartCount();

        // Search autocomplete functionality
        let searchTimeout;
        let isSearching = false;
        const searchInput = document.getElementById('search-input');
        const searchInputMobile = document.getElementById('search-input-mobile');
        const searchDropdown = document.getElementById('search-dropdown');
        const searchDropdownMobile = document.getElementById('search-dropdown-mobile');
        const searchBtn = document.getElementById('search-btn');
        const searchBtnMobile = document.getElementById('search-btn-mobile');

        // Input validation function
        function validateSearchInput(query) {
            if (!query || typeof query !== 'string') {
                return false;
            }

            const trimmedQuery = query.trim();
            if (trimmedQuery.length < 1) {
                return false;
            }

            if (trimmedQuery.length > 100) {
                return false;
            }

            // Check for potentially harmful characters - only block most dangerous ones
            const dangerousChars = /[<>\"&]/;
            if (dangerousChars.test(trimmedQuery)) {
                return false;
            }

            return true;
        }

        // Function to perform search
        async function performSearch(query, resultsContainer, loadingEl, noResultsEl) {
            console.log('Performing search for:', query); // Debug

            // Validate input
            if (!validateSearchInput(query)) {
                console.log('Invalid query, hiding dropdown'); // Debug
                hideDropdown(resultsContainer);
                return;
            }

            // Prevent multiple simultaneous searches
            if (isSearching) {
                console.log('Search already in progress, skipping...'); // Debug
                return;
            }

            isSearching = true;

            try {
                showLoading(loadingEl);
                hideNoResults(noResultsEl);

                const searchUrl = `{{ url('/products/search') }}?q=${encodeURIComponent(query.trim())}&limit=8`;
                console.log('Search URL:', searchUrl); // Debug

                // Add timeout to prevent hanging requests
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout

                const response = await fetch(searchUrl, {
                    signal: controller.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                clearTimeout(timeoutId);
                console.log('Response status:', response.status); // Debug

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const results = await response.json();
                console.log('Search results:', results); // Debug

                hideLoading(loadingEl);

                if (!results || results.length === 0) {
                    console.log('No results found'); // Debug
                    showNoResults(noResultsEl);
                    return;
                }

                console.log('Displaying results:', results.length); // Debug
                displayResults(results, resultsContainer);

            } catch (error) {
                console.error('Search error:', error);
                hideLoading(loadingEl);

                if (error.name === 'AbortError') {
                    console.log('Search request was aborted'); // Debug
                } else {
                    showNoResults(noResultsEl);
                }
            } finally {
                isSearching = false;
            }
        }

        // Function to display search results
        function displayResults(results, container) {
            container.innerHTML = '';

            results.forEach(product => {
                const productItem = document.createElement('div');
                productItem.className = 'search-result-item d-flex align-items-center p-2 border-bottom hover-bg-light';
                productItem.style.cursor = 'pointer';

                productItem.innerHTML = `
                <img src="${product.image}" alt="${product.name}" class="search-product-image me-3" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                <div class="flex-grow-1">
                    <div class="fw-bold small">${product.name}</div>
                    <div class="text-muted small">${product.brand}</div>
                    <div class="text-primary small">${product.price}</div>
                </div>
            `;

                productItem.addEventListener('click', () => {
                    window.location.href = product.url;
                });

                container.appendChild(productItem);
            });

            showDropdown(container);
        }

        // Helper functions
        function showDropdown(container) {
            container.style.display = 'block';
        }

        function hideDropdown(container) {
            container.style.display = 'none';
        }

        function showLoading(loadingEl) {
            loadingEl.style.display = 'block';
        }

        function hideLoading(loadingEl) {
            loadingEl.style.display = 'none';
        }

        function showNoResults(noResultsEl) {
            noResultsEl.style.display = 'block';
            showDropdown(noResultsEl.closest('.search-dropdown'));
        }

        function hideNoResults(noResultsEl) {
            noResultsEl.style.display = 'none';
        }

        // Event listeners for desktop search
        if (searchInput) {
            console.log('Setting up desktop search listeners'); // Debug

            searchInput.addEventListener('input', (e) => {
                const query = e.target.value;
                console.log('Desktop input event:', query); // Debug

                clearTimeout(searchTimeout);

                // Hide dropdown if query is too short or invalid
                if (!validateSearchInput(query)) {
                    hideDropdown(searchDropdown);
                    return;
                }

                searchTimeout = setTimeout(() => {
                    performSearch(query, searchDropdown, 'search-loading', 'search-no-results');
                }, 300);
            });

            searchInput.addEventListener('focus', () => {
                const query = searchInput.value;
                console.log('Desktop focus event, value length:', query.length); // Debug

                if (validateSearchInput(query)) {
                    performSearch(query, searchDropdown, 'search-loading', 'search-no-results');
                }
            });

            searchInput.addEventListener('blur', () => {
                console.log('Desktop blur event'); // Debug
                setTimeout(() => hideDropdown(searchDropdown), 200);
            });

            // Clear button functionality (if exists)
            const clearBtn = searchInput.parentElement.querySelector('.clear-search');
            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    hideDropdown(searchDropdown);
                    searchInput.focus();
                });
            }
        } else {
            console.log('Desktop search input not found'); // Debug
        }

        // Event listeners for mobile search
        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', (e) => {
                const query = e.target.value;
                clearTimeout(searchTimeout);

                // Hide dropdown if query is too short or invalid
                if (!validateSearchInput(query)) {
                    hideDropdown(searchDropdownMobile);
                    return;
                }

                searchTimeout = setTimeout(() => {
                    performSearch(query, searchDropdownMobile, 'search-loading-mobile', 'search-no-results-mobile');
                }, 300);
            });

            searchInputMobile.addEventListener('focus', () => {
                const query = searchInputMobile.value;

                if (validateSearchInput(query)) {
                    performSearch(query, searchDropdownMobile, 'search-loading-mobile', 'search-no-results-mobile');
                }
            });

            searchInputMobile.addEventListener('blur', () => {
                setTimeout(() => hideDropdown(searchDropdownMobile), 200);
            });

            // Clear button functionality for mobile (if exists)
            const clearBtnMobile = searchInputMobile.parentElement.querySelector('.clear-search');
            if (clearBtnMobile) {
                clearBtnMobile.addEventListener('click', () => {
                    searchInputMobile.value = '';
                    hideDropdown(searchDropdownMobile);
                    searchInputMobile.focus();
                });
            }
        }

        // Search button functionality
        if (searchBtn) {
            searchBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const query = searchInput ? searchInput.value : '';

                console.log('Search button clicked!'); // Debug
                console.log('Query value:', query); // Debug
                console.log('Query length:', query.length); // Debug
                console.log('Validation result:', validateSearchInput(query)); // Debug

                if (validateSearchInput(query)) {
                    console.log('Search button clicked, redirecting to:', query); // Debug
                    window.location.href = `{{ url('/products') }}?search=${encodeURIComponent(query.trim())}`;
                } else {
                    console.log('Search button clicked but invalid query'); // Debug
                    // Show error message or focus input
                    if (searchInput) {
                        searchInput.focus();
                        // You could add a visual feedback here
                    }
                    window.location.href = `{{ url('/products') }}`;
                }
            });
        }

        if (searchBtnMobile) {
            searchBtnMobile.addEventListener('click', (e) => {
                e.preventDefault();
                const query = searchInputMobile ? searchInputMobile.value : '';

                if (validateSearchInput(query)) {
                    console.log('Mobile search button clicked, redirecting to:', query); // Debug
                    window.location.href = `{{ url('/products') }}?search=${encodeURIComponent(query.trim())}`;
                } else {
                    console.log('Mobile search button clicked but invalid query'); // Debug
                    // Show error message or focus input
                    if (searchInputMobile) {
                        searchInputMobile.focus();
                        // You could add a visual feedback here
                    }
                    window.location.href = `{{ url('/products') }}`;
                }
            });
        }

        // Handle Enter key press in search inputs
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = searchInput.value;

                    if (validateSearchInput(query)) {
                        console.log('Enter pressed, redirecting to:', query); // Debug
                        window.location.href = `{{ url('/products') }}?search=${encodeURIComponent(query.trim())}`;
                    } else {
                        console.log('Enter pressed but invalid query'); // Debug
                        // Show error message or focus input
                        searchInput.focus();
                        window.location.href = `{{ url('/products') }}`;
                    }
                }
            });
        }

        if (searchInputMobile) {
            searchInputMobile.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = searchInputMobile.value;

                    if (validateSearchInput(query)) {
                        console.log('Mobile Enter pressed, redirecting to:', query); // Debug
                        window.location.href = `{{ url('/products') }}?search=${encodeURIComponent(query.trim())}`;
                    } else {
                        console.log('Mobile Enter pressed but invalid query'); // Debug
                        // Show error message or focus input
                        searchInputMobile.focus();
                        window.location.href = `{{ url('/products') }}`;
                    }
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-bar')) {
                hideDropdown(searchDropdown);
                hideDropdown(searchDropdownMobile);
            }
        });
    });
</script>
@endpush
