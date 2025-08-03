<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade'); // Liên kết với bảng admins
            $table->enum('action', ['login', 'logout']);  // Lưu lại hành động: login hoặc logout
            $table->string('ip_address', 45);  // Địa chỉ IP của admin
            $table->text('user_agent');  // Thông tin trình duyệt
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_login_histories');
    }
};
