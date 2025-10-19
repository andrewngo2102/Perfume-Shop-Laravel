<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
{
    $user = auth()->user();

    // Check if the user has a role of "Quản trị viên" via the pivot model
    $isAdmin = \App\Models\UserRole::where('nguoi_dung_id', $user->nguoi_dung_id)
                                    ->whereHas('role', function ($query) {
                                        $query->where('ten_vai_tro', 'Quản trị viên');
                                    })
                                    ->exists();

    if ($isAdmin) {
        return $next($request);
    }

    return redirect('/')->with('error', 'Bạn không có quyền truy cập trang này.');
}

}