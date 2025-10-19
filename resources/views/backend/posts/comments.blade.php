{{-- filepath: resources/views/backend/posts/comments.blade.php --}}
@extends('layouts.app')
@section('title', 'Quản lý bình luận')
@section('content')
<h1>Quản lý bình luận</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Bài viết</th>
            <th>Người bình luận</th>
            <th>Nội dung</th>
            <th>Ngày bình luận</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comments as $comment)
        <tr>
            <td>{{ $comment->post->tieu_de ?? '' }}</td>
            <td>{{ $comment->user->name ?? '' }}</td>
            <td>{{ $comment->noi_dung }}</td>
            <td>{{ $comment->ngay_binh_luan }}</td>
            <td>{{ $comment->trang_thai ? 'Hiện' : 'Ẩn' }}</td>
            <td>
                <form action="/admin/comments/{{ $comment->id }}/approve" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">Duyệt</button>
                </form>
                <form action="/admin/comments/{{ $comment->id }}/hide" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-warning">Ẩn</button>
                </form>
                <form action="/admin/comments/{{ $comment->id }}/delete" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa bình luận này?')">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection