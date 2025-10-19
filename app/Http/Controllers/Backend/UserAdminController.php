<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class UserAdminController extends Controller
{
    /**
     * Danh sách user với bộ lọc
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->select('nguoi_dung.*', DB::raw('GROUP_CONCAT(vai_tro.ten_vai_tro) as roles'))
            ->leftJoin('nguoi_dung_vai_tro', 'nguoi_dung.nguoi_dung_id', '=', 'nguoi_dung_vai_tro.nguoi_dung_id')
            ->leftJoin('vai_tro', 'vai_tro.vai_tro_id', '=', 'nguoi_dung_vai_tro.vai_tro_id')
            ->groupBy(
                'nguoi_dung.nguoi_dung_id',
                'nguoi_dung.ho_ten',
                'nguoi_dung.email',
                'nguoi_dung.so_dien_thoai',
                'nguoi_dung.ngay_tao',
                'nguoi_dung.ngay_cap_nhat',
                'nguoi_dung.trang_thai',
                'nguoi_dung.mat_khau_hash',
                'nguoi_dung.gioi_tinh',
                'nguoi_dung.ngay_sinh',
                'nguoi_dung.anh_dai_dien'
            );

        if ($request->filled('status')) {
            $query->where('nguoi_dung.trang_thai', $request->status);
        }
        if ($request->filled('q')) {
            $kw = $request->q;
            $query->where(function ($q) use ($kw) {
                $q->where('nguoi_dung.ho_ten', 'like', "%$kw%")
                    ->orWhere('nguoi_dung.email', 'like', "%$kw%")
                    ->orWhere('nguoi_dung.so_dien_thoai', 'like', "%$kw%");
            });
        }
        if ($request->filled('role_id')) {
            $query->where('nguoi_dung_vai_tro.vai_tro_id', $request->role_id);
        }
        $users = $query->select('nguoi_dung.*')
            ->groupBy('nguoi_dung.nguoi_dung_id', 'nguoi_dung.ho_ten', 'nguoi_dung.email', 'nguoi_dung.so_dien_thoai', 'nguoi_dung.ngay_tao', 'nguoi_dung.ngay_cap_nhat', 'nguoi_dung.trang_thai', 'nguoi_dung.mat_khau_hash', 'nguoi_dung.gioi_tinh', 'nguoi_dung.ngay_sinh', 'nguoi_dung.anh_dai_dien')
            ->orderByDesc('nguoi_dung.ngay_tao')
            ->get();

        return view('backend.users.index', [
            'title' => 'Quản lý người dùng',
            'users' => $users,
        ]);
    }

    /**
     * Xem chi tiết user
     */
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->withErrors(['error' => 'Không tìm thấy user.']);
        }

        return view('backend.users.show', [
            'title' => 'Chi tiết người dùng',
            'user'  => $user,
        ]);
    }

    /**
     * Form tạo mới user
     */
    public function create()
    {
        return view('backend.users.create', [
            'title' => 'Thêm người dùng',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'  => 'required|email|unique:nguoi_dung,email',
            'ho_ten' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $user = User::create([
            'ho_ten'        => $request->ho_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'mat_khau_hash' => Hash::make($request->password ?? '123456'),
            'trang_thai'    => 1,
            'ngay_tao'      => now(),
            'ngay_cap_nhat' => now(),
        ]);

        return redirect('/admin/users')->with('success', 'Đã thêm user.');
    }

    /**
     * Form sửa user
     */
    public function edit($id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->withErrors(['error' => 'Không tìm thấy user.']);
        }

        $roles = Role::all();

        return view('backend.users.edit', [
            'title' => 'Sửa người dùng',
            'user'  => $user,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'trang_thai' => 'required|in:0,1',
            'vai_tro_id' => 'required|exists:vai_tro,vai_tro_id',
        ]);

        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->withErrors(['error' => 'Không tìm thấy user.']);
        }

        $user->update([
            'ho_ten'        => $request->ho_ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'trang_thai'    => $request->trang_thai ?? 1,
            'ngay_cap_nhat' => now(),
        ]);

        // Sync roles
        $user->roles()->sync([$request->vai_tro_id]);

        return redirect('/admin/users')->with('success', 'Đã cập nhật user.');
    }

    /**
     * Khóa user
     */
    public function block($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->update([
                'trang_thai'    => 0,
                'ngay_cap_nhat' => now(),
            ]);
        }

        return redirect('/admin/users')->with('success', 'User đã bị khóa.');
    }

    /**
     * Mở khóa user
     */
    public function unblock($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->update([
                'trang_thai'    => 1,
                'ngay_cap_nhat' => now(),
            ]);
        }

        return redirect('/admin/users')->with('success', 'User đã được mở khóa.');
    }

    /**
     * Xóa user (nếu chưa có đơn hàng)
     */
    public function delete($id)
    {
        $hasOrder = DB::table('don_hang')->where('nguoi_dung_id', $id)->exists();

        if ($hasOrder) {
            return redirect('/admin/users')->withErrors(['error' => 'Không thể xóa user đã có đơn hàng.']);
        }

        User::destroy($id);

        return redirect('/admin/users')->with('success', 'Đã xóa user.');
    }

    /**
     * Reset mật khẩu user
     */
    public function resetPassword($id)
    {
        $user = User::find($id);
        if ($user) {
            $newPass = '123456';
            $user->update([
                'mat_khau_hash' => Hash::make($newPass),
                'ngay_cap_nhat' => now(),
            ]);

            return redirect("/admin/users/$id/edit")->with('success', "Đã reset mật khẩu về mặc định: $newPass");
        }

        return redirect('/admin/users')->withErrors(['error' => 'Không tìm thấy user.']);
    }
}
