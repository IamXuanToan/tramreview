<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //
    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'content',
        'upvote_count',
        'admin_id',
        'pings',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'pings' => 'array',  // Đảm bảo rằng pings được xử lý như một mảng
    ];
    function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function user_has_upvoted($userId)
    {
        return $this->hasMany(CommentLike::class)
            ->where('user_id', $userId)
            ->where('user_has_upvoted', true)
            ->exists(); // Trả về true nếu người dùng đã thích bình luận
    }

    public function admin_has_upvoted($adminId)
    {
        return $this->hasMany(CommentLike::class)
            ->where('admin_id', $adminId)
            ->where('user_has_upvoted', true)
            ->exists(); // Trả về true nếu người dùng đã thích bình luận
    }

    function post(){
        return $this->belongsTo(Post::class, 'post_id');
    }

    public $timestamps = false;

}
