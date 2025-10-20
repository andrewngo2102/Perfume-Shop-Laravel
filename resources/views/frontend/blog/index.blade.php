@extends('layouts.app')

@section('title', $title ?? 'Tin tức & Blog')

@section('content')

<body class="blog-page">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <div class="container-narrow">
        {{-- Hero text ngắn --}}
        <p class="blog-hero">
            Khám phá những câu chuyện, xu hướng và bí quyết từ các chuyên gia.
        </p>

        {{-- BÀI NỔI BẬT --}}
        @if(isset($featured) && $featured && $featured->id)
        <a href="{{ route('blog.show', ['bai_viet_id' => $featured->id]) }}" class="post-featured">
            <div class="cover">
                <img src="{{ $featured->image_url ?? asset('images/placeholder-16x9.jpg') }}"
                    alt="{{ $featured->title }}">
            </div>

            <div class="content">
                <span class="badge-hot">Nổi bật</span>
                <h2 class="post-title">{{ $featured->title }}</h2>

                <div class="post-meta">
                    <span>{{ optional($featured->published_at)->format('d/m/Y') }}</span>
                    <span class="dot">Bởi {{ $featured->author->name ?? 'Admin' }}</span>
                    @if(!empty($featured->reading_time))
                    <span class="dot">{{ $featured->reading_time }} phút đọc</span>
                    @endif
                </div>

                <p class="post-excerpt">
                    {{ $featured->excerpt ?? Str::limit(strip_tags($featured->content_plain ?? ''), 150) }}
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
            $href = $post->id ? route('blog.show', ['bai_viet_id' => $post->id]) : '#';
            @endphp
            <a href="{{ $href }}" class="post-card">
                <div class="thumb">
                    <img src="{{ $post->thumb_url ?? $post->image_url ?? asset('images/placeholder-4x3.jpg') }}"
                        alt="{{ $post->title }}">
                </div>
                <div class="body">
                    <div class="meta">
                        {{ optional($post->published_at)->format('d/m/Y') }}
                        @if(!empty($post->reading_time))
                        • {{ $post->reading_time }} phút đọc
                        @endif
                    </div>
                    <div class="title">{{ $post->title }}</div>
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
    </div>
</body>
@endsection
