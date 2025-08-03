<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Hash;
use Illuminate\Http\Request;

class ChangPassAdminController extends Controller
{
    //
    public function show()
    {
        return view('backend.chang_pass');
    }

    public function process(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|regex:/^\S*$/',
            'new_password' => 'required|string|min:5|confirmed|regex:/^\S*$/', // Xác nhận mật khẩu mới
        ]);
        $user = auth('admin')->user();
        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            emotify('error', 'Mật khẩu hiện tại không chính xác.');
            return back()->withInput();
        }

        // Cập nhật mật khẩu mới
        $user->password = Hash::make($request->new_password);
        $user->save();
        emotify('success', 'Thay đổi mật khẩu thành công.');
        return back();
    }
}
