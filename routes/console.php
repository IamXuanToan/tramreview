<?php

use App\Models\Activity;
use App\Models\AdminLoginHistory;
use App\Models\Post;
use App\Models\UserActivitylog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $posts = Post::where('status', 'scheduled')
        ->where('scheduled_at', '<=', Carbon::now())
        ->get();

    foreach ($posts as $post) {
        $post->update([
            'status' => 'public',
            'scheduled_at' => null
        ]);
    }
})->everyMinute();

Schedule::call(function () {
    //Kiểm tra các bài viết mỗi 3 tháng
    $posts = Post::where('check_at', '<=', Carbon::now()->subMonths(3))
        ->get();

    foreach ($posts as $post) {
        $post->update([
            'check_at' => 'null',
        ]);
    }

    // Xóa các log activity (lịch sử chỉnh sửa) quá 1 năm
    $deletedActivityLogs = Activity::where('created_at', '>=', Carbon::now()->subYear())
        ->where('created_at', '<=', Carbon::now())
        ->delete();

    // Xóa các lịch sử đăng nhập, đăng xuất quá 1 năm
    $deletedLoginHistory = AdminLoginHistory::where('created_at', '>=', Carbon::now()->subYear())
        ->where('created_at', '<=', Carbon::now())
        ->delete();

    // Ghi log thông báo số bản ghi bị xóa
    \Log::info("Deleted {$deletedActivityLogs} activity logs.");
    \Log::info("Deleted {$deletedLoginHistory} login histories.");
})->monthly();
