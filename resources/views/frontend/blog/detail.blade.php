@extends('layouts.app')

@section('title', $title ?? $post->tieu_de ?? 'Chi tiết bài viết')

@section('content')

<body class="blog-page">
    <link rel="stylesheet" href="{{ asset('css/auth.forgot.css') }}">

    <div class="container-narrow">
        <div class="post-wrap">

            {{-- Breadcrumbs --}}
            <nav class="breadcrumbs">
                <a href="{{ route('home') }}">Trang chủ</a> /
                <a href="{{ route('blog.index') }}">Blog</a> /
                {{ $post->title }}
            </nav>

            {{-- Tiêu đề --}}
            <h1 class="post-heading">{{ $post->title }}</h1>

            {{-- Meta --}}
            <div class="post-info">
                <span>Bởi {{ $post->author->name ?? 'Admin' }}</span>
                <span>Ngày đăng: {{ optional($post->published_at)->format('d/m/Y') }}</span>
                @if(!empty($post->reading_time))
                <span>{{ $post->reading_time }} phút đọc</span>
                @endif
            </div>

            {{-- Ảnh hero --}}
            @if(!empty($post->image_url))
            <div class="post-hero">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}">
            </div>
            @endif

            {{-- Nội dung bài viết --}}
            <article class="prose">
                {!! $post->content_html ?? nl2br(e($post->content ?? '')) !!}
            </article>

            {{-- Chia sẻ --}}
            <div class="share-row">Chia sẻ bài viết này</div>
            @php
            $shareUrl = urlencode(request()->fullUrl());
            $shareText = urlencode($post->title);
            @endphp
            <div class="share-buttons">
                <a class="btn-circle" target="_blank"
                    href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" aria-label="Chia sẻ Facebook">f</a>
                <a class="btn-circle" target="_blank"
                    href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" aria-label="Chia sẻ X">x</a>
                <a class="btn-circle" target="_blank"
                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" aria-label="Chia sẻ LinkedIn">in</a>
                <a class="btn-circle" href="#comments" aria-label="Đi đến bình luận">→</a>
            </div>

            {{-- Bình luận (placeholder) --}}
            <form action="{{ route('blog.comment') }}" method="POST">
                @csrf
                <input type="hidden" name="bai_viet_id" value="{{ $post->id }}">
                <textarea name="noi_dung" rows="4" required class="form-control" placeholder="Viết bình luận..."></textarea>
                <button type="submit" class="btn btn-primary mt-2">Gửi bình luận</button>
            </form>
        </div>
    </div>
</body>
@endsection
