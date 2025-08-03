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
        Schema::create('social_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Tên nền tảng (Facebook, Twitter, LinkedIn, etc.)
            $table->string('icon')->nullable(); // Đường dẫn icon ở bootraps
            $table->string('description')->nullable(); // Đường dẫn icon ở bootraps
            $table->enum('status', ['draft', 'pending', 'public', 'archived'])->default('draft'); 
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade'); // Liên kết với bảng users
            $table->softDeletes(); // Soft Delete    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_types');
    }
};
