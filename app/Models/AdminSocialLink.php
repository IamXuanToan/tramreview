<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSocialLink extends Model
{
    //
    protected $fillable = ['admin_id', 'social_type_id', 'name', 'url'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function social()
    {
        return $this->belongsTo(SocialType::class, 'social_type_id');
    }
}
