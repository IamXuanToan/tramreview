<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Session;

class NotificationController extends Controller
{
    //
    function index()
    {
        Session::put('ActiveProfile', 'notification');

        $notifications = Notification::where('recipient_id', auth()->user()->id)
            ->where('commenter_user_id', '!=', null)
            ->whereHas('comment', function ($query) {
                $query->whereHas('post', function ($query) {
                    $query->where('status', 'public');
                });
            })
            ->latest()->paginate(10);

        // dd($bookmarks);
        return view('frontend.profile.notification', compact('notifications'));
    }

    function readAllNotification($user_id)
    {
        $notifications = Notification::where('recipient_id', $user_id)
            ->where('commenter_user_id', '!=', null)
            ->where('is_read', false)->get();
        foreach ($notifications as $notification) {
            $notification->is_read = true;
            $notification->save();
        }

        emotify('success', 'Đọc tất cả thông báo thành công.');
        return back();
    }

    function deleteAllNotification($user_id)
    {
        $notifications = Notification::where('recipient_id', $user_id)
            ->where('commenter_user_id', '!=', null)->get();
        foreach ($notifications as $notification) {
            $notification->delete();
        }

        emotify('success', 'Xóa tất cả thông báo thành công.');
        return back();
    }
}
