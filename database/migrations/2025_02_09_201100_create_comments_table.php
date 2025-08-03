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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade');
            $table->text('content');
            $table->integer('upvote_count')->default(0);
            $table->json('pings')->nullable();  // Lưu mảng ID người dùng bị ping
            $table->enum('status', ['public', 'unpublished'])->default('public');
            $table->timestamps();
            $table->softDeletes(); // Soft Delete
        });

        // Tạo bảng 'likes' để lưu trữ người thích bình luận
        Schema::create('comment_likes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('comment_id'); // Liên kết với bình luận
            $table->unsignedBigInteger('user_id')->nullable(); // Liên kết với người dùng
            $table->unsignedBigInteger('admin_id')->nullable(); // Liên kết với admin
            $table->boolean('user_has_upvoted')->default(false);
            // Thêm khóa ngoại cho comment_id và user_id
            $table->foreign('comment_id')->references('id')->on('comments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            $table->timestamps();
            // Tạo chỉ mục cho các cột comment_id và user_id để tăng tốc truy vấn
            $table->unique(['comment_id', 'user_id', 'admin_id']); // Đảm bảo mỗi người chỉ thích 1 bình luận 1 lần
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comment_likes');
        Schema::dropIfExists('comments');
    }
};
