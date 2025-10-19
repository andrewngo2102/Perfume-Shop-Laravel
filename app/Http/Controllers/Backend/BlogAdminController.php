<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogAdminController extends Controller
{
    /**
     * Danh sách bài viết + bộ lọc
     */
    public function index(Request $request)
    {
        $query = Post::withCount('comments');

        if ($request->filled('status')) {
            $query->where('trang_thai', (int) $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('tieu_de', 'like', "%$keyword%")
                  ->orWhere('tac_gia', 'like', "%$keyword%");
            });
        }

        $posts = $query->orderByDesc('ngay_dang')->get();

        return view('backend.posts.index', [
            'title' => 'Quản lý bài viết',
            'posts' => $posts,
        ]);
    }

    /**
     * Form tạo bài viết
     */
    public function create()
    {
        return view('backend.posts.create', [
            'title' => 'Thêm bài viết',
        ]);
    }

    /**
     * Lưu bài viết mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'tieu_de'  => 'required|string|max:255',
            'noi_dung' => 'required|string',
            'hinh_anh' => 'nullable|string|max:255',
        ]);

        Post::create([
            'tieu_de'          => $request->tieu_de,
            'noi_dung'         => $request->noi_dung,
            'hinh_anh'         => $request->hinh_anh,
            'tac_gia'          => $request->tac_gia ?? (session('user.name') ?? 'Admin'),
            'trang_thai'       => $request->trang_thai ?? 1,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'ngay_dang'        => now(),
        ]);

        return redirect('/admin/posts')->with('success', 'Đã thêm bài viết mới.');
    }

    /**
     * Form chỉnh sửa bài viết
     */
    public function edit($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return redirect('/admin/posts')->withErrors(['error' => 'Không tìm thấy bài viết.']);
        }

        return view('backend.posts.edit', [
            'title' => 'Chỉnh sửa bài viết',
            'post'  => $post,
        ]);
    }

    /**
     * Cập nhật bài viết
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tieu_de'  => 'required|string|max:255',
            'noi_dung' => 'required|string',
            'hinh_anh' => 'nullable|string|max:255',
        ]);

        $post = Post::find($id);
        if (!$post) {
            return redirect('/admin/posts')->withErrors(['error' => 'Không tìm thấy bài viết.']);
        }

        $post->update([
            'tieu_de'          => $request->tieu_de,
            'noi_dung'         => $request->noi_dung,
            'hinh_anh'         => $request->hinh_anh,
            'tac_gia'          => $request->tac_gia ?? (session('user.name') ?? 'Admin'),
            'trang_thai'       => $request->trang_thai ?? 1,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect('/admin/posts')->with('success', 'Đã cập nhật bài viết.');
    }

    /**
     * Xóa bài viết + bình luận liên quan
     */
    public function delete($id)
    {
        $post = Post::find($id);

        if ($post) {
            // Xóa bình luận liên quan
            Comment::where('bai_viet_id', $id)->delete();
            $post->delete();
        }

        return redirect('/admin/posts')->with('success', 'Đã xóa bài viết.');
    }

    /**
     * Danh sách bình luận (toàn hệ thống hoặc theo bài viết)
     */
    public function comments(Request $request)
    {
        $query = Comment::with(['user', 'post']);

        if ($request->filled('post_id')) {
            $query->where('bai_viet_id', $request->post_id);
        }

        if ($request->filled('status')) {
            $query->where('trang_thai', (int) $request->status);
        }

        $comments = $query->orderByDesc('ngay_binh_luan')->get();

        return view('backend.posts.comments', [
            'title'    => 'Quản lý bình luận',
            'comments' => $comments,
        ]);
    }

    /**
     * Duyệt bình luận
     */
    public function approveComment($id)
    {
        $comment = Comment::find($id);
        if ($comment) {
            $comment->update(['trang_thai' => 1]);
        }

        return redirect('/admin/comments')->with('success', 'Đã duyệt bình luận.');
    }

    /**
     * Ẩn bình luận
     */
    public function hideComment($id)
    {
        $comment = Comment::find($id);
        if ($comment) {
            $comment->update(['trang_thai' => 0]);
        }

        return redirect('/admin/comments')->with('success', 'Đã ẩn bình luận.');
    }

    /**
     * Xóa bình luận
     */
    public function deleteComment($id)
    {
        $comment = Comment::find($id);
        if ($comment) {
            $comment->delete();
        }

        return redirect('/admin/comments')->with('success', 'Đã xóa bình luận.');
    }
}
