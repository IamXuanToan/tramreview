<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginHistory;
use App\Models\AdminSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AuthAdminController extends Controller
{
    //====================================================================================================
    //LOGIN
    //====================================================================================================
    public function showLoginForm()
    {
        return view('backend.login');
    }

    public function login(Request $request)
    {


        $validated = $request->validate([
            'username' => 'required|string|min:5',
            'password' => 'required|min:5',
        ]);

        $ipAddress = $request->ip();

        // Kiểm tra xem người dùng có vượt quá giới hạn đăng nhập không
        if (RateLimiter::tooManyAttempts('admin-login:' . $ipAddress, 5)) {
            // Tính toán thời gian còn lại trước khi có thể thử lại
            $secondsRemaining = RateLimiter::availableIn('admin-login:' . $ipAddress);

            emotify('error', 'Bạn đã đăng nhập sai quá nhiều lần. Vui lòng đăng nhập lại sau ' . $secondsRemaining . ' giây.');

            return back();
        }


        if (auth('admin')->attempt(['username' => $validated['username'], 'password' => $validated['password']])) {

            $admin = auth('admin')->user();

            // Kiểm tra xem admin đã có phiên trong bảng admin_sessions chưa
            $existingSession = AdminSession::where('admin_id', $admin->id)  // Kiểm tra session_id của admin
                ->first();

            if ($existingSession) {
                // Nếu đã có phiên, chỉ cần cập nhật lại thông tin phiên (last_activity, ip_address, user_agent)
                $existingSession->update([
                    'last_activity' => now(),  // Cập nhật thời gian hoạt động cuối cùng
                    'session_id' => session()->getId(),  // Cập nhật thời gian hoạt động cuối cùng
                    'ip_address' => $request->ip(),  // Cập nhật địa chỉ IP
                    'user_agent' => $request->userAgent(),  // Cập nhật user agent
                ]);
            } else {
                // Nếu chưa có phiên, tạo mới một phiên
                AdminSession::create([
                    'admin_id' => $admin->id,
                    'session_id' => session()->getId(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'last_activity' => now(),
                ]);
            }

            // Lưu lịch sử đăng nhập vào bảng admin_login_history
            AdminLoginHistory::create([
                'admin_id' => $admin->id,
                'action' => 'login',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Tạo lại session để ngăn chặn session fixation attacks
            $request->session()->regenerate();

            emotify('success', 'Đăng nhập thành công! Chào mừng ' . $admin->name . ' đến với trang quản trị.');

            // Reset attempts (khi đăng nhập thành công, reset lại số lần thử)
            RateLimiter::clear('admin-login:' . $ipAddress);

            return redirect()->route('admin.dashboard');

        }

        // Nếu đăng nhập không thành công, thông báo lỗi và tăng số lần thử
        RateLimiter::hit('admin-login:' . $ipAddress);

        emotify('error', 'Thông tin đăng nhập sai. Hãy kiểm tra lại mật khẩu.');
        return back()->withInput();
    }

    //====================================================================================================
    //LOGOUT
    //====================================================================================================

    function logout(Request $request): RedirectResponse
    {
        $admin = auth('admin')->user();
        // Lưu lịch sử đăng xuất vào bảng admin_login_history
        AdminLoginHistory::create([
            'admin_id' => $admin->id,
            'action' => 'logout',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        auth()->guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login.form');
    }

}
