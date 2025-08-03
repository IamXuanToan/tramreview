<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //  Thể loại bài viết (Category)
        Permission::create(['name' => 'category.add', 'guard_name' => 'admin']); // Thêm thể loại bài viết
        Permission::create(['name' => 'category.edit', 'guard_name' => 'admin']); // Sửa thể loại bài viết
        Permission::create(['name' => 'category.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời thể loại bài viết
        Permission::create(['name' => 'category.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn thể loại bài viết
        Permission::create(['name' => 'category.restore', 'guard_name' => 'admin']); // Khôi phục thể loại bài viết
        Permission::create(['name' => 'category.view', 'guard_name' => 'admin']); // Xem danh sách thể loại bài viết
        Permission::create(['name' => 'category.show', 'guard_name' => 'admin']); // Xem thông tin 1 thể loại cụ thể 
        Permission::create(['name' => 'category.history', 'guard_name' => 'admin']);


        //  Bài viết (Post)
        Permission::create(['name' => 'post.add', 'guard_name' => 'admin']); // Thêm bài viết
        Permission::create(['name' => 'post.edit', 'guard_name' => 'admin']); // Sửa bài viết
        Permission::create(['name' => 'post.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời bài viết
        Permission::create(['name' => 'post.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn bài viết
        Permission::create(['name' => 'post.restore', 'guard_name' => 'admin']); // Khôi phục bài viết
        Permission::create(['name' => 'post.view', 'guard_name' => 'admin']); // Xem danh sách bài viết
        Permission::create(['name' => 'post.show', 'guard_name' => 'admin']); // Xem thông tin 1 bài viết cụ thể 
        Permission::create(['name' => 'post.history', 'guard_name' => 'admin']); // Xem trước bài viết trước khi xuất bản 
        Permission::create(['name' => 'post.view_all', 'guard_name' => 'admin']); // Xem tất cả bài viết

        //  Người dùng (User)
        Permission::create(['name' => 'user.add', 'guard_name' => 'admin']); // Thêm người dùng
        Permission::create(['name' => 'user.edit', 'guard_name' => 'admin']); // Sửa người dùng
        Permission::create(['name' => 'user.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời người dùng
        Permission::create(['name' => 'user.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn người dùng
        Permission::create(['name' => 'user.restore', 'guard_name' => 'admin']); // Khôi phục người dùng
        Permission::create(['name' => 'user.view', 'guard_name' => 'admin']); // Xem danh sách người dùng
        Permission::create(['name' => 'user.show', 'guard_name' => 'admin']); // Xem thông tin 1 người dùng cụ thể 
        Permission::create(['name' => 'user.history', 'guard_name' => 'admin']);
        Permission::create(['name' => 'user.view_sessions', 'guard_name' => 'admin']);
        
        //  Quản trị (admin)
        Permission::create(['name' => 'admin.add', 'guard_name' => 'admin']); // Thêm người dùng
        Permission::create(['name' => 'admin.edit', 'guard_name' => 'admin']); // Sửa người dùng
        Permission::create(['name' => 'admin.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời người dùng
        Permission::create(['name' => 'admin.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn người dùng
        Permission::create(['name' => 'admin.restore', 'guard_name' => 'admin']); // Khôi phục người dùng
        Permission::create(['name' => 'admin.view', 'guard_name' => 'admin']); // Xem danh sách người dùng
        Permission::create(['name' => 'admin.show', 'guard_name' => 'admin']); // Xem thông tin 1 người dùng cụ thể 
        Permission::create(['name' => 'admin.history', 'guard_name' => 'admin']);
        Permission::create(['name' => 'admin.view_sessions', 'guard_name' => 'admin']);

        //  Phân quyền (Permission)
        Permission::create(['name' => 'permission.add', 'guard_name' => 'admin']); // Thêm bài viết
        Permission::create(['name' => 'permission.edit', 'guard_name' => 'admin']); // Sửa bài viết
        Permission::create(['name' => 'permission.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời người dùng
        Permission::create(['name' => 'permission.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn người dùng
        Permission::create(['name' => 'permission.view', 'guard_name' => 'admin']); // Xem danh sách người dùng
        Permission::create(['name' => 'permission.restore', 'guard_name' => 'admin']); // Khôi phục người dùng        Permission::create(['name' => 'permission.view', 'guard_name' => 'admin']); // Xem danh sách bài viết
        Permission::create(['name' => 'permission.show', 'guard_name' => 'admin']); // Xem thông tin 1 bài viết cụ thể 
        Permission::create(['name' => 'permission.history', 'guard_name' => 'admin']); // Xem trước bài viết trước khi xuất bản 

        //  Vai trò (Role)
        Permission::create(['name' => 'role.add', 'guard_name' => 'admin']); // Thêm người dùng
        Permission::create(['name' => 'role.edit', 'guard_name' => 'admin']); // Sửa người dùng
        Permission::create(['name' => 'role.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời người dùng
        Permission::create(['name' => 'role.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn người dùng
        Permission::create(['name' => 'role.restore', 'guard_name' => 'admin']); // Khôi phục người dùng
        Permission::create(['name' => 'role.view', 'guard_name' => 'admin']); // Xem danh sách người dùng
        Permission::create(['name' => 'role.show', 'guard_name' => 'admin']); // Xem thông tin 1 người dùng cụ thể 
        Permission::create(['name' => 'role.history', 'guard_name' => 'admin']);

        //  Bình luận (Comment)
        Permission::create(['name' => 'comment.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời bình luận
        Permission::create(['name' => 'comment.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn bình luận
        Permission::create(['name' => 'comment.restore', 'guard_name' => 'admin']); // Khôi phục bình luận
        Permission::create(['name' => 'comment.view', 'guard_name' => 'admin']); // Xem danh sách bình luận
        Permission::create(['name' => 'comment.show', 'guard_name' => 'admin']); // Xem thông tin 1 bình luận cụ thể 
        Permission::create(['name' => 'comment.history', 'guard_name' => 'admin']);

        //  Mạng xã hội (Social)
        Permission::create(['name' => 'social.add', 'guard_name' => 'admin']); // Thêm mạng xã hội
        Permission::create(['name' => 'social.edit', 'guard_name' => 'admin']); // Sửa mạng xã hội
        Permission::create(['name' => 'social.soft_delete', 'guard_name' => 'admin']); // Xóa tạm thời mạng xã hội
        Permission::create(['name' => 'social.hard_delete', 'guard_name' => 'admin']); // Xóa vĩnh viễn mạng xã hội
        Permission::create(['name' => 'social.restore', 'guard_name' => 'admin']); // Khôi phục mạng xã hội
        Permission::create(['name' => 'social.view', 'guard_name' => 'admin']); // Xem danh sách mạng xã hội
        Permission::create(['name' => 'social.show', 'guard_name' => 'admin']); // Xem thông tin 1 mạng xã hội cụ thể 
        Permission::create(['name' => 'social.history', 'guard_name' => 'admin']);

        //  Thống kê & Dashboard (Admin)
        Permission::create(['name' => 'dashboard.view_stat', 'guard_name' => 'admin']); // Xem thống kê
        Permission::create(['name' => 'dashboard.view', 'guard_name' => 'admin']); // Xem dashboard

        //  Quyền đọc thông báo lịch sử (History Notification Read Permission)
        Permission::create(['name' => 'history.notification.read', 'guard_name' => 'admin']);
        Permission::create(['name' => 'history.notification.read_all', 'guard_name' => 'admin']);

        //  Quyền xóa thông báo lịch sử
        Permission::create(['name' => 'history.notification.delete', 'guard_name' => 'admin']);
    }




    /**
     * Reverse the migrations.
     */

    //
    public function down(): void
    {
        // Xóa tất cả các quyền trong bảng permissions
        Permission::query()->delete(); // Xóa toàn bộ dữ liệu

        // Nếu muốn đặt lại auto-increment về 1 (chỉ dùng nếu DB là MySQL hoặc PostgreSQL)
        DB::statement('ALTER TABLE permissions AUTO_INCREMENT = 1');
    }
};
