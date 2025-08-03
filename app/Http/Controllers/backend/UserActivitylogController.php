<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\UserActivitylog;
use Illuminate\Http\Request;
use Log;

class UserActivitylogController extends Controller
{
    //
    public function delete($id)
    {
        try {
            $log = UserActivitylog::find($id);

            $log->delete();

            return response()->json([
                'message' => 'Thông báo đã được xóa thành công!',
                'code' => 200
            ], 200);

        } catch (\Exception $e) {
            Log::error('Lỗi khi xóa thông báo: ' . $e->getMessage());

            return response()->json([
                'message' => 'Lỗi khi xóa thông báo!',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function read($id, $route)
    {
        $log = UserActivitylog::where('activitylog_id', $id)
            ->where('admin_id', auth('admin')->user()->id)->first();


        if (!$log) {
            emotify('error', 'Dữ liệu không tồn tại.');
            return redirect()->route($route);
        }

        if ($log->is_read == true) {
            emotify('error', 'Thông báo đã đọc rồi bạn êiiii.');
            return redirect()->route($route);
        }

        $log->is_read = true;

        if ($log->save()) {
            emotify('success', 'Đọc thông báo thành công.');
            return redirect()->route($route);
        }

        emotify('error', 'Đọc thông báo không thành công.');
        return redirect()->route($route);
    }

    public function readAll($model, $route)
    {
        $subject_type = 'App\Models\\' . $model;

        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', $subject_type)->get();
        } else {
            $logs = Activity::where('subject_type', $subject_type)
                ->where('causer_id', $curentAdmin->id)
                ->get();
        }

        if ($logs->isEmpty()) {
            emotify('error', 'Dữ liệu không tồn tại.');
            return redirect()->route($route);
        }
        // dd($logs);
        foreach ($logs as $log) {
            if ($curentAdmin->hasPermissionTo('history.notification.read_all')) {
                $userActivityLog = UserActivitylog::where('activitylog_id', $log->id)
                    ->where('admin_id', $curentAdmin->id)
                    ->first();
            } else {
                $userActivityLog = UserActivitylog::where('activitylog_id', $log->id)->first();
            }

            // $test[$log->id] = $userActivityLog->id;
            // dd($log);
            if ($userActivityLog && !$userActivityLog->is_read) {
                $userActivityLog->update(['is_read' => true]);
            }
        }
        // dd($test);
        emotify('success', 'Đọc tất cả thông báo thành công.');
        return redirect()->route($route);
    }
}
