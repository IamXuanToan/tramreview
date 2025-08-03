<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'address',
        'avatar',
        'date_of_birth',
        'gender',
        'is_comment_locked',
        'comment_locked_until',
        'status',
        'inactive_check_at',
        'email_verified_at',
        'password',
        'admin_id',
    ];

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
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' người dùng: ' . $model->name);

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

    public function addActivityLogUser($model, $event = 'create', $old_values = [], $new_values = [], )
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
            ->causedBy(auth()->user())
            ->performedOn($model)
            ->event($event)
            ->withProperties(
                [
                    'old_values' => $old_values,
                    'new_values' => $new_values
                ]
            )
            ->log(auth()->user()->name . ' vừa ' . $eventToVN . ' vai trò: ' . $model->name);

        // Lấy admin hiện tại
        $currentAdmin = auth()->user();

        // Lấy danh sách các admin có quyền "history.notification.read"
        $adminIdsWithPermission = Admin::permission('history.notification.read')->pluck('id')->toArray();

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


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        $statuses = [
            'active' => 'Hoạt động',
            'inactive' => 'Khóa tạm thời',
            'banned' => 'Khóa',
        ];
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }
    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $statuses = [
            'active' => 'badge text-bg-success',
            'inactive' => 'badge text-bg-warning',
            'banned' => 'badge text-bg-danger',
        ];

        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }

    public function getGenderLabelAttribute(): string
    {
        $genders = [
            'male' => 'Nam',
            'female' => 'Nữ',
            'other' => 'Khác',
        ];
        return $genders[$this->attributes['gender']] ?? 'Không xác định';
    }

    function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    function reset_token()
    {
        return $this->belongsTo(PasswordResetToken::class, 'email');
    }
}
