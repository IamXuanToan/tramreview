<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Audit;
use App\Models\Permission;
use App\Models\Role;
use App\Models\UserActivitylog;
use Illuminate\Http\Request;
use Session;

class PermissionController extends Controller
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
        $nameModule = "permission";
        $nameModuleVietnamese = "quyền";
        $status = $request->input('status', 'all'); // Mặc định là "all"

        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => Permission::count(),

            'trash' => Permission::onlyTrashed()->count(),
        ];

        // Phân trang
        $permissions = Permission::all()->groupBy((function ($permission) {
            return explode('.', $permission->name)[0];
        }));

        // Điều kiện khi $status là "trash"
        if ($status == "trash") {
            // Lấy danh sách quyền đã bị xóa mềm
            // $permissions = Permission::onlyTrashed()->latest()->paginate($num_permission);
            $permissions = Permission::onlyTrashed()->get()->groupBy((function ($permission) {
                return explode('.', $permission->name)[0];
            }));
        }

        // Lấy danh sách quyền


        return view("backend.permission.index", [
            'permissions' => $permissions,
            'counts' => $counts,
            'status' => $status,
            'nameModule' => $nameModule,
            'nameModuleVietnamese' => $nameModuleVietnamese,
        ]);


        // dd($permissions);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['guard_name'] = 'admin';

        $permission = Permission::create($validated);

        $new_values['name'] = $validated['name'];
        $new_values['description'] = $validated['description'];
        $new_values['guard_name'] = $validated['guard_name'];

        if ($permission->wasRecentlyCreated) {
            $permission->addActivityLog($permission, 'create', [], $new_values);
        }

        if ($permission) {
            emotify('success', 'Thêm quyền mới ' . $validated['name'] . ' thành công.');
            return redirect()->route('permission.index');
        }

        emotify('error', 'Thêm quyền mới ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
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
        $permission = Permission::find($id);

        if (!$permission) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('permission.index');
        }

        $permissions = Permission::all()->groupBy((function ($permission) {
            return explode('.', $permission->name)[0];
        }));

        // dd($permissions);

        return view('backend.permission.edit', compact('permissions', 'permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $permission = Permission::find($id);

        if (!$permission) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('permission.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['guard_name'] = 'admin';

        $old_values['name'] = $permission->name;
        $old_values['description'] = $permission->description;
        $old_values['guard_name'] = $permission->guard_name;

        $new_values['name'] = $validated['name'];
        $new_values['description'] = $validated['description'];
        $new_values['guard_name'] = $validated['guard_name'];

        if ($permission->update($validated)) {

            if ($old_values != $new_values) {
                $permission->addActivityLog($permission, 'update', $old_values, $new_values);
            }

            emotify('success', 'Cập nhật quyền ' . $validated['name'] . ' thành công.');

            return redirect()->route('permission.index');
        }

        emotify('error', 'Cập nhật quyền ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $permissionID)
    {
        //
        $permission = Permission::find($permissionID);
        if ($permission) {
            $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);

            $permission->delete();

            $permission->addActivityLog($permission, 'delete', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa quyền thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa quyền thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', Permission::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', Permission::class)
                ->where('causer_id', auth('admin')->user()->id)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không quyền truy cập.');
            return redirect()->back();
        }

        return view('backend.permission.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }


        return view('backend.permission.history_detail', compact('log'));
    }


    public function restore(int $permissionID)
    {
        //
        $permission = Permission::withTrashed()->find($permissionID);

        if ($permission) {
            $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);
            $permission->restore();
            $permission->addActivityLog($permission, 'restore', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục quyền thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục quyền thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $permissionID)
    {
        $permission = Permission::withTrashed()->find($permissionID);

        if ($permission) {
            $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);
            $permission->forceDelete();
            $permission->addActivityLog($permission, 'forceDelete', $old_values, []);

            return response()->json([
                "code" => "success",
                "status" => "Xóa quyền vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa quyền vĩnh viễn thất bại",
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
                $permission = Permission::find($selected);
                if ($permission) {

                    $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);

                    $permission->delete();
                    $permission->addActivityLog($permission, 'delete', $old_values, []);

                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $permission = Permission::withTrashed()->find($selected);
                if ($permission) {
                    $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);
                    $permission->restore();
                    $permission->addActivityLog($permission, 'restore', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $permission = Permission::withTrashed()->find($selected);
                if ($permission) {
                    $old_values = $permission->only(['id', 'name', 'description', 'guard_name']);
                    $permission->forceDelete();
                    $permission->addActivityLog($permission, 'forceDelete', $old_values, []);
                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $permission = Permission::find($selected);
                if ($permission) {
                    if ($action !== 'scheduled') {
                        $permission->scheduled_at = null;
                    }
                    $permission->status = $action;
                    $permission->save();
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
