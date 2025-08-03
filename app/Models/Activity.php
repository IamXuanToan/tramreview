<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity as ActivityLog;

class Activity extends ActivityLog
{
    //
    protected $table = 'activity_log';

    // public function admin()
    // {
    //     return $this->belongsTo(Admin::class, 'causer_id');
    // }

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'subject_id')->withTrashed();
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'subject_id')->withTrashed();
    }

    // public function category()
    // {
    //     return $this->belongsTo(Category::class, 'subject_id')->withTrashed();
    // }
    public function post()
    {
        return $this->belongsTo(Post::class, 'subject_id')->withTrashed();
    }

    public function userActivitylog()
    {
        return $this->hasMany(UserActivitylog::class, 'activitylog_id');
    }


    protected $fieldNameCategory = [
        'name' => 'Tên thể loại',
        'description' => 'Mô tả',
        'status' => 'Trạng thái',
        'created_at' => 'Ngày tạo',
        'updated_at' => 'Ngày cập nhật',
        'deleted_at' => 'Ngày xóa',
        'parent_id' => 'Thể loại cha',
        'sort_order' => 'Thứ tự sắp xếp',
    ];

    public function getAttributeCategoryLabel($field)
    {
        return $this->fieldNameCategory[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    protected $fieldNamePost = [
        'admin_id' => 'ID | Tên admin tạo',
        'category_id' => 'ID | Tên thể loại',
        'title' => 'Tiêu đề',
        'content' => 'Nội dung',
        'views_count' => 'Số lượt xem',
        'thumbnail' => 'Hình thu nhỏ',
        'meta_description' => 'Mô tả ngắn seo',
        'short_description' => 'Mô tả ngắn',
        'check_at' => 'Kiểm tra định kì',
        'scheduled_at' => 'Lên lịch',
        'status' => 'Trạng thái',
        'id' => 'ID lịch sử',
    ];

    public function getAttributePostLabel($field)
    {
        return $this->fieldNamePost[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }


    protected $fieldNamePermissions = [
        'name' => 'Tên quyền',
        'description' => 'Mô tả',
        'guard_name' => 'Bộ bảo vệ (guard_name)',
        'permissions' => 'Quyền',
        'created_at' => 'Ngày tạo',
        'updated_at' => 'Ngày cập nhật',
        'deleted_at' => 'Ngày xóa'
    ];


    public function getAttributePermissionLabel($field)
    {
        return $this->fieldNamePermissions[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    protected $fieldNameRoles = [
        'name' => 'Tên vai trò',
        'description' => 'Mô tả',
        'guard_name' => 'Bộ bảo vệ (guard_name)',
        'permissions' => 'Quyền',
        'created_at' => 'Ngày tạo',
        'updated_at' => 'Ngày cập nhật',
        'deleted_at' => 'Ngày xóa'
    ];

    public function getAttributeRoleLabel($field)
    {
        return $this->fieldNameRoles[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    protected $fieldNameSocials = [
        'name' => 'Tên mạng xã hội',
        'description' => 'Mô tả',
        'icon' => 'Icon',
        'created_at' => 'Ngày tạo',
        'updated_at' => 'Ngày cập nhật',
        'deleted_at' => 'Ngày xóa'
    ];

    public function getAttributeSocialLabel($field)
    {
        return $this->fieldNameRoles[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    protected $fieldNameAdmins = [
        'name' => 'Họ tên',
        'social' => 'Mạng xã hội',
        'created_at' => 'Ngày tạo',
        'updated_at' => 'Ngày cập nhật',
        'deleted_at' => 'Ngày xóa',
        'status' => 'Trạng thái',
        'gender' => 'Giới tính',
        'address' => 'Địa chỉ',
        'date_of_birth' => 'Ngày sinh',
        'social_type_id' => 'Tên mạng xã hội',
        'short_description' => 'Mô tả ngắn',
        'detailed_description' => 'Mô tả chi tiết',
    ];

    public function getAttributeAdminLabel($field)
    {
        return $this->fieldNameAdmins[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    protected $fieldNameUsers = [
        'name' => 'Họ tên',
        'gender' => 'giới tính',
        'status' => 'trạng thái',
        'password' => 'Mật khẩu',
        'date_of_birth' => 'Ngày sinh',
        'email_verified_at' => 'Xác thực email',
        'inactive_check_at' => 'Khóa tạm thời',
        'is_comment_locked' => 'Khóa comment',
        'comment_locked_until' => 'Khóa comment tạm thời',
    ];

    public function getAttributeUserLabel($field)
    {
        return $this->fieldNameUsers[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    public function getEventLabelAttribute(): string
    {
        $events = [
            'update' => 'chỉnh sửa',
            'create' => 'tạo mới',
            'delete' => 'xóa',
            'restore' => 'khôi phục',
            'forceDelete' => 'xóa vĩnh viễn',
        ];
        return $events[$this->event] ?? 'Không xác định';
    }

    public function getStatusToVN($field): string
    {
        switch ($field) {
            case 'pending':
                return 'Chờ duyệt';
            case 'public':
                return 'Công khai';
            case 'darf':
                return 'Nháp';
            case 'scheduled':
                return 'Đã lên lịch';
            case 'archived':
                return 'Lưu trữ';
            case 'active':
                return 'Hoạt động';
            case 'banner':
                return 'Khó';
            default:
                return 'Không xác định';
        }
    }

    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $events = [
            'create' => 'badge text-bg-primary',
            'update' => 'badge text-bg-success',
            'delete' => 'badge text-bg-warning',
            'restore' => 'badge text-bg-info',
            'forceDelete' => 'badge text-bg-danger',
        ];

        // Trả về class CSS của trạng thái hiện tại nếu tồn tại,
        // nếu không thì trả về 'Không xác định'
        return $events[$this->event] ?? 'Không xác định';
    }


    public function getGenderToVN($field): string
    {
        switch ($field) {
            case 'male':
                return 'Nam';
            case 'female':
                return 'Nữ';
            case 'other':
                return 'Khác';
            default:
                return 'Khác';
        }
    }
}
