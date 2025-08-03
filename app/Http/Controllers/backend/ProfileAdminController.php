<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminSocialLink;
use App\Models\SocialType;
use App\Notifications\VerifyEmailNotification;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileAdminController extends Controller
{

    //
    public function index()
    {
        $admin = Admin::find(Auth('admin')->user()->id);

        $roles = $admin->getRoleNames();

        $socials = SocialType::where('status', 'public')->get();

        $nameRoles = '';
        foreach ($roles as $role) {
            if ($nameRoles == '') {
                $nameRoles .= $role;
                continue;
            }
            $nameRoles .= ' - ' . $role;

        }

        $socialLinks = $admin->socialLinks;


        return view('backend.profile', compact('admin', 'nameRoles', 'socials', 'socialLinks'));
    }

    public function update(Request $request)
    {
        $admin = Admin::find(auth('admin')->user()->id);
        if (!$admin) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->back();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nickname' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:admins,email,' . $admin->id,
            'gender' => 'required',
            'date_of_birth' => 'required|date',
            'address' => 'required|string|max:255',
            'slogan' => 'required|string|max:255',
            'short_description' => 'required|string',
            'detailed_description' => 'required|string',
        ]);



        $old_values = $admin->only(['id', 'name', 'username', 'nickname', 'email', 'gender', 'date_of_birth', 'address', 'slogan', 'short_description', 'detailed_description']);


        if ($admin->update($validated)) {

            $new_values = $admin->only(['id', 'name', 'username', 'nickname', 'email', 'gender', 'date_of_birth', 'address', 'slogan', 'short_description', 'detailed_description']);

            $socials = $request->socials;
            if (!is_null($socials)) {
                foreach ($socials as $key => $value) {
                    // if (!is_null($value['name']) && !is_null($value['url'])) {
                        $social = SocialType::find($key);
                        if ($social) {
                            $adminSocialLink = AdminSocialLink::where('admin_id', $admin->id)
                                ->where('social_type_id', $social->id)->first();

                            if ($adminSocialLink) {
                                $old_values['social'][$social->id] = [
                                    'social_name' => $adminSocialLink->name,
                                    'url' => $adminSocialLink->url
                                ];
                                $adminSocialLink->name = $value['name'];
                                $adminSocialLink->url = $value['url'];
                                $adminSocialLink->save();
                            } else {
                                AdminSocialLink::create([
                                    'admin_id' => $admin->id,
                                    'social_type_id' => $social->id,
                                    'name' => $value['name'],
                                    'url' => $value['url'],
                                ]);
                            }
                            $new_values['social'][$social->id] = [
                                'social_name' => $value['name'],
                                'url' => $value['url']
                            ];
                        }
                    // }
                }
            }

            $admin->addActivityLog($admin, 'update', $old_values, $new_values);


            emotify('success', 'Cập nhật thông tin thành công.');

            return redirect()->back();
        }

        emotify('error', 'Cập nhật thông tin thất bại.');

        return redirect()->back()->withInput();

    }

    public function updateAvatar(Request $request)
    {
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
        $user = Admin::find(Auth::guard('admin')->id());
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
        // Tạo tên file theo ID user
        $fileName = 'avatars/' . 'avatar_' . Auth::guard('admin')->id() . '_' . $timestamp . '.' . $extension;

        // Lưu ảnh vào storage/public/avatars
        Storage::disk('public')->put($fileName, $imageData);


        $user->avatar = $fileName;
        $user->save();

        return response()->json([
            'status' => 'success',
            'avatar_url' => asset("storage/$fileName")
        ]);
    }

}
