<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Audit;
use App\Models\Role;
use App\Models\UserActivitylog;
use Auth;
use Illuminate\Http\Request;
use Session;
use Spatie\Permission\Models\Permission;
use Swis\Laravel\Fulltext\Search;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {

        Session::put("ModuleActive", "permission");
    }
    public function index(Request $request)
    {
        //

        $nameModule = "role";
        $nameModuleVietnamese = "vai trò";
        $status = $request->input('status', 'all'); // Mặc định là "all"
        $search = $request->input("search");

        $num_role = 10;

        // Khởi tạo query builder
        $query = Role::query();

        // Khởi tạo mảng chứa ID của các vai trò
        $roleIds = [];
        if ($search) {
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, Role::class);
            // Lấy danh sách ID từ kết quả tìm kiếm
            $roleIds = $searchResults->pluck('indexable.id')->toArray();
            // Truy vấn lại bằng Query Builder để phân trang
            $query = Role::whereIn('id', $roleIds);
        }


        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => Role::when($search, function ($q) use ($roleIds) {
                $q->whereIn('id', $roleIds);
            })->count(),

            'trash' => Role::onlyTrashed()->when($search, function ($q) use ($roleIds) {
                $q->whereIn('id', $roleIds);
            })->count(),
        ];

        // Phân trang
        $roles = $query->orderBy("id", "DESC")->paginate($num_role);

        // Điều kiện khi $status là "trash"
        if ($status == "trash" && !$search) {
            // Lấy danh sách vai trò đã bị xóa mềm
            $roles = Role::onlyTrashed()->latest()->paginate($num_role);
        } else if ($status == "trash" && $search) {
            // Tìm kiếm Full-text Search trên các vai trò đã bị xóa mềm
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, Role::class);

            // Lấy danh sách ID từ kết quả tìm kiếm
            $roleIds = $searchResults->pluck('indexable.id')->toArray();

            // Truy vấn lại bằng Query Builder với onlyTrashed()
            $roles = Role::onlyTrashed()
                ->whereIn('id', $roleIds)
                ->latest()
                ->paginate($num_role);
        }


        return view("backend.role.index", [
            'roles' => $roles,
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
        $permissions = Permission::all()->groupBy((function ($permission) {
            return explode('.', $permission->name)[0];
        }));

        return view('backend.role.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'required|string',
            'permission_id' => 'required',
        ]);


        // dd($validated['permission_id']);

        $role = Role::create(
            [
                'name' => $validated['name'],
                'description' => $validated['description'],
                'guard_name' => 'admin'
            ]
        );

        if ($role->wasRecentlyCreated) {

            $permissions = Permission::whereIn('id', $validated['permission_id'])->get();

            $role->syncPermissions($permissions);

            // Chuyển danh sách quyền thành mảng ID => Tên
            $listPermissions = $permissions->pluck('name', 'id')->toArray();

            $new_values = $role->only(['id', 'name', 'description', 'guard_name']);
            // dd($new_values);

            $new_values['permissions'] = $listPermissions;

            $role->addActivityLog($role, 'create', [], $new_values);

            emotify('success', 'Thêm mới vai trò thành công.');
            return redirect()->route('role.index');
        }

        emotify('error', 'Thêm mới vai trò thất bại.');
        return redirect()->back()->withInput();
        // dd($request->all());


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $role = Role::find($id);

        if (!$role) {
            emotify('error', 'Vai trò không tồn tại.');
            return redirect()->route('role.index');
        }

        $permissions = Permission::all()->groupBy((function ($permission) {
            return explode('.', $permission->name)[0];
        }));

        return view('backend.role.edit', compact('permissions', 'role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $role = Role::find($id);

        if (!$role) {
            emotify('error', 'Vai trò không tồn tại.');
            return redirect()->route('role.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'permission_id' => 'required',
        ]);

        //Lấy dữ liệu cũ
        $old_values = $role->only(['id', 'name', 'description', 'guard_name']);
        //Lấy tất cả permission có liên kết với role
        $permissionOlds = $role->permissions;
        //Tạo mảng để chứa permissions
        $listPermissionOlds = [];
        //Duyệt để chỉ lấy id và name
        foreach ($permissionOlds as $permissionOld) {
            $listPermissionOlds[$permissionOld->id] = $permissionOld->name;
        }
        //Gắn permissions thêm vào old_values
        $old_values['permissions'] = $listPermissionOlds;

        $role->update(
            [
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]
        );

        if ($role) {
            $permissions = Permission::whereIn('id', $validated['permission_id'])->get();
            $listPermissionNews = [];

            foreach ($permissions as $permission) {
                $listPermissionNews[$permission->id] = $permission->name;
            }

            $new_values = $role->only(['id', 'name', 'description', 'guard_name']);

            $new_values['permissions'] = $listPermissionNews;

            if ($old_values != $new_values) {
                $role->addActivityLog($role, 'update', $old_values, $new_values);
            }

            $role->syncPermissions($permissions);
            emotify('success', 'Cập nhật vai trò thành công.');
            return redirect()->route('role.index');
        }

        emotify('error', 'Cập nhật vai trò thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $roleID)
    {
        //
        $role = Role::find($roleID);

        if ($role->id == 1) {
            return response()->json(
                [
                    "code" => "error",
                    "status" => "Không thể xóa vai trò này.",
                ]
            );
        }

        if ($role) {
            $permissions = $role->permissions();

            $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

            $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

            $old_values['permissions'] = $listPermissionOlds;

            $role->delete();

            $role->addActivityLog($role, 'delete', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa vai trò thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa vai trò thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', Role::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', Role::class)->where('causer_id', auth('admin')->user()->id)->latest()->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không quyền truy cập.');
            return redirect()->back();
        }

        return view('backend.role.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }

        return view('backend.role.history_detail', compact('log'));
    }


    public function restore(int $roleID)
    {
        //

        $role = Role::withTrashed()->find($roleID);

        if ($role) {
            $permissions = $role->permissions();

            $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

            $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

            $old_values['permissions'] = $listPermissionOlds;

            $role->restore();

            $role->addActivityLog($role, 'restore', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục vai trò thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục vai trò thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $roleID)
    {
        $role = Role::withTrashed()->find($roleID);

        if ($role) {
            $permissions = $role->permissions();

            $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

            $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

            $old_values['permissions'] = $listPermissionOlds;

            $role->permissions()->detach();

            $role->forceDelete();

            $role->addActivityLog($role, 'forceDelete', $old_values, []);

            return response()->json([
                "code" => "success",
                "status" => "Xóa vai trò vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa vai trò vĩnh viễn thất bại",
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
                $role = Role::find($selected);
                if ($role) {
                    $permissions = $role->permissions();

                    $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

                    $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

                    $old_values['permissions'] = $listPermissionOlds;

                    $role->delete();

                    $role->addActivityLog($role, 'delete', $old_values, []);

                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $role = Role::withTrashed()->find($selected);
                if ($role) {
                    $permissions = $role->permissions();

                    $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

                    $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

                    $old_values['permissions'] = $listPermissionOlds;

                    $role->restore();

                    $role->addActivityLog($role, 'restore', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $role = Role::withTrashed()->find($selected);
                if ($role) {
                    $permissions = $role->permissions();

                    $listPermissionOlds = $permissions->pluck('name', 'id')->toArray();

                    $old_values = $role->only(['id', 'name', 'description', 'guard_name']);

                    $old_values['permissions'] = $listPermissionOlds;

                    $role->permissions()->detach();

                    $role->forceDelete();

                    $role->addActivityLog($role, 'forceDelete', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $role = Role::find($selected);
                if ($role) {
                    if ($action !== 'scheduled') {
                        $role->scheduled_at = null;
                    }
                    $role->status = $action;
                    $role->save();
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
