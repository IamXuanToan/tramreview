<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('post_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade'); // Liên kết với bảng bài viết
            $table->string('image_path'); // Đường dẫn ảnh
            $table->string('alt_text')->nullable(); // Thẻ ALT cho SEO
            $table->string('mime_type')->nullable(); // Loại file ảnh (jpeg, png, webp...)
            $table->integer('size')->nullable(); // Dung lượng file (KB)
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('cascade'); // Ai tải ảnh lên
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_images');
    }
};
