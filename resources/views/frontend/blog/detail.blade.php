@extends('layouts.app')

@section('title', $title ?? $post->tieu_de ?? 'Chi tiết bài viết')

@php
use Illuminate\Support\Str;
use Carbon\Carbon;

$resolveImage = function ($path, string $fallback = 'https://placehold.co/960x540?text=Blog') {
if (empty($path)) {
return $fallback;
}

return Str::startsWith($path, ['http://', 'https://'])
? $path
: asset($path);
};

$heroImage = $resolveImage($post->hinh_anh ?? null);
$publishedAt = $post->ngay_dang ? Carbon::parse($post->ngay_dang) : null;
@endphp

@section('content')

<body class="blog-page">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <div class="container-narrow">
        <div class="post-wrap">

            {{-- Breadcrumbs --}}
            <nav class="breadcrumbs">
                <a href="{{ route('home') }}">Trang chủ</a> /
                <a href="{{ route('blog.index') }}">Blog</a> /
                {{ $post->tieu_de }}
            </nav>

            {{-- Tiêu đề --}}
            <h1 class="post-heading">{{ $post->tieu_de }}</h1>

            {{-- Meta --}}
            <div class="post-info">
                <span>Bởi {{ $post->tac_gia ?? 'Admin' }}</span>
                @if($publishedAt)
                <span>Ngày đăng: {{ $publishedAt->format('d/m/Y') }}</span>
                @endif
            </div>

            {{-- Ảnh hero --}}
            @if(!empty($post->hinh_anh))
            <div class="post-hero">
                <img src="{{ $heroImage }}" alt="{{ $post->tieu_de }}">
            </div>
            @endif

            {{-- Nội dung bài viết --}}
            <article class="prose">
                {!! !empty($post->noi_dung) ? $post->noi_dung : '<p>Bài viết đang được cập nhật.</p>' !!}
            </article>

            {{-- Chia sẻ --}}
            <div class="share-row">Chia sẻ bài viết này</div>
            @php
            $shareUrl = urlencode(request()->fullUrl());
            $shareText = urlencode($post->tieu_de);
            @endphp
            <div class="share-buttons">
                <a class="btn-circle" target="_blank"
                    href="#" aria-label="Chia sẻ Facebook"><i class="fab fa-facebook-f"></i></a>
                <a class="btn-circle" target="_blank"
                    href="#" aria-label="Chia sẻ Instagram"><i class="fab fa-instagram"></i></a>
                <a class="btn-circle" target="_blank"
                    href="#" aria-label="Chia sẻ TikTok"><i class="fab fa-tiktok"></i></a>
                <a class="btn-circle" href="#comments" aria-label="Đi đến bình luận">→</a>
            </div>

            {{-- Thông báo --}}
            @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            @if($errors->any())
            <div class="alert alert-danger mt-3">
                {{ $errors->first() }}
            </div>
            @endif

            {{-- Danh sách bình luận --}}
            <div id="comments" class="comment-section mt-4">
                <h2 class="section-title">Bình luận</h2>

                @forelse($comments as $comment)
                @php
                $commentedAt = $comment->ngay_binh_luan ? Carbon::parse($comment->ngay_binh_luan) : null;
                @endphp
                <div class="comment-item">
                    <div class="comment-meta">
                        <strong>{{ $comment->user->ho_ten ?? 'Người dùng ẩn danh' }}</strong>
                        @if($commentedAt)
                        <span>{{ $commentedAt->format('d/m/Y H:i') }}</span>
                        @endif
                    </div>
                    <div class="comment-body">{!! nl2br(e($comment->noi_dung)) !!}</div>
                </div>
                @empty
                <p>Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nhận của bạn!</p>
                @endforelse
            </div>

            {{-- Form bình luận --}}
            <form action="{{ route('blog.comment') }}" method="POST" class="comment-form mt-4">
                @csrf
                <input type="hidden" name="bai_viet_id" value="{{ $post->bai_viet_id }}">
                <textarea name="noi_dung" rows="4" required class="form-control" placeholder="Viết bình luận..."></textarea>
                <button type="submit" class="btn btn-primary mt-2">Gửi bình luận</button>
            </form>

            {{-- Bài viết liên quan --}}
            @if(isset($relatedPosts) && $relatedPosts->count())
            <div class="related-posts">
                <h2 class="section-title">Bài viết liên quan</h2>
                <div class="post-grid">
                    @foreach($relatedPosts as $related)
                    @php
                    $relatedImage = $resolveImage($related->hinh_anh, 'https://placehold.co/400x250?text=Blog');
                    $relatedDate = $related->ngay_dang ? Carbon::parse($related->ngay_dang) : null;
                    @endphp
                    <a href="{{ route('blog.show', ['bai_viet_id' => $related->bai_viet_id]) }}" class="post-card">
                        <div class="thumb">
                            <img src="{{ $relatedImage }}" alt="{{ $related->tieu_de }}">
                        </div>
                        <div class="body">
                            <div class="meta">
                                @if($relatedDate)
                                {{ $relatedDate->format('d/m/Y') }}
                                @endif
                            </div>
                            <div class="title">{{ $related->tieu_de }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</body>
@endsection
