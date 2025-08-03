<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Permission\Models\Role as SpatieRole;
use Swis\Laravel\Fulltext\Indexable;


class Role extends SpatieRole
{
    //
    use SoftDeletes, Indexable;
    // use LogsActivity;

    protected $table = 'roles';
    protected $fillable = ['name', 'description', 'guard_name'];
    protected $indexTitleColumns = ['name', 'description'];
    protected $indexContentColumns = ['description', 'name'];

    public function addActivityLog($model, $event = 'create', $old_values = [], $new_values = [], )
    {
        //chuyển event sang tiếng việt
        switch ($event) {
            case 'create':
                $eventToVN = 'tạo mới';
                break;
            case 'update':
                $eventToVN = 'cập nhật';
                break;
            case 'restore':
                $eventToVN = 'khôi phục';
                break;
            case 'delete':
                $eventToVN = 'xóa';
                break;
            case 'forceDelete':
                $eventToVN = 'xóa vĩnh viễn';
                break;
            default:
                $eventToVN = 'không xác định';
                break;
        }

        // Log activity
        $activity = activity()
            ->causedBy(auth('admin')->user())
            ->performedOn($model)
            ->event($event)
            ->withProperties(
                [
                    'old_values' => $old_values,
                    'new_values' => $new_values
                ]
            )
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' vai trò: ' . $model->name);

        // Lấy admin hiện tại
        $currentAdmin = auth('admin')->user();

        // Lấy danh sách các admin có quyền "history.notification.read"
        $adminIdsWithPermission = Admin::permission(['history.notification.read', 'history.notification.read_all'])->pluck('id')->toArray();


        // Lấy timestamp hiện tại
        $timestamp = now();

        // Đảm bảo log được tạo cho admin hiện tại
        $logEntries = [
            [
                'activitylog_id' => $activity->id,
                'admin_id' => $currentAdmin->id,
                'created_at' => $timestamp,
                'updated_at' => $timestamp
            ]
        ];

        // Ghi log cho các admin có quyền "history.notification.read"
        foreach ($adminIdsWithPermission as $adminId) {
            if ($adminId != $currentAdmin->id) {
                $logEntries[] = [
                    'activitylog_id' => $activity->id,
                    'admin_id' => $adminId,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp
                ];
            }
        }

        // Chèn log vào database (giảm số lượng truy vấn)
        UserActivitylog::insert($logEntries);
    }
}

