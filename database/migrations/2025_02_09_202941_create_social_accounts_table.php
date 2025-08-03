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
        // dùng để lưu thông tin đăng nhập bằng tài khoản mạng xã hội của người dùng
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade'); // Liên kết với bảng users
            $table->string('provider'); // Facebook, Google, GitHub, etc.
            $table->string('provider_id'); // ID trên nền tảng mạng xã hội
            $table->string('provider_token')->nullable(); // Access token (nếu cần)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
