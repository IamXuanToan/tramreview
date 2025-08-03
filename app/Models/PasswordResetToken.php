<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    //
    use HasFactory;

    // Chỉ định bảng mà model này sử dụng
    protected $table = 'password_reset_tokens';

    // Chỉ định khóa chính (vì bạn dùng email làm primary key)
    protected $primaryKey = 'email';

    // Vì email là khóa chính nên không cần auto-increment
    public $incrementing = false;

    // Các trường có thể được điền vào (fillable)
    protected $fillable = ['email', 'token', 'created_at'];

    // Để làm việc với timestamp, Laravel sẽ tự động sử dụng trường `created_at`
    public $timestamps = false;
}
