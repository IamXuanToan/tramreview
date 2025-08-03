<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivitylog extends Model
{
    //
    protected $fillable = ['activitylog_id', 'admin_id', 'is_read'];

    // public function admin()
    // {
    //     return $this->belongsTo(Admin::class, 'admin_id');
    // }

    // public function permission()
    // {
    //     return $this->belongsTo(Permission::class, 'auditable_id')->withTrashed();
    // }

    // public function role()
    // {
    //     return $this->belongsTo(Role::class, 'auditable_id')->withTrashed();
    // }

    // public function category()
    // {
    //     return $this->belongsTo(Category::class, 'auditable_id')->withTrashed();
    // }
    // public function post()
    // {
    //     return $this->belongsTo(Post::class, 'auditable_id')->withTrashed();
    // }

    // protected $fieldNameCategory = [
    //     'name' => 'Tên thể loại',
    //     'description' => 'Mô tả',
    //     'status' => 'Trạng thái',
    //     'created_at' => 'Ngày tạo',
    //     'updated_at' => 'Ngày cập nhật',
    //     'deleted_at' => 'Ngày xóa',
    //     'parent_id' => 'Thể loại cha',
    //     'sort_order' => 'Thứ tự sắp xếp',
    // ];

    // public function getAttributeCategoryLabel($field)
    // {
    //     return $this->fieldNameCategory[$field] ?? ucfirst(str_replace('_', ' ', $field));
    // }

    // protected $fieldNamePost = [
    //     'admin_id' => 'ID admin',
    //     'category_id' => 'ID thể loại',
    //     'title' => 'Tiêu đề',
    //     'content' => 'Nội dung',
    //     'views_count' => 'Số lượt xem',
    //     'thumbnail' => 'Hình thu nhỏ',
    //     'meta_description' => 'Mô tả ngắn seo',
    //     'short_description' => 'Mô tả ngắn',
    //     'check_at' => 'Kiểm tra định kì',
    //     'scheduled_at' => 'Lên lịch',
    //     'Status' => 'Trạng thái',
    //     'id' => 'ID lịch sử',
    // ];

    // public function getAttributePostLabel($field)
    // {
    //     return $this->fieldNamePost[$field] ?? ucfirst(str_replace('_', ' ', $field));
    // }


    // protected $fieldNamePermissionRoles = [
    //     'name' => 'Tên quyền',
    //     'description' => 'Mô tả',
    //     'guard_name' => 'Bộ bảo vệ (guard_name)',
    //     'created_at' => 'Ngày tạo',
    //     'updated_at' => 'Ngày cập nhật',
    //     'deleted_at' => 'Ngày xóa'
    // ];


    // public function getAttributePermissionLabel($field)
    // {
    //     return $this->fieldNamePermissionRoles[$field] ?? ucfirst(str_replace('_', ' ', $field));
    // }


    // public function getEventLabelAttribute(): string
    // {
    //     $events = [
    //         'updated' => 'chỉnh sửa',
    //         'created' => 'tạo mới',
    //         'deleted' => 'xóa',
    //         'restored' => 'khôi phục',
    //         'forceDelete' => 'xóa vĩnh viễn',
    //     ];
    //     return $events[$this->attributes['event']] ?? 'Không xác định';
    // }

    // public function getStatusLabelAttribute(): string
    // {
    //     $statuses = [
    //         'pending' => 'Chờ duyệt',
    //         'public' => 'Công khai',
    //         'darf' => 'Nháp',
    //         'scheduled' => 'Đã lên lịch',
    //         'archived' => 'Lưu trữ',
    //     ];
    //     return $statuses[$this->attributes['status']] ?? 'Không xác định';
    // }

    // public function getClassStatusAttribute(): string
    // {
    //     // Mảng ánh xạ trạng thái sang class CSS
    //     $statuses = [
    //         'pending' => 'badge text-bg-primary',
    //         'public' => 'badge text-bg-success',
    //         'darf' => 'badge text-bg-secondary',
    //         'scheduled' => 'badge text-bg-info',
    //         'archived' => 'badge text-bg-warning',
    //     ];

    //     return $statuses[$this->attributes['status']] ?? 'Không xác định';
    // }

    // public function getClassAttribute(): string
    // {
    //     // Mảng ánh xạ trạng thái sang class CSS
    //     $events = [
    //         'created' => 'badge text-bg-primary',
    //         'updated' => 'badge text-bg-success',
    //         'deleted' => 'badge text-bg-warning',
    //         'restored' => 'badge text-bg-info',
    //         'forceDelete' => 'badge text-bg-danger',
    //     ];

    //     // Trả về class CSS của trạng thái hiện tại nếu tồn tại,
    //     // nếu không thì trả về 'Không xác định'
    //     return $events[$this->attributes['event']] ?? 'Không xác định';
    // }
}
