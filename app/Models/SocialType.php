<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Swis\Laravel\Fulltext\Indexable;

class SocialType extends Model
{
    //
    use SoftDeletes, Indexable;
    protected $fillable = ['name', 'icon', 'status', 'description', 'admin_id'];

    protected $indexTitleColumns = ['name', 'admin.name'];
    protected $indexContentColumns = [ 'description', 'admin.name'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

     // Quan hệ hasMany với SocialLink
     public function socialLinks()
     {
         return $this->hasMany(AdminSocialLink::class);  // Một social type có nhiều social link
     }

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
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' mạng xã hội: ' . $model->name);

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

    public function getStatusLabelAttribute(): string
    {
        $statuses = [
            'pending' => 'Chờ duyệt',
            'public' => 'Công khai',
            'draft' => 'Nháp',
            'archived' => 'Lưu trữ',
        ];
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }
    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $statuses = [
            'pending' => 'badge text-bg-primary',
            'public' => 'badge text-bg-success',
            'draft' => 'badge text-bg-secondary',
            'archived' => 'badge text-bg-warning',
        ];

        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }
}
