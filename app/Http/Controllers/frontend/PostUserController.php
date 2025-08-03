<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\AdminSocialLink;
use App\Models\Comment;
use App\Models\Post;
use App\Models\SocialType;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\TwitterCard;
use Cache;
use Illuminate\Http\Request;
use RalphJSmit\Laravel\SEO\Models\SEO;

class PostUserController extends Controller
{
    //
    public function show($slug)
    {
        $allPosts = Cache::get('all_posts');

        // Tìm bài viết trong danh sách đã cache
        $post = $allPosts->firstWhere('slug', $slug);

        if (!$post) {
            abort(404); // Nếu không tìm thấy bài viết, báo lỗi 404
        }
        // Lấy bài viết theo slug (dùng 'firstOrFail' để đảm bảo nếu không tìm thấy bài viết thì sẽ báo lỗi 404)
        // $post = Cache::remember("post_{$slug}", 60, function () use ($slug) {
        //     return Post::where('slug', $slug)
        //         ->orWhere('old_slug', $slug)
        //         ->firstOrFail();
        // });

        if ($post->old_slug && $post->old_slug != $post->slug) {
            // Chuyển hướng 301 đến slug mới
            $post->old_slug = null; // Xóa slug cũ
            $post->save();  // Lưu thay đổi vào cơ sở dữ liệu
            return redirect()->route('user.post.show', ['slug' => $post->slug], 301);
        }

        // Lấy các bài viết mới nhất trong cùng thể loại
        $latestPosts = Post::where('status', 'public')
            ->orderBy('created_at', 'desc')
            ->take(5) // Chỉ lấy 5 bài viết mới nhất
            ->get();


        //Lấy chức vụ tác giả
        $roles = $post->admin->getRoleNames();

        $nameRoles = '';
        foreach ($roles as $role) {
            if ($nameRoles == '') {
                $nameRoles .= $role;
                continue;
            }
            $nameRoles .= ' - ' . $role;

        }

        //Đường dẫn mạng xã hội tác giả
        $socials = AdminSocialLink::where('admin_id', $post->admin_id)
            ->whereNotNull('name')->whereNotNull('url')
            ->get();


        //Bài viết cùng tác giả
        $adminPosts = Post::where('status', 'public')
            ->where('admin_id', $post->admin_id)
            ->take(5)
            ->latest()
            ->get();

        // Bài viết liên quan
        $relatedPosts = Post::where('status', 'public')
            ->take(8)
            ->latest()
            ->get();

        //Số lượng bình luận
        $num_comment = Comment::where('post_id', $post->id)->count();

        return view('frontend.detail', compact('post', 'latestPosts', 'nameRoles', 'socials', 'adminPosts', 'relatedPosts', 'num_comment'));
    }

    public function updateViewCount(Request $request)
    {
        $id = $request->post_id;
        $post = Post::find($id);
        if ($post) {
            $post->views_count = $post->views_count + 1;

            $post->save();

            return response()->json([
                'status' => 'success',
                'views_count' => $post->views_count
            ]);
        }

        return response()->json([
            'status' => 'error',
        ]);

    }
}
