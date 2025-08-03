<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CommentAdminController extends Controller
{
    //
    function getUsers()
    {
        $users = User::where('status', 'active')->get();


        if ($users->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'users' => $users->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'fullname' => $user->name,
                        'email' => $user->email,
                        'profile_picture_url' => asset('storage/' . ($user->avatar ?? 'avatars/user.jpg')),
                    ];
                })
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'users' => [],
            ]);
        }
    }

    function getComments(Request $request)
    {
        $post_id = $request->post_id;

        $post = Post::find($post_id);

        $comments = $post->comments;

        $admin_id = $post->admin_id ?? null;

        $numberOfComments = count($comments);
        // $user_has_upvoted = $comments[0]->user_has_upvoted(2);

        if ($comments->isNotEmpty()) {

            return response()->json([
                'status' => 'success',
                'numberOfComments' => $numberOfComments,
                'comments' => $comments->map(function ($comment) use ($admin_id) {
                    // Chỉ trả về những trường cần thiết cho mỗi bình luận
                    $created_by_current_user = false;
                    $user_has_upvoted = false;
                    if (auth('admin')->check()) {
                        $created_by_current_user = auth('admin')->user()->id == $comment->admin_id && $comment->admin_id != null ? true : false;
                        $user_has_upvoted = $comment->admin_has_upvoted(auth('admin')->user()->id);
                    }
                    if ($comment->admin_id != null) {
                        if ($admin_id == $comment->admin_id) {
                            $fullName = $comment->admin->nickname . ' - (Tác Giả)';
                        } else {
                            $fullName = $comment->admin->nickname . ' - (Admin)';
                        }
                        $created_by_admin = true;
                        // $fullName = $comment->admin->nickname;
                        $profile_picture_url = asset('storage/' . ($comment->admin->avatar ?? 'avatars/user.jpg'));
                    } else {
                        $fullName = $comment->user->name;
                        $profile_picture_url = asset('storage/' . ($comment->user->avatar ?? 'avatars/user.jpg'));
                        $created_by_admin = false;
                    }

                    return [
                        'id' => $comment->id,
                        'content' => $comment->content,
                        'created' => $comment->created_at,
                        'modified' => $comment->updated_at,
                        'created_by_admin' => $created_by_admin,
                        'fullname' => $fullName, // Giả sử có quan hệ với bảng users
                        'profile_picture_url' => $profile_picture_url, // Hoặc đường dẫn mặc định
                        'upvote_count' => $comment->upvote_count,
                        'parent' => $comment->parent_id,
                        'created_by_current_user' => $created_by_current_user,
                        'user_has_upvoted' => $user_has_upvoted,
                        'pings' => $comment->pings,
                    ];
                })
            ]);
        }

        // Nếu không có bình luận, trả về lỗi
        return response()->json([
            'status' => 'error',
            'comments' => [],
        ]);
    }

    //Tạo bình luận mới
    function postComment(Request $request)
    {

        $user_id = $request->userId;

        // $user = Admin::find($user_id);

        $post_id = $request->post_id;
        $commentJSON = $request->commentJSON;

        $ping = $commentJSON['pings'] ?? [];

        $comment = Comment::create([
            'post_id' => $post_id,
            'admin_id' => $user_id,
            'parent_id' => $commentJSON['parent'],
            'content' => $commentJSON['content'],
            'upvote_count' => 0,
            'pings' => $ping,
            'created_at' => Carbon::now(),
        ]);

        if ($comment) {
            if ($comment->parent_id) {
                $commenter = Comment::find($commentJSON['parent'])->first();
                if($commenter->user_id != null){
                    $commenter_id = $commenter->user_id;
                }else{
                    $commenter_id = $commenter->admin_id;
                }
                Notification::create([
                    'recipient_id' => $commenter_id,
                    'comment_id' => $comment->id,
                    'commenter_admin_id' => $comment->admin_id,
                ]);
            }

            $created_by_current_user = false;
            $user_has_upvoted = false;

            if (auth('admin')->check()) {
                $created_by_current_user = auth('admin')->user()->id == $comment->admin_id && $comment->admin_id != null ? true : false;
                $user_has_upvoted = $comment->admin_has_upvoted(auth('admin')->user()->id);
            }
            $numberOfComments = $request->numberOfComments + 1;

            if ($comment->admin_id) {
                $created_by_admin = true;
            } else {
                $created_by_admin = false;
            }

            return response()->json([
                'status' => 'success',
                'numberOfComments' => $numberOfComments,
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created' => $comment->created_at,
                    'created_by_admin' => $created_by_admin,
                    'fullname' => $comment->admin->nickname, // Giả sử có quan hệ với bảng users
                    'profile_picture_url' => asset('storage/' . ($comment->admin->avatar ?? 'avatars/user.jpg')), // Hoặc đường dẫn mặc định
                    'upvote_count' => $comment->upvote_count,
                    'parent' => $comment->parent_id,
                    'created_by_current_user' => $created_by_current_user,
                    'user_has_upvoted' => $user_has_upvoted,
                    'pings' => $comment->pings,
                ],
            ]);
        }


        return response()->json([
            'status' => 'error',
            'message' => 'Bình luận thất bại'
        ]);
    }

    //Cập nhật bình luận
    function putComment(Request $request)
    {
        $user_id = $request->userId;
        $user = Admin::find($user_id);

        //Kiểm tra user có được bình luận không
        if ($user->is_comment_locked == true || $user->comment_locked_until != null) {

            $time = '';

            if ($user->is_comment_locked == true) {
                $time = 'vĩnh viễn';
            } else {
                $time = 'đến ' . $user->comment_locked_until;
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Bạn đã bị cấm bình luận ' . $time
            ]);
        }

        $commentJSON = $request->commentJSON;
        $comment = Comment::find($commentJSON['id']);

        $comment->content = $commentJSON['content'];
        $comment->updated_at = Carbon::now();

        if ($comment->save()) {
            $created_by_current_user = false;
            $user_has_upvoted = false;
            if (auth('admin')->check()) {
                $created_by_current_user = auth('admin')->user()->id == $comment->admin_id && $comment->admin_id != null ? true : false;
                $user_has_upvoted = $comment->admin_has_upvoted(auth('admin')->user()->id);
            }
            $numberOfComments = $request->numberOfComments + 1;

            if ($comment->admin_id) {
                $created_by_admin = true;
            } else {
                $created_by_admin = false;
            }

            return response()->json([
                'status' => 'success',
                'numberOfComments' => $numberOfComments,
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created' => $comment->created_at,
                    'modified' => $comment->updated_at,
                    'created_by_admin' => $created_by_admin,
                    'fullname' => $comment->admin->nickname, // Giả sử có quan hệ với bảng users
                    'profile_picture_url' => asset('storage/' . ($comment->admin->avatar ?? 'avatars/user.jpg')), // Hoặc đường dẫn mặc định
                    'upvote_count' => $comment->upvote_count,
                    'parent' => $comment->parent_id,
                    'created_by_current_user' => $created_by_current_user,
                    'user_has_upvoted' => $user_has_upvoted,
                    'pings' => $comment->pings,
                    'updated_at' => now(),
                ],
            ]);
        }


        return response()->json([
            'status' => 'error',
            'message' => 'Trả lời bình luận thất bại.'
        ]);
    }

    function deleteComment(Request $request)
    {
        $data = $request->data;

        $comment = Comment::find($data['id']);

        if ($comment) {
            $comment->delete();
            $comments = Comment::where('status', 'public')->get();
            $numberOfComments = count($comments);
            return response()->json([
                'status' => 'success',
                'numberOfComments' => $numberOfComments,
                'message' => 'Xóa bình luận thành công.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Xóa bình luận thất bại.'
            ]);
        }
    }


    function upvoteComment(Request $request)
    {

        $data = json_decode($request->data, true);

        $id = $data['id'];

        $comment = Comment::find($id);

        $user_has_upvoted = false;

        if ($data['user_has_upvoted'] == 'true') {
            $user_has_upvoted = true;
        }
        $comment->upvote_count = $data['upvote_count'];

        $comment->save();

        $like = CommentLike::where('comment_id', $comment->id)
            ->where('admin_id', auth('admin')->user()->id)
            ->first();

        if (!$like) {
            $like = CommentLike::create([
                'comment_id' => $comment->id,
                'admin_id' => auth('admin')->user()->id,
                'user_has_upvoted' => $user_has_upvoted,
            ]);

            if ($like) {
                $created_by_current_user = false;
                $user_has_upvoted = false;
                if (auth('admin')->check()) {
                    $created_by_current_user = auth('admin')->user()->id == $comment->user_id && $comment->is_admin == true ? true : false;
                    $user_has_upvoted = $comment->admin_has_upvoted(auth('admin')->user()->id);
                }
                return response()->json([
                    'status' => 'success',
                    'commentJSON' => [
                        'id' => $comment->id,
                        'content' => $comment->content,
                        'created' => $comment->created_at,
                        'fullname' => $comment->user->name, // Giả sử có quan hệ với bảng users
                        'profile_picture_url' => asset('storage/' . ($comment->user->avatar ?? 'avatars/user.jpg')), // Hoặc đường dẫn mặc định
                        'upvote_count' => $comment->upvote_count,
                        'parent' => $comment->parent_id,
                        'created_by_current_user' => $created_by_current_user,
                        'user_has_upvoted' => $user_has_upvoted,
                        'pings' => $comment->pings,
                        'updated_at' => now(),
                    ],
                ]);
            }
        }

        $like->user_has_upvoted = $user_has_upvoted;

        $like->save();

        return response()->json([
            'status' => 'success',
            'commentJSON' => $comment,
        ]);
    }
}
