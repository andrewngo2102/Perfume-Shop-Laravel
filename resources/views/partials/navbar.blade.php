<header class="admin-header d-flex align-items-center justify-content-between px-4">
    <div class="d-flex align-items-center">
        <button id="sidebar-toggle" class="btn btn-link text-dark me-3">
            <i class="fas fa-bars"></i>
        </button>
        <h5 class="mb-0">{{ $title ?? 'Dashboard' }}</h5>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3">Xin chào, {{ auth()->user()->ho_ten ?? 'Admin' }}</span>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();"
           class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-sign-out-alt me-1"></i> Đăng xuất
        </a>
        <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</header>
