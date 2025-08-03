<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Swis\Laravel\Fulltext\Indexable;

class Admin extends Authenticatable implements MustVerifyEmail
{
    //
    use HasRoles, SoftDeletes, Indexable, Notifiable;
    protected $fillable = [
        'name',
        'username',
        'nickname',
        'password',
        'slogan',
        'short_description',
        'detailed_description',
        'email',
        'address',
        'avatar',
        'date_of_birth',
        'gender',
        'status',
        'admin_id',
    ];

    protected $indexTitleColumns = ['name', 'nickname', 'status', 'date_of_birth', 'admin.name', 'gender', 'email'];
    protected $indexContentColumns = ['short_description', 'slogan', 'detailed_description', 'address'];

    protected $guard_name = 'admin';



    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    function post()
    {
        return $this->hasMany(Post::class, 'admin_id');
    }

    function role(){
        return $this->belongsTo(Role::class, 'admin_id');
    }

    function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function isAdminActive($adminId)
    {
        // Kiểm tra xem admin có phiên làm việc trong vòng 30 phút qua không
        $session = AdminSession::where('admin_id', $adminId)
            ->where('last_activity', '>=', now()->subMinutes(10))
            ->first();

        if ($session) {
            return true;  // Admin đang hoạt động
        }

        return false;  // Admin không hoạt động
    }

    public function socialLinks()
    {
        return $this->hasMany(AdminSocialLink::class);  // Một admin có nhiều social link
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
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' admin: ' . $model->name);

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
            'active' => 'Hoạt động',
            'banned' => 'Khóa',
        ];
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }
    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $statuses = [
            'active' => 'badge text-bg-success',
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
}
