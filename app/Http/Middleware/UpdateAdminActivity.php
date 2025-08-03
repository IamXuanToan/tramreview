<?php

namespace App\Http\Middleware;

use App\Models\AdminSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateAdminActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra xem admin có đang đăng nhập không
        $admin = auth('admin')->user();
        if ($admin) {
            // Cập nhật last_activity của admin trong bảng admin_sessions
            AdminSession::where('admin_id', $admin->id)
                ->update(['last_activity' => now()]);
        }
        return $next($request);
    }
}
