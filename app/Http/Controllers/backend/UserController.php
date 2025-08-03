<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\User;
use App\Models\UserActivitylog;
use Hash;
use Illuminate\Http\Request;
use Session;
use Swis\Laravel\Fulltext\Search;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {

        Session::put("ModuleActive", "user");
    }
    public function index(Request $request)
    {
        $nameModule = "user";
        $nameModuleVietnamese = "người dùng";
        $status = $request->input('status', 'all'); // Mặc định là "all"
        $search = $request->input("search");

        $num_user = 10;

        // Khởi tạo query builder
        $query = User::query();

        // Tìm kiếm full-text
        $userIds = [];
        if ($search) {
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, User::class);
            // Lấy danh sách ID từ kết quả tìm kiếm
            $userIds = $searchResults->pluck('indexable.id')->toArray();
            // Truy vấn lại bằng Query Builder để phân trang
            $query = User::whereIn('id', $userIds);
        }

        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => User::when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->count(),

            'active' => User::when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->where("status", "active")->count(),

            'inactive' => User::when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->where("status", "inactive")->count(),

            'banned' => User::when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->where("status", "banned")->count(),

            'comment_locked' => User::when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->where(function ($query) {
                $query->where('is_comment_locked', true)
                    ->orWhere('comment_locked_until', '>=', now());
            })->count(),

            'trash' => User::onlyTrashed()->when($search, function ($q) use ($userIds) {
                $q->whereIn('id', $userIds);
            })->count(),
        ];

        // Điều kiện khi $status là "comment_locked"
        if ($status == 'comment_locked') {
            $users = $query->where(function ($query) {
                $query->where('is_comment_locked', true)
                    ->orWhere('comment_locked_until', '>=', now());
            })->orderBy("id", "DESC")->paginate($num_user);
        } else {
            // Các trường hợp khác như 'all', 'active', 'banned', 'inactive'
            if ($status != 'all') {
                $users = $query->where("status", $status)->orderBy("id", "DESC")->paginate($num_user);
            } else {
                $users = $query->orderBy("id", "DESC")->paginate($num_user);
            }

            // Điều kiện khi $status là "trash"
            if ($status == "trash" && !$search) {
                $users = User::onlyTrashed()->orderBy("id", "DESC")->paginate($num_user);
            } else if ($status == "trash" && $search) {
                $users = User::onlyTrashed()
                    ->whereIn('id', $userIds)
                    ->latest()
                    ->paginate($num_user);
            }
        }

        return view("backend.user.index", [
            'users' => $users,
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
        return view('backend.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 'active',
            'admin_id' => auth('admin')->user()->id,
        ]);

        if ($user) {
            $new_values = $user->getAttributes();

            unset($new_values['password']);
            unset($new_values['remember_token']);
            unset($new_values['created_at']);
            unset($new_values['deleted_at']);
            unset($new_values['updated_at']);

            $user->addActivityLog($user, 'create', [], $new_values);
            emotify('success', 'Thêm mãng người dùng mới ' . $validated['name'] . ' thành công.');
            return redirect()->route('user.index');
        }

        emotify('error', 'Thêm mãng người dùng mới ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $user = User::findOrFail($id);
        return view('backend.user.show', data: compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $user = User::find($id);

        if (!$user) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('user.index');
        }

        $users = User::all()->groupBy((function ($user) {
            return explode('.', $user->name)[0];
        }));

        // dd($users);

        return view('backend.user.edit', compact('users', 'user'));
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
        $user_id = $request->user_id;
        // Cập nhật đường dẫn avatar trong database
        $user = User::find($user_id);

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar); // Xóa avatar cũ nếu có
        }
        // Tách phần dữ liệu ảnh (loại bỏ tiền tố base64)
        list($type, $imageData) = explode(';', $imageData);
        list(, $imageData) = explode(',', $imageData);
        $imageData = base64_decode($imageData);

        // Tạo tên file theo ID user
        $fileName = 'avatars/' . 'avatar_user_' . $user_id . '.png';

        // Lưu ảnh vào storage/public/avatars
        Storage::disk('public')->put($fileName, $imageData);


        $user->avatar = $fileName;
        $user->save();

        return response()->json([
            'status' => 'success',
            'avatar_url' => asset("storage/$fileName")
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);

        if (!$user) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('user.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|string|max:255',
            'address' => 'required|string',
            'gender' => 'required',
            'date_of_birth' => 'required|date',
            // Validate các trường trạng thái
            'inactive_check_at' => 'nullable|date',
            'comment_locked_until' => 'nullable|date',
        ]);

        // Lưu các giá trị cũ để theo dõi sự thay đổi
        $old_values = $user->getAttributes();
        unset($old_values['password']);
        unset($old_values['remember_token']);
        unset($old_values['created_at']);
        unset($old_values['deleted_at']);
        unset($old_values['updated_at']);

        // Xử lý trạng thái người dùng
        if ($request->has('status')) {
            $status = $request->input('status');
            if ($status == 'inactive') {
                $user->status = 'inactive';
                $validated['inactive_check_at'] = $request->input('inactive_check_at');
                $user->inactive_check_at = $request->input('inactive_check_at');
            } elseif ($status == 'banned') {
                $user->status = 'banned';
                $validated['inactive_check_at'] = null;  // Reset thời gian khóa khi chọn "Khóa tài khoản vĩnh viễn"
            } else {
                $user->status = 'active';
                $validated['inactive_check_at'] = null;  // Reset nếu không phải "Khóa tạm thời"
            }
        }
        $validated['is_comment_locked'] = false;
        $validated['comment_locked_until'] = null;
        // Xử lý trạng thái comment
        if ($request->has('comment_status')) {
            $comment_status = $request->input('comment_status');

            if ($comment_status == 'scheduled') {
                $validated['is_comment_locked'] = false;
                $validated['comment_locked_until'] = $request->input('comment_locked_until');
            } elseif ($comment_status == 'banned') {
                $validated['is_comment_locked'] = true;
                $validated['comment_locked_until'] = null;
            }
        }
      

        // Cập nhật thông tin người dùng
        if ($user->update($validated)) {
            // Lưu các thay đổi nếu có sự thay đổi
            $new_values = $user->getAttributes();
            unset($new_values['password']);
            unset($new_values['remember_token']);
            unset($new_values['created_at']);
            unset($new_values['deleted_at']);
            unset($new_values['updated_at']);

            if ($old_values != $new_values) {
                $user->addActivityLog($user, 'update', $old_values, $new_values);
            }

            emotify('success', 'Cập nhật người dùng ' . $validated['name'] . ' thành công.');
            return redirect()->route('user.index');
        }

        emotify('error', 'Cập nhật người dùng ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $userID)
    {
        //
        $user = User::find($userID);
        if ($user) {
            $old_values = $user->getAttributes();
            unset($old_values['password']);
            unset($old_values['remember_token']);
            unset($old_values['created_at']);
            unset($old_values['deleted_at']);
            unset($old_values['updated_at']);
            $user->delete();

            $user->addActivityLog($user, 'delete', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa người dùng thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa người dùng thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', User::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', User::class)
                ->where('causer_id', auth('admin')->user()->id)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không người dùng truy cập.');
            return redirect()->back();
        }

        return view('backend.user.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }

        return view('backend.user.history_detail', compact('log'));
    }


    public function restore(int $userID)
    {
        //
        $user = User::withTrashed()->find($userID);

        if ($user) {
            $old_values = $user->getAttributes();
            unset($old_values['password']);
            unset($old_values['remember_token']);
            unset($old_values['created_at']);
            unset($old_values['deleted_at']);
            unset($old_values['updated_at']);
            $user->restore();
            $user->addActivityLog($user, 'restore', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục người dùng thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục người dùng thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $userID)
    {
        $user = User::withTrashed()->find($userID);

        if ($user) {
            $old_values = $user->getAttributes();
            unset($old_values['password']);
            unset($old_values['remember_token']);
            unset($old_values['created_at']);
            unset($old_values['deleted_at']);
            unset($old_values['updated_at']);
            $user->forceDelete();
            $user->addActivityLog($user, 'forceDelete', $old_values, []);

            return response()->json([
                "code" => "success",
                "status" => "Xóa người dùng vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa người dùng vĩnh viễn thất bại",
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
                $user = User::find($selected);
                if ($user) {

                    $old_values = $user->getAttributes();
                    unset($old_values['password']);
                    unset($old_values['remember_token']);
                    unset($old_values['created_at']);
                    unset($old_values['deleted_at']);
                    unset($old_values['updated_at']);

                    $user->delete();
                    $user->addActivityLog($user, 'delete', $old_values, []);

                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $user = User::withTrashed()->find($selected);
                if ($user) {
                    $old_values = $user->getAttributes();
                    unset($old_values['password']);
                    unset($old_values['remember_token']);
                    unset($old_values['created_at']);
                    unset($old_values['deleted_at']);
                    unset($old_values['updated_at']);
                    $user->restore();
                    $user->addActivityLog($user, 'restore', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $user = User::withTrashed()->find($selected);
                if ($user) {
                    $old_values = $user->getAttributes();
                    unset($old_values['password']);
                    unset($old_values['remember_token']);
                    unset($old_values['created_at']);
                    unset($old_values['deleted_at']);
                    unset($old_values['updated_at']);
                    $user->forceDelete();
                    $user->addActivityLog($user, 'forceDelete', $old_values, []);
                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $user = User::find($selected);
                if ($user) {
                    $user->status = $action;
                    $user->save();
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

}
