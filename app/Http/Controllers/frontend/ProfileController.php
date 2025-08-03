<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use RateLimiter;
use Session;
use Storage;

class ProfileController extends Controller
{
    //
    function index()
    {
        // if (!auth()->check()) {
        //     return redirect()->route('login.form');
        // }

        Session::put('ActiveProfile', 'profile');

        $user = User::find(auth()->user()->id);

        return view('frontend.profile.index', compact('user'));

    }

    public function update(Request $request)
    {

        $ipAddress = $request->ip();

        // Kiểm tra xem người dùng có vượt quá giới hạn đăng nhập không
        if (RateLimiter::tooManyAttempts('user-update-profile:' . $ipAddress, 5)) {
            // Tính toán thời gian còn lại trước khi có thể thử lại
            $secondsRemaining = RateLimiter::availableIn('user-update-profile:' . $ipAddress);

            emotify('error', 'Bạn đã cập nhật quá nhiều lần. Vui lòng thử lại sau ' . $secondsRemaining . ' giây.');

            return back();
        }



        $user = User::find(auth()->user()->id);
        if (!$user) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->back();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|max:255|unique:users,email,' . $user->id,
            'gender' => 'required',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
        ]);


        $old_values = $user->getAttributes();
        unset($old_values['password']);
        unset($old_values['remember_token']);
        unset($old_values['created_at']);
        unset($old_values['deleted_at']);
        unset($old_values['updated_at']);

        RateLimiter::hit('user-update-profile:' . $ipAddress);

        if ($user->update($validated)) {
            emotify('success', 'Cập nhật thông tin thành công.');

            $new_values = $user->getAttributes();
            unset($new_values['password']);
            unset($new_values['remember_token']);
            unset($new_values['created_at']);
            unset($new_values['deleted_at']);
            unset($new_values['updated_at']);

            $user->addActivityLogUser($user, 'update', $old_values, $new_values);

            return redirect()->back();
        }



        emotify('error', 'Cập nhật thông tin thất bại.');

        return redirect()->back()->withInput();

    }

    public function updateAvatar(Request $request)
    {

        $ipAddress = $request->ip();

        // Kiểm tra xem người dùng có vượt quá giới hạn đăng nhập không
        if (RateLimiter::tooManyAttempts('user-update-profile-avatar:' . $ipAddress, 5)) {
            // Tính toán thời gian còn lại trước khi có thể thử lại
            $secondsRemaining = RateLimiter::availableIn('user-update-profile-avatar:' . $ipAddress);


            return response()->json(['status' => 'error', 'message' => 'Bạn đã cập nhật quá nhiều lần. Vui lòng thử lại sau ' . $secondsRemaining . ' giây.'], 400);

        }

        RateLimiter::hit('user-update-profile-avatar:' . $ipAddress);

        // Kiểm tra nếu không có ảnh được gửi lên
        if (!$request->avatar) {
            return response()->json(['status' => 'error', 'message' => 'Không có ảnh nào được tải lên!'], 400);
        }

        // Kiểm tra và tạo thư mục avatars bằng Storage
        $avatarDirectory = 'avatars';
        if (!Storage::disk('public')->exists($avatarDirectory)) {
            Storage::disk('public')->makeDirectory($avatarDirectory);
        }

        // Lấy dữ liệu ảnh từ request (Base64)
        $imageData = $request->avatar;

        // Cập nhật đường dẫn avatar trong database
        $user = User::find(Auth::guard()->id());

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar); // Xóa avatar cũ nếu có
        }
        // Tách phần dữ liệu ảnh (loại bỏ tiền tố base64)
        list($type, $imageData) = explode(';', $imageData);
        list(, $imageData) = explode(',', $imageData);
        $imageData = base64_decode($imageData);

        // Lấy phần mở rộng của ảnh từ mimeType
        $mimeType = explode('/', $type)[1]; // Ví dụ: 'image/png' => 'png'
        $extension = $mimeType; // Đặt phần mở rộng từ mime type

        // Tạo tên file theo ID người dùng cộng với timestamp và phần mở rộng của ảnh
        $timestamp = time(); // Lấy timestamp hiện tại
        $fileName = 'avatars/' . 'avatar_user_' . Auth::guard()->id() . '_' . $timestamp . '.' . $extension;


        // Lưu ảnh vào storage/public/avatars
        Storage::disk('public')->put($fileName, $imageData);


        $user->avatar = $fileName;
        $user->save();

        return response()->json([
            'status' => 'success',
            'avatar_url' => asset("storage/$fileName")
        ]);
    }

    function showChangePassForm()
    {
        Session::put('ActiveProfile', 'changePass');
        return view('frontend.profile.change-pass');
    }

    function changePass(Request $request)
    {

        $request->validate([
            'current_password' => 'required|string|min:5|regex:/^\S*$/',
            'new_password' => 'required|string|min:5|confirmed|regex:/^\S*$/',
        ]);

        // Lấy thông tin user hiện tại
        $user = Auth::user();

        // Kiểm tra mật khẩu hiện tại có đúng không
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Cập nhật mật khẩu mới
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        emotify('success', 'Mật khẩu đã được cập nhật thành công.');

        return back();
    }
}
