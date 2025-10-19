@extends('layouts.app')

@section('title', $title ?? 'Tin tức & Blog')

@section('content')
<div class="container py-5">
    <header class="blog-page-header text-center mb-5">
        <p class="lead text-muted">
            Khám phá những câu chuyện, xu hướng và bí quyết từ các chuyên gia.
        </p>
    </header>

    @if ($featuredPost)
    <!-- Featured Post Section -->
    <section class="featured-post-section mb-5 animated-item is-visible">
        <div class="card featured-post-card flex-md-row">
            <div class="col-md-6">
                <a href="{{ route('blog.show', $featuredPost->bai_viet_id) }}">
                    <img src="{{ $featuredPost->hinh_anh ?: 'https://placehold.co/800x600/005f73/FFFFFF?text=Perfume' }}"
                         class="featured-post-img"
                         alt="{{ $featuredPost->tieu_de }}">
                </a>
            </div>
            <div class="col-md-6 d-flex flex-column p-4">
                <strong class="d-inline-block mb-2 text-primary">Nổi bật</strong>
                <h3 class="mb-2">
                    <a class="text-dark" href="{{ route('blog.show', $featuredPost->bai_viet_id) }}">
                        {{ $featuredPost->tieu_de }}
                    </a>
                </h3>
                <div class="mb-2 text-muted small">
                    {{ \Carbon\Carbon::parse($featuredPost->ngay_dang ?? now())->format('d/m/Y') }}
                    @if ($featuredPost->tac_gia)
                        <span>&bull; Bởi {{ $featuredPost->tac_gia }}</span>
                    @endif
                </div>
                <p class="card-text mb-auto">
                    {{ \Illuminate\Support\Str::limit(strip_tags($featuredPost->noi_dung), 150, '...') }}
                </p>
                <a href="{{ route('blog.show', $featuredPost->bai_viet_id) }}" class="stretched-link fw-bold mt-3">
                    Đọc tiếp <i class="fas fa-arrow-right fa-sm"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    <div class="row gx-lg-5">
        <!-- Main Content: Articles Grid -->
        <div class="col-lg-8">
            <h2 class="section-title-left">Bài viết khác</h2>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                @forelse ($posts as $post)
                    <div class="col animated-item">
                        <div class="card post-card-modern h-100">
                             <a href="{{ route('blog.show', $post->bai_viet_id) }}" class="post-card-img-link">
                                <img src="{{ $post->hinh_anh ?: 'https://placehold.co/600x400/005f73/FFFFFF?text=Perfume' }}" 
                                     class="card-img-top"
                                     alt="{{ $post->tieu_de }}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="{{ route('blog.show', $post->bai_viet_id) }}">{{ $post->tieu_de }}</a>
                                </h5>
                               <div class="post-meta small text-muted mb-2">
                                   <span>{{ \Carbon\Carbon::parse($post->ngay_dang ?? now())->format('d/m/Y') }}</span>
                                   @if ($post->tac_gia)
                                       <span>&bull; {{ $post->tac_gia }}</span>
                                   @endif
                               </div>
                                <p class="card-text flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->noi_dung), 100, '...') }}
                                </p>
                                <a href="{{ route('blog.show', $post->bai_viet_id) }}" class="btn btn-outline-primary mt-auto align-self-start">
                                    Đọc thêm
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    @if (!$featuredPost)
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle fa-2x mb-3"></i>
                                <p class="mb-0">Hiện chưa có bài viết nào.</p>
                            </div>
                        </div>
                    @endif
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5">
                {{ $posts && (is_object($posts) || is_array($posts)) ? $posts->links('pagination::bootstrap-5') : '' }}
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <aside class="sidebar-sticky">
                <!-- Search Widget -->
                <div class="sidebar-widget p-4 mb-4 animated-item">
                    <h5 class="widget-title">Tìm kiếm</h5>
                    <form action="{{ route('blog.search') }}" method="get">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Nhập từ khóa...">
                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
                
                <!-- Categories Widget -->
                <div class="sidebar-widget p-4 mb-4 animated-item">
                    <h5 class="widget-title">Danh mục</h5>
                    <div class="category-list-modern">
                        @if($categories && (is_object($categories) || is_array($categories)) && (is_object($categories) ? $categories->count() > 0 : count($categories) > 0))
                            @foreach ($categories as $category)
                                <a href="{{ route('blog.category', $category->danh_muc_id) }}" class="category-item">
                                    {{ $category->ten_danh_muc }}
                                </a>
                            @endforeach
                        @else
                            <p class="text-muted small">Không có danh mục nào.</p>
                        @endif
                    </div>
                </div>

                <!-- Latest Posts Widget -->
                <div class="sidebar-widget p-4 animated-item">
                    <h5 class="widget-title">Bài viết mới nhất</h5>
                    <ul class="latest-posts-modern list-unstyled">
                       @if($latestPosts && (is_object($latestPosts) || is_array($latestPosts)) && (is_object($latestPosts) ? $latestPosts->count() > 0 : count($latestPosts) > 0))
                           @foreach ($latestPosts as $latest)
                            <li class="latest-post-item">
                                <a href="{{ route('blog.show', $latest->bai_viet_id) }}">
                                    <img src="{{ $latest->hinh_anh ?: 'https://placehold.co/100x100/dee2e6/6c757d?text=Thumb' }}"
                                         alt="{{ $latest->tieu_de }}">
                                    <div class="post-info">
                                        <span class="post-title">{{ $latest->tieu_de }}</span>
                                        <span class="post-date">{{ \Carbon\Carbon::parse($latest->ngay_dang ?? now())->format('d/m/Y') }}</span>
                                    </div>
                                </a>
                            </li>
                            @endforeach
                        @else
                            <p class="text-muted small">Không có bài viết mới nào.</p>
                        @endif
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
