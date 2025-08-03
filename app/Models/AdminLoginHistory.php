<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminLoginHistory extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'action',
        'ip_address',
        'user_agent',
    ];

    public function getActionLabelAttribute(): string
    {
        $action = [
            'login' => 'Đăng nhập',
            'logout' => 'Đăng xuất',
        ];
        return $action[$this->attributes['action']] ?? 'Không xác định';
    }

    function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

}
