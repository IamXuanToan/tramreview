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
        Schema::create('admin_social_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->foreignId('social_type_id')->constrained('social_types')->onDelete('cascade');
            $table->string('name')->nullable();; // Tên người dùng trên nền tảng mạng xã hội VD: Nguyễn Xuân Toàn
            $table->string('url')->nullable();; // Đường dẫn tới trang mạng xã hội của admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_social_links');
    }
};
