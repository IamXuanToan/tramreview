<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // VD Nguyễn Văn Toàn
            $table->string('username')->unique(); // VD toannobi
            $table->string('email')->unique();
            $table->string('address')->nullable();
            $table->string('avatar')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->default('other');
            // Thêm cột khóa bình luận vĩnh viễn
            $table->boolean('is_comment_locked')->default(false); // false → không khóa, true → khóa vĩnh viễn
            // Thêm cột thời gian khóa bình luận tạm thời
            $table->timestamp('comment_locked_until')->nullable(); // null nếu không khóa
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            // active → Tài khoản đang hoạt động.
            // inactive → Tài khoản bị khóa tạm thời.
            // banned → Tài khoản bị cấm (do vi phạm chính sách).
            // pending → Tài khoản đang chờ xác nhận.
            $table->timestamp('inactive_check_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('cascade');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
