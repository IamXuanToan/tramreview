<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;

class Notification extends Model
{
    //
    use HasSEO;
    protected $fillable = ['recipient_id', 'comment_id', 'commenter_admin_id', 'commenter_user_id','is_read'];

    function comment()
    {
        return $this->belongsTo(Comment::class, 'comment_id')
            ->whereHas('post', function ($query) {
                $query->where('status', 'public');
            });
    }

    //commenter Người nhận thông báo
    // function recipient()
    // {
    //     return $this->belongsTo(User::class, 'recipient_id');
    // }

    //commenter người bình luận
    function user()
    {
        return $this->belongsTo(User::class, 'commenter_user_id');
    }
}
