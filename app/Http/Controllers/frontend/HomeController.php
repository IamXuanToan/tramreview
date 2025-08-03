<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Cache;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        $allPosts = Cache::get('all_posts');
        // Bước 1: Lọc bài viết nổi bật trong vòng 1 tuần
        $featured_posts = $allPosts->filter(function ($post) {
            return $post->created_at >= Carbon::now()->subWeek(); // Bài viết trong vòng 1 tuần
        })->sortByDesc('views_count') // Sắp xếp theo số lượt xem giảm dần
            ->take(3); // Lấy tối đa 3 bài viết nổi bật

        // Bước 2: Kiểm tra nếu không có đủ bài viết trong tuần, lấy bài viết trong tháng
        if ($featured_posts->count() < 3) {
            $featured_posts = $allPosts->filter(function ($post) {
                return $post->created_at >= Carbon::now()->subMonth(); // Bài viết trong vòng 1 tháng
            })->sortByDesc('views_count') // Sắp xếp theo số lượt xem giảm dần
                ->take(3); // Lấy tối đa 3 bài viết nổi bật
        }

        // Bước 3: Nếu vẫn không đủ bài viết, lấy bài viết theo toàn thời gian
        if ($featured_posts->count() < 3) {
            $featured_posts = $allPosts->sortByDesc('views_count') // Sắp xếp theo số lượt xem giảm dần
                ->take(3); // Lấy tối đa 3 bài viết nổi bật
        }

        $featured_posts = collect($featured_posts);
        // Bước 4: Lấy các bài viết mới nhất
        $latest_posts = $allPosts->sortByDesc('created_at') // Sắp xếp theo thời gian tạo
            ->take(10); // Lấy 10 bài viết mới nhất

        $latest_posts = collect($latest_posts);
        // Bước 5: Lấy 6 bài viết từ mỗi thể loại (1 bài chính + 5 bài nhỏ)
        $categoriess = Category::with([
            'posts' => function ($query) {
                $query->where('status', 'public')
                    ->orderBy('created_at', 'desc')
                    ->take(6); // Chỉ lấy 6 bài viết
            }
        ])->get();

        // dd($latest_posts[0]->admin);
        return view('frontend.home', compact('featured_posts', 'latest_posts', 'categoriess'));
    }


}
