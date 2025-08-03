<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentLike extends Model
{
    //
    protected $table = 'comment_likes';

    protected $fillable = ['comment_id', 'user_id', 'user_has_upvoted', 'admin_id'];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }

    public $timestamps = false;

}
