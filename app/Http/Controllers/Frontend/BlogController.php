<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BlogController extends Controller
{
    /**
     * Danh sách bài viết
     */
    public function index()
    {
        $posts = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->paginate(10);

        $categories = Category::orderByDesc('danh_muc_id')
            ->limit(10)
            ->get();

        $latestPosts = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->limit(5)
            ->get();

        // Get featured post (first post or specific featured post)
        $featuredPost = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->first();

        return view('frontend.blog.index', [
            'title'       => 'Tin tức & Blog',
            'posts'       => $posts,
            'categories'  => $categories,
            'latestPosts' => $latestPosts,
            'featuredPost' => $featuredPost,
        ]);
    }

    /**
     * Chi tiết bài viết + danh sách bình luận
     */
    public function detail($bai_viet_id)
    {
        $post = Post::find($bai_viet_id);

        if (!$post) {
            return redirect('/blog')->withErrors(['error' => 'Bài viết không tồn tại.']);
        }

        $comments = Comment::where('bai_viet_id', $bai_viet_id)
            ->where('trang_thai', 1)
            ->orderByDesc('ngay_binh_luan')
            ->get();

        // Lấy bài viết liên quan (cùng tác giả)
        $relatedPosts = Post::where('trang_thai', 1)
            ->where('bai_viet_id', '!=', $bai_viet_id)
            ->where('tac_gia', $post->tac_gia)
            ->orderByDesc('ngay_dang')
            ->limit(5)
            ->get();

        return view('frontend.blog.detail', [
            'title'       => $post->tieu_de,
            'post'        => $post,
            'comments'    => $comments,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Gửi bình luận
     */
    public function addComment(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login')->withErrors(['error' => 'Bạn phải đăng nhập để bình luận.']);
        }

        $request->validate([
            'bai_viet_id' => 'required|integer|exists:bai_viet,bai_viet_id',
            'noi_dung'    => 'required|string|max:1000',
        ]);

        Comment::create([
            'bai_viet_id'   => $request->bai_viet_id,
            'nguoi_dung_id' => Session::get('user.id'),
            'noi_dung'      => htmlspecialchars($request->noi_dung),
            'trang_thai'    => 1,
        ]);

        return redirect('/blog/' . $request->bai_viet_id)
            ->with('success', 'Bình luận của bạn đã được gửi.');
    }

    /**
     * Tìm kiếm bài viết
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return redirect('/blog');
        }

        $posts = Post::where('trang_thai', 1)
            ->where(function($q) use ($query) {
                $q->where('tieu_de', 'LIKE', '%' . $query . '%')
                  ->orWhere('noi_dung', 'LIKE', '%' . $query . '%')
                  ->orWhere('tac_gia', 'LIKE', '%' . $query . '%');
            })
            ->orderByDesc('ngay_dang')
            ->paginate(10);

        $categories = Category::orderByDesc('danh_muc_id')
            ->limit(10)
            ->get();

        $latestPosts = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->limit(5)
            ->get();

        return view('frontend.blog.index', [
            'title'       => 'Tìm kiếm: ' . $query,
            'posts'       => $posts,
            'categories'  => $categories,
            'latestPosts' => $latestPosts,
            'searchQuery' => $query,
        ]);
    }

    /**
     * Hiển thị bài viết theo danh mục
     */
    public function category($danh_muc_id)
    {
        $category = Category::find($danh_muc_id);

        if (!$category) {
            return redirect('/blog')->withErrors(['error' => 'Danh mục không tồn tại.']);
        }

        $posts = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->paginate(10);

        $categories = Category::orderByDesc('danh_muc_id')
            ->limit(10)
            ->get();

        $latestPosts = Post::where('trang_thai', 1)
            ->orderByDesc('ngay_dang')
            ->limit(5)
            ->get();

        return view('frontend.blog.index', [
            'title'       => 'Danh mục: ' . $category->ten_danh_muc,
            'posts'       => $posts,
            'categories'  => $categories,
            'latestPosts' => $latestPosts,
            'currentCategory' => $category,
        ]);
    }
}

