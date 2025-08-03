<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\AdminLoginHistory;
use App\Models\AdminSession;
use App\Models\AdminSocialLink;
use App\Models\Role;
use App\Models\SocialType;
use App\Models\UserActivitylog;
use Hash;
use Illuminate\Http\Request;
use Session;
use Storage;
use Swis\Laravel\Fulltext\Search;

class AdminUserController extends Controller
{
    //
    //
    public function __construct()
    {
        Session::put("ModuleActive", "admin");
    }
    public function index(Request $request)
    {
        $nameModule = "admin-user";
        $nameModuleVietnamese = "Quản trị viên";
        $status = $request->input('status', 'all'); // Mặc định là "all"
        $search = $request->input("search");

        $num_admin = 10;

        // Khởi tạo query builder
        $query = Admin::query();

        // Tìm kiếm full-text
        $adminIds = [];
        if ($search) {
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, Admin::class);
            // Lấy danh sách ID từ kết quả tìm kiếm
            $adminIds = $searchResults->pluck('indexable.id')->toArray();
            // Truy vấn lại bằng Query Builder để phân trang
            $query = Admin::whereIn('id', $adminIds);
        }

        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => Admin::when($search, function ($q) use ($adminIds) {
                $q->whereIn('id', $adminIds);
            })->count(),

            'active' => Admin::when($search, function ($q) use ($adminIds) {
                $q->whereIn('id', $adminIds);
            })->where("status", "active")->count(),

            'banned' => Admin::when($search, function ($q) use ($adminIds) {
                $q->whereIn('id', $adminIds);
            })->where("status", "banned")->count(),

            'active_admin' => AdminSession::when($search, function ($q) use ($adminIds) {
                // Lọc theo adminId nếu có tìm kiếm
                $q->whereIn('admin_id', $adminIds);
            })->where('last_activity', '>=', now()->subMinutes(10))
                ->count(),

            'trash' => Admin::onlyTrashed()->when($search, function ($q) use ($adminIds) {
                $q->whereIn('id', $adminIds);
            })->count(),
        ];

        // Điều kiện khi status là "active_admin"
        if ($status == 'active_admin') {
            // Lấy danh sách admin đang hoạt động (có phiên đăng nhập trong vòng 10 phút gần nhất)
            $activeAdminIds = AdminSession::where('last_activity', '>=', now()->subMinutes(10))
                ->pluck('admin_id')  // Lấy danh sách admin_id của các phiên hoạt động
                ->toArray();

            $admins = $query->whereIn('id', $activeAdminIds) // Chỉ lấy admin có trong danh sách phiên hoạt động
                ->orderBy("id", "DESC")
                ->paginate($num_admin);
        } else {
            // Các trường hợp khác như 'all', 'active', 'banned', 'trash'
            if ($status != 'all') {
                $admins = $query->where("status", $status)->orderBy("id", "DESC")->paginate($num_admin);
            } else {
                $admins = $query->orderBy("id", "DESC")->paginate($num_admin);
            }

            // Điều kiện khi $status là "trash"
            if ($status == "trash" && !$search) {
                $admins = Admin::onlyTrashed()->orderBy("id", "DESC")->paginate($num_admin);
            } else if ($status == "trash" && $search) {
                $admins = Admin::onlyTrashed()
                    ->whereIn('id', $adminIds)
                    ->latest()
                    ->paginate($num_admin);
            }
        }

        return view("backend.admin.index", [
            'admins' => $admins,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
            'nameModule' => $nameModule,
            'nameModuleVietnamese' => $nameModuleVietnamese,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::all();
        return view('backend.admin.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|min:5|max:255|unique:admins,username|regex:/^\S*$/',
            'password' => 'required|string|min:5|max:255|regex:/^\S*$/',
            'roles' => 'required',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'admin_id' => auth('admin')->user()->id,
        ]);

        foreach ($validated['roles'] as $role) {
            $nameRole = Role::find($role);
            if ($nameRole) {
                $admin->assignRole($nameRole->name);
            }
        }

        if ($admin) {
            $new_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);

            $admin->addActivityLog($admin, 'create', [], $new_values);
            // Gửi email xác minh
            emotify('success', 'Thêm mãng xã hội mới ' . $validated['name'] . ' thành công.');
            return redirect()->route('admin.index');
        }

        emotify('error', 'Thêm mãng xã hội mới ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $admin = Admin::find($id);
        if (!$admin) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->back();
        }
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
        return view('backend.admin.show', compact('admin', 'nameRoles', 'socials', 'socialLinks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $admin = Admin::find($id);
        if (!$admin) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->back();
        }

        $socials = SocialType::where('status', 'public')->get();
        $roles = Role::all();
        $socialLinks = $admin->socialLinks;

        return view('backend.admin.edit', compact('admin', 'roles', 'socials', 'socialLinks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $admin = Admin::find($id);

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
            'roles' => 'required',
        ]);

        $old_values = $admin->only(['id', 'name', 'username', 'nickname', 'email', 'gender', 'date_of_birth', 'address', 'slogan', 'short_description', 'detailed_description']);


        if ($admin->update($validated)) {

            $new_values = $admin->only(['id', 'name', 'username', 'nickname', 'email', 'gender', 'date_of_birth', 'address', 'slogan', 'short_description', 'detailed_description']);

            $admin->roles()->detach();
            foreach ($validated['roles'] as $role) {
                $nameRole = Role::find($role);
                if ($nameRole) {
                    $admin->assignRole($nameRole->name);
                }
            }

            $socials = $request->socials;

            if($socials){
                foreach ($socials as $key => $value) {
                    if (!is_null($value['name']) && !is_null($value['url'])) {
                        $social = SocialType::find($key);
                        if ($social) {
                            $adminSocialLink = AdminSocialLink::where('admin_id', $admin->id)
                                ->where('social_type_id', $social->id)->first();
    
                            $old_values['social'][$social->id] = [
                                'social_name' => $adminSocialLink->name,
                                'url' => $adminSocialLink->url
                            ];
    
                            if ($adminSocialLink) {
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
                    }
                }
            }

            $admin->addActivityLog($admin, 'update', $old_values, $new_values);

            emotify('success', 'Cập nhật thông tin thành công.');

            return redirect()->back();
        }

        emotify('error', 'Cập nhật thông tin thất bại.');

        return redirect()->back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $adminID)
    {
        //
        $admin = Admin::find($adminID);
        if ($admin->id == auth('admin')->user()->id || $admin->id == 1) {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Không thể xóa quản trị viên này",
                ]
            );
        }

        if ($admin) {
            $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);

            $admin->delete();

            $admin->addActivityLog($admin, 'delete', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa quản trị viên thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa quản trị viên thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', Admin::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', Admin::class)
                ->where('causer_id', auth('admin')->user()->id)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không quản trị viên truy cập.');
            return redirect()->back();
        }

        return view('backend.admin.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }

        return view('backend.admin.history_detail', compact('log'));
    }


    public function restore(int $adminID)
    {
        //
        $admin = Admin::withTrashed()->find($adminID);

        if ($admin) {
            $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);
            $admin->restore();
            $admin->addActivityLog($admin, 'restore', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục quản trị viên thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục quản trị viên thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $adminID)
    {
        $admin = Admin::withTrashed()->find($adminID);

        if ($admin) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar); // Xóa avatar cũ nếu có
            }

            $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);
            $admin->forceDelete();
            $admin->addActivityLog($admin, 'forceDelete', $old_values, []);


            return response()->json([
                "code" => "success",
                "status" => "Xóa quản trị viên vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa quản trị viên vĩnh viễn thất bại",
            ]);
        }
    }



    // hàm chỉnh sửa action 

    public function updateAction(Request $request)
    {
        // $action = 1;
        $action = $request->action;
        $selecteds = $request->selecteds;
        $error = 0;

        if ($action == "delete") {
            foreach ($selecteds as $selected) {
                $admin = Admin::find($selected);
                if ($admin) {

                    $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);

                    $admin->delete();
                    $admin->addActivityLog($admin, 'delete', $old_values, []);

                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $admin = Admin::withTrashed()->find($selected);
                if ($admin) {
                    $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);
                    $admin->restore();
                    $admin->addActivityLog($admin, 'restore', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $admin = Admin::withTrashed()->find($selected);
                if ($admin) {
                    if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                        Storage::disk('public')->delete($admin->avatar); // Xóa avatar cũ nếu có
                    }
                    $old_values = $admin->only(['id', 'name', 'username', 'status', 'admin_id']);
                    $admin->forceDelete();
                    $admin->addActivityLog($admin, 'forceDelete', $old_values, []);
                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $admin = Admin::find($selected);
                if ($admin) {
                    $admin->status = $action;
                    $admin->save();
                } else {
                    $error = 1;
                }
            }
        }

        if ($error == 0) {
            return response()->json(
                [
                    "code" => "success",
                    "status" => "Thực hiện thay đổi hàng loạt thành công",
                ]
            );
        } else {
            return response()->json(
                [
                    "code" => "error",
                    "status" => "Thực hiện thay đổi hàng loạt thất bại",
                ]
            );
        }

    }

    public function showLoginHistory()
    {
        $loginHistorys = AdminLoginHistory::with('admin') // Optional: Include admin data
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('backend.admin.login-history', compact('loginHistorys'));
    }

}
