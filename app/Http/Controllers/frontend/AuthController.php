<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetToken;
use App\Models\User;
use App\Notifications\PasswordResetNotification;
use App\Notifications\VerifyEmailNotification;
use Carbon\Carbon;
use Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Mail;
use Password;
use RateLimiter;
use Spatie\Permission\Models\Role;
use Str;

class AuthController extends Controller
{
    //
    //====================================================================================================
    //LOGIN
    //====================================================================================================
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $ipAddress = $request->ip();

        if (RateLimiter::tooManyAttempts('user-login:' . $ipAddress, 5)) {
            // Tính toán thời gian còn lại trước khi có thể thử lại
            $secondsRemaining = RateLimiter::availableIn('user-login:' . $ipAddress);

            emotify('error', 'Bạn đã đăng nhập sai quá nhiều lần. Vui lòng đăng nhập lại sau ' . $secondsRemaining . ' giây.');

            return back();
        }

        $validated = $request->validate([
            'login' => 'required|string|min:5',
            'password' => 'required|min:5',
        ]);

        $remember = $request->has('remember') ? true : false;

        // Check if the login field is an email or username
        // Kiểm tra xem trường login là email hay username

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (auth()->attempt([$loginField => $validated['login'], 'password' => $validated['password']], $remember)) {

            // Tạo lại session để ngăn chặn session fixation attacks

            $user = auth()->user();
            if (is_null($user->email_verified_at)) {
                RateLimiter::clear('user-login:' . $ipAddress);
                emotify('success', 'Đăng nhập thành công.');
                return redirect()->route('home');
            }

            if ($user->status == 'banned') {
                // Nếu đăng nhập không thành công, thông báo lỗi và tăng số lần thử
                RateLimiter::hit('user-login:' . $ipAddress);
                return redirect()->back()->with([
                    "code" => "error",
                    "message" => "Đăng nhập thất bại.<br> Tài khoản của bạn đã bị khóa vĩnh viễn. <br> Vui lòng liên hệ ADMIN để biết thêm chi tiết!",
                ]);
            }

            if ($user->status == 'inactive') {
                RateLimiter::hit('user-login:' . $ipAddress);
                return redirect()->back()->with([
                    "code" => "error",
                    "message" => "Đăng nhập thất bại.<br> Tài khoản của bạn đã bị khóa tạm thời đến" . $user->inactive_check_at . ". <br> Vui lòng liên hệ ADMIN để biết thêm chi tiết!",
                ]);
            }
            RateLimiter::clear('user-login:' . $ipAddress);

            // Lấy thông tin người dùng đã đăng nhập
            $request->session()->regenerate();
            emotify('success', 'Đăng nhập thành công.');
            return redirect()->route('home');
        }

        RateLimiter::hit('user-login:' . $ipAddress);
        return back()->withInput()->with([
            "code" => "error",
            "message" => "Thông tin đăng nhập chưa đúng.<br> Hãy kiểm tra lại hoặc thử quên mật khẩu.",
        ]);


    }

    //====================================================================================================
    //REGISTER
    //====================================================================================================

    public function showRegisterForm()
    {
        return view('frontend.auth.register');
    }

    public function register(Request $request)
    {


        $validated = $request->validate(
            [
                'name' => 'required|string|min:5',
                'username' => 'required|string|min:5|unique:users,username|regex:/^\S*$/',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:5|confirmed|regex:/^\S*$/',
                'password_confirmation' => 'required|string|min:5',
            ]
        );

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        if ($user) {
            try {
                // Gửi email xác minh
                // $user->notify(new VerifyEmailNotification());
                // Nếu không có lỗi, thông báo thành công
                return redirect()->back()->with([
                    "code" => "success",
                    "message" => "Tạo tài khoản thành công.",
                ]);
            } catch (\Exception $e) {
                // Nếu có lỗi, thông báo thất bại và log lỗi
                return redirect()->back()->with([
                    "code" => "error",
                    "message" => "Tạo tài khoản thất bại",
                ]);
            }
        }

        return back()->withInput()->with([
            "code" => "error",
            "message" => "Tạo tài khoản thất bại",
        ]);
    }


    //====================================================================================================
    //FORGOT PASS
    //====================================================================================================

    public function showForgotPassForm()
    {
        return view('frontend.auth.forgotPass');
    }

    public function forgotPass(Request $request)
    {

        $ipAddress = $request->ip();

        if (RateLimiter::tooManyAttempts('user-forgot:' . $ipAddress, 5)) {
            // Tính toán thời gian còn lại trước khi có thể thử lại
            $secondsRemaining = RateLimiter::availableIn('user-forgot:' . $ipAddress);

            emotify('error', 'Bạn đã đăng nhập sai quá nhiều lần. Vui lòng đăng nhập lại sau ' . $secondsRemaining . ' giây.');

            return back();
        }

        $validated = $request->validate(
            [
                'email' => 'required|email',
            ]
        );

        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            $reset_token = Str::random(60);

            $passwordReset = PasswordResetToken::find($user->email);

            if ($passwordReset) {
                $passwordReset->token = $reset_token;
                $passwordReset->created_at = now();
                $passwordReset->save();
            } else {
                $passwordReset = PasswordResetToken::create([
                    'email' => $user->email,
                    'token' => $reset_token,
                ]);
            }

            $resetPasswordUrl = route('resetPass.form', ['token' => $user->reset_token->token, 'email' => $user->email]);

            $user->notify(new PasswordResetNotification($resetPasswordUrl, $user->name));
            RateLimiter::hit('user-forgot:' . $ipAddress);
            return back()->with([
                "code" => "success",
                "message" => "Đặt lại mật khẩu thành công.<br>Hệ thông đã gửi email đến bạn.<br>Vui lòng kiểm tra email.",
            ]);
        }

        RateLimiter::hit('user-forgot:' . $ipAddress);
        return back()->with([
            "code" => "error",
            "message" => "Đặt lại mật khẩu thất bại.<br> Vui lòng kiểm tra lại!",
        ]);
    }

    //====================================================================================================
    //RESET PASS
    //====================================================================================================

    public function showResetPassForm(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && $user->reset_token) {
            // Kiểm tra xem token có được tạo trong vòng 60 phút hay không
            // Chuyển thời gian tạo token thành đối tượng Carbon
            $tokenCreationTime = Carbon::parse($user->reset_token->created_at);

            // So sánh thời gian tạo token với thời gian hiện tại
            if ($tokenCreationTime->diffInMinutes(now()) > 60) {
                return redirect()->route('login.form');
            }
        }

        return view('frontend.auth.resetPass');
    }

    public function resetPass(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed|regex:/^\S*$/',
            'password_confirmation' => 'required|string|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->reset_token) {
            // Kiểm tra xem token có được tạo trong vòng 60 phút hay không
            // Chuyển thời gian tạo token thành đối tượng Carbon
            $tokenCreationTime = Carbon::parse($user->reset_token->created_at);

            // So sánh thời gian tạo token với thời gian hiện tại
            if ($tokenCreationTime->diffInMinutes(now()) <= 60) {
                // Token hợp lệ, đã được tạo trong vòng 60 phút
                // Tiếp tục xử lý ...

                $user->password = Hash::make($validated['password']);

                $user->save();

                emotify('success', 'Đặt lại mật khẩu thành công');
                return redirect()->route('login.form');
            } else {
                // Token hết hạn
                return redirect()->route('resetPass.form');
            }
        }

        return back()->withInput()->with([
            "code" => "error",
            "message" => "Không tìm thấy người dùng hoặc token không hợp lệ",
        ]);
    }

    //====================================================================================================
    //LOGOUT
    //====================================================================================================

    function logout(Request $request): RedirectResponse
    {
        auth()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }


}
