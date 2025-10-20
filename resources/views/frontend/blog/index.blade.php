@extends('layouts.app')

@section('title', $title ?? 'Tin tức & Blog')

@php
use Illuminate\Support\Str;
use Carbon\Carbon;

$resolveImage = function ($path, string $fallback = 'https://placehold.co/800x450?text=Blog') {
if (empty($path)) {
return $fallback;
}

return Str::startsWith($path, ['http://', 'https://'])
? $path
: asset($path);
};
@endphp

@section('content')

<body class="blog-page">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <div class="container-narrow">
        {{-- Hero text ngắn --}}
        <h1 class="blog-title">Blog</h1>
        <p class="blog-hero">
            Khám phá những câu chuyện, xu hướng và bí quyết từ các chuyên gia.
        </p>

        {{-- BÀI NỔI BẬT --}}
        @if(isset($featuredPost) && $featuredPost && $featuredPost->bai_viet_id)
        @php
        $featuredImage = $resolveImage($featuredPost->hinh_anh);
        $featuredDate = $featuredPost->ngay_dang ? Carbon::parse($featuredPost->ngay_dang) : null;
        @endphp
        <a href="{{ route('blog.show', ['bai_viet_id' => $featuredPost->bai_viet_id]) }}" class="post-featured">
            <div class="cover">
                <img src="{{ $featuredImage }}"
                    alt="{{ $featuredPost->tieu_de }}">
            </div>

            <div class="content">
                <span class="badge-hot">Nổi bật</span>
                <h2 class="post-title">{{ $featuredPost->tieu_de }}</h2>

                <div class="post-meta">
                    @if($featuredDate)
                    <span>{{ $featuredDate->format('d/m/Y') }}</span>
                    @endif
                    <span class="dot">Bởi {{ $featuredPost->tac_gia ?? 'Admin' }}</span>
                </div>

                <p class="post-excerpt">
                    {{ Str::limit(strip_tags($featuredPost->noi_dung ?? ''), 150) }}
                </p>

                <span class="read-more">Đọc tiếp →</span>
            </div>
        </a>
        @endif

        {{-- DANH SÁCH BÀI VIẾT KHÁC --}}
        <h3 class="section-title">Bài viết khác</h3>

        <div class="post-grid">
            @forelse($posts as $post)
            @php
            $href = $post->bai_viet_id ? route('blog.show', ['bai_viet_id' => $post->bai_viet_id]) : '#';
            $thumbnail = $resolveImage($post->hinh_anh, 'https://placehold.co/600x400/f8f9fa/343a40?text=Blog');
            $publishedAt = $post->ngay_dang ? Carbon::parse($post->ngay_dang) : null;
            @endphp
            <a href="{{ $href }}" class="post-card">
                <div class="thumb">
                    <img src="{{ $thumbnail }}"
                        alt="{{ $post->tieu_de }}">
                </div>
                <div class="body">
                    <div class="meta">
                        @if($publishedAt)
                        {{ $publishedAt->format('d/m/Y') }}
                        @endif
                    </div>
                    <div class="title">{{ $post->tieu_de }}</div>
                </div>
            </a>
            @empty
            <div class="post-card" style="grid-column: span 12;">
                <div class="body">
                    <div class="title">Chưa có bài viết nào.</div>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Phân trang (nếu có) --}}
        @if(method_exists($posts, 'links'))
        <div style="margin: 1.25rem 0;">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</body>
@endsection
