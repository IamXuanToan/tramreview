<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminSession extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'admin_id',
        'session_id',
        'ip_address',
        'user_agent',
        'last_activity',
    ];
}
