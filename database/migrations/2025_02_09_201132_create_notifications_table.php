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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('users')->onDelete('cascade'); // Người nhận thông báo
            $table->foreignId('comment_id')->constrained('comments')->onDelete('cascade'); // Bình luận liên quan
            $table->foreignId('commenter_user_id')->nullable()->constrained('users')->onDelete('cascade'); // Người thực hiện bình luận
            $table->foreignId('commenter_admin_id')->nullable()->constrained('admins')->onDelete('cascade'); // Người thực hiện bình luận
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
