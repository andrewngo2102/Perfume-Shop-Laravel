<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    /** Hiển thị form đăng nhập */
    public function login()
    {
        return view('frontend.auth.login', ['pageTitle' => 'Đăng nhập tài khoản']);
    }

    /** Xử lý đăng nhập */
    public function doLogin(Request $request)
{
    $credentials = $request->only('email', 'password');

    $user = User::findByEmail($credentials['email']);
    if (!$user) {
        return back()->withErrors(['email' => 'Email không tồn tại!']);
    }

    if ($user->trang_thai == 0) {
        return back()->withErrors(['email' => 'Tài khoản của bạn đã bị khóa!']);
    }

    if (!\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->mat_khau_hash)) {
        return back()->withErrors(['password' => 'Mật khẩu không đúng!']);
    }

    \Illuminate\Support\Facades\Auth::login($user);
    Session::put('user', $user);

    // Kiểm tra vai trò Quản trị viên
    $role = $user->roles()->first()->ten_vai_tro ?? '';
    if ($role === 'Quản trị viên') {
        return redirect('/admin')->with('success', 'Đăng nhập thành công!');
    }

    return redirect('/')->with('success', 'Đăng nhập thành công!');
}
    /** Đăng xuất */
    public function logout()
    {
        Session::forget('user');
        Auth::logout();
        return redirect('/')->with('success', 'Đăng xuất thành công!');
    }

    /** Hiển thị form đăng ký */
    public function register()
    {
        return view('frontend.auth.register', ['pageTitle' => 'Đăng ký tài khoản']);
    }

    /** Xử lý đăng ký */
    public function doRegister(Request $request)
    {
        $request->validate([
            'ho_ten'    => 'required|string|max:255',
            'email'     => 'required|email|unique:nguoi_dung,email',
            'password'  => 'required|min:6|confirmed',
        ]);

        $user = User::createUser([
            'ho_ten'        => $request->ho_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'mat_khau_hash' => $request->password,
            'gioi_tinh'     => $request->gioi_tinh,
            'ngay_sinh'     => $request->ngay_sinh,
            'trang_thai'    => 1,
        ]);

        // Gán role mặc định = 3 (Khách hàng)
        DB::table('nguoi_dung_vai_tro')->insert([
            'nguoi_dung_id' => $user->nguoi_dung_id,
            'vai_tro_id'    => 3
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    /** Hiển thị form quên mật khẩu */
    public function forgotPassword()
    {
        return view('frontend.auth.forgot_password', ['pageTitle' => 'Quên mật khẩu']);
    }

    /** Gửi email reset mật khẩu */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::findByEmail($request->email);
        if (!$user) {
            return back()->withErrors(['email' => 'Email không tồn tại!']);
        }

        $token = bin2hex(random_bytes(32));
        Session::put("reset_tokens.$token", [
            'email'  => $user->email,
            'expire' => time() + 1800
        ]);

        $resetLink = url("/reset-password?token=$token");

        Mail::raw("Click link để đặt lại mật khẩu: $resetLink", function ($message) use ($user) {
            $message->to($user->email)->subject('Yêu cầu đặt lại mật khẩu');
        });

        return back()->with('success', 'Đã gửi link reset mật khẩu đến email của bạn.');
    }

    /** Hiển thị form đặt lại mật khẩu */
    public function resetPassword(Request $request)
    {
        $token = $request->get('token');
        $info = Session::get("reset_tokens.$token");

        if (!$info || $info['expire'] < time()) {
            Session::forget("reset_tokens.$token");
            return redirect('/forgot-password')->withErrors(['token' => 'Token không hợp lệ hoặc đã hết hạn!']);
        }

        return view('frontend.auth.reset_password', compact('token'));
    }

    /** Cập nhật mật khẩu mới */
    public function doResetPassword(Request $request)
    {
        $request->validate(['password' => 'required|min:6|confirmed']);

        $token = $request->input('token');
        $info = Session::get("reset_tokens.$token");

        if (!$info) {
            return redirect('/forgot-password')->withErrors(['token' => 'Token không hợp lệ!']);
        }

        $user = User::findByEmail($info['email']);
        if ($user) {
            $user->update(['mat_khau_hash' => Hash::make($request->password)]);
        }

        Session::forget("reset_tokens.$token");

        return redirect('/login')->with('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }

    /** Hiển thị form đổi mật khẩu */
    public function changePassword()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        return view('frontend.auth.change_password', ['pageTitle' => 'Đổi mật khẩu']);
    }

    /** Xử lý đổi mật khẩu */
    public function doChangePassword(Request $request)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user = User::find(Session::get('user.id'));

        if (!$user || !Hash::check($request->old_password, $user->mat_khau_hash)) {
            return back()->withErrors(['old_password' => 'Mật khẩu cũ không đúng!']);
        }

        $user->update(['mat_khau_hash' => Hash::make($request->new_password)]);

        return redirect('/user/profile')->with('success', 'Đổi mật khẩu thành công!');
    }
}
