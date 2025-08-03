<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryController extends Controller
{
    //
    public function showCategory($slug, Request $request)
    {
        // Lấy thể loại theo slug
        $category = Category::where('slug', $slug)->firstOrFail();

        // Lấy bài viết theo thể loại, mặc định là sắp xếp theo ngày tạo mới nhất
        $sortBy = $request->input('sap-xep'); // 'created_at' hoặc 'views_count'

        // $query = Post::where('category_id', $category->id)
        //     ->where('status', 'public');

        // Lấy tất cả bài viết công khai từ cache
        $allPosts = Cache::get('all_posts');

        // Lọc các bài viết theo thể loại
        $posts = $allPosts->where('category_id', $category->id);

        // Kiểm tra tiêu chí sắp xếp và áp dụng điều kiện phù hợp
        if ($sortBy == 'xem-nhieu-nhat') {
            $posts = $posts->sortByDesc('views_count');
        } else {
            $posts = $posts->sortByDesc('created_at');
        }

        // Phân trang kết quả
        $currentPage = $request->input('page', 1); // Lấy trang hiện tại (mặc định là trang 1)
        $perPage = 10; // Số bài viết mỗi trang
        $offset = ($currentPage - 1) * $perPage; // Vị trí bắt đầu của các bài viết trên trang hiện tại

        // Cắt bớt các bài viết theo số trang
        $currentItems = $posts->slice($offset, $perPage)->values();

        // Tạo LengthAwarePaginator để phân trang
        $posts = new LengthAwarePaginator(
            $currentItems, // Các bài viết của trang hiện tại
            $posts->count(), // Tổng số bài viết sau khi lọc
            $perPage, // Số bài viết mỗi trang
            $currentPage, // Trang hiện tại
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()] // Đường dẫn phân trang
        );

        return view('frontend.category', compact('category', 'posts'));
    }

    public function getAllLatestPosts(Request $request)
    {


        // Get all posts, ordered by the most recent first
        // $latestPosts = Post::where('status', 'public')
        //     ->orderBy('created_at', 'desc')
        //     ->paginate(12);  // Paginate the results

        $allPosts = Cache::get('all_posts');

        // Lọc các bài viết theo thể loại
        $latestPosts = $allPosts->sortByDesc('created_at');

        // Phân trang kết quả
        $currentPage = $request->input('page', 1); // Lấy trang hiện tại (mặc định là trang 1)
        $perPage = 12; // Số bài viết mỗi trang
        $offset = ($currentPage - 1) * $perPage; // Vị trí bắt đầu của các bài viết trên trang hiện tại

        // Cắt bớt các bài viết theo số trang
        $currentItems = $latestPosts->slice($offset, $perPage)->values();

        $latestPosts = new LengthAwarePaginator(
            $currentItems, // Các bài viết của trang hiện tại
            $latestPosts->count(), // Tổng số bài viết sau khi lọc
            $perPage, // Số bài viết mỗi trang
            $currentPage, // Trang hiện tại
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()] // Đường dẫn phân trang
        );

        // Return the view with the latest posts
        return view('frontend.latest_posts', compact('latestPosts'));
    }


}
