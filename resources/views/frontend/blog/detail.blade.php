@extends('layouts.app')

@section('title', $title ?? $post->tieu_de ?? 'Chi tiết bài viết')

@section('content')
<div class="container py-5">
    <div class="row gx-lg-5">
        <!-- Main Article Content -->
        <div class="col-lg-8">
            <article class="article-detail">
                <header class="article-header mb-4">
                    <!-- Breadcrumbs -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ \Illuminate\Support\Str::limit($post->tieu_de, 50, '...') }}
                            </li>
                        </ol>
                    </nav>
                    
                    <h1 class="article-title display-5">{{ $post->tieu_de }}</h1>
                    
                    <div class="article-meta text-muted small">
                        <span>Bởi <strong>{{ $post->tac_gia ?? 'Admin' }}</strong></span>
                        <span class="mx-2">&bull;</span>
                        <span>Ngày đăng: {{ \Carbon\Carbon::parse($post->ngay_dang ?? now())->format('d/m/Y') }}</span>
                    </div>
                </header>

                @if (!empty($post->hinh_anh))
                <figure class="article-featured-image mb-4">
                    <img src="{{ $post->hinh_anh }}" alt="{{ $post->tieu_de }}">
                </figure>
                @endif

                <div class="article-content">
                    {!! $post->noi_dung !!}
                </div>
                
                <hr class="my-5">

                <!-- Share Buttons -->
                <div class="share-buttons text-center">
                    <h5 class="mb-3">Chia sẻ bài viết này</h5>
                    <a href="#" class="btn btn-social-icon btn-facebook" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-social-icon btn-twitter" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-social-icon btn-pinterest" aria-label="Share on Pinterest"><i class="fab fa-pinterest"></i></a>
                    <a href="#" class="btn btn-social-icon btn-linkedin" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>

                <!-- Comments Section (Placeholder) -->
                <div class="comments-section mt-5">
                    <h3 class="mb-4">Bình luận</h3>
                    <div class="card">
                        <div class="card-body">
                           <p class="text-muted">Tính năng bình luận đang được phát triển. Vui lòng quay lại sau.</p>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
             <aside class="sidebar-sticky">
                <!-- Related Posts Widget -->
                @if ($relatedPosts && (is_object($relatedPosts) || is_array($relatedPosts)) && (is_object($relatedPosts) ? $relatedPosts->count() > 0 : count($relatedPosts) > 0))
                <div class="sidebar-widget p-4 animated-item">
                    <h5 class="widget-title">Bài viết liên quan</h5>
                    <ul class="latest-posts-modern list-unstyled">
                       @foreach ($relatedPosts as $related)
                        <li class="latest-post-item">
                            <a href="{{ route('blog.show', $related->bai_viet_id) }}">
                                <img src="{{ $related->hinh_anh ?: 'https://placehold.co/100x100/dee2e6/6c757d?text=Thumb' }}" 
                                     alt="{{ $related->tieu_de }}">
                                <div class="post-info">
                                    <span class="post-title">{{ $related->tieu_de }}</span>
                                    <span class="post-date">{{ \Carbon\Carbon::parse($related->ngay_dang ?? now())->format('d/m/Y') }}</span>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </aside>
        </div>
    </div>
</div>
@endsection
