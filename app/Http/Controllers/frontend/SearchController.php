<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Swis\Laravel\Fulltext\Search;

class SearchController extends Controller
{
    //
    public function search(Request $request)
    {
        $query = $request->input('q');
        $sortBy = $request->input('sap-xep'); // Mặc định là 'moi-nhat'

        $allPosts = Cache::get('all_posts');

        $searchFullText = new Search();
        $searchResults = $searchFullText->runForClass($query, Post::class);
        $postIds = $searchResults->pluck('indexable.id')->toArray();

        $posts = $allPosts->whereIn('id', $postIds);

        // Sắp xếp bài viết
        if ($sortBy == 'xem-nhieu-nhat') {
            $posts = $posts->sortByDesc('views_count');
        } else {
            $posts = $posts->sortByDesc('created_at');
        }

        // Phân trang kết quả tìm kiếm
        $currentPage = $request->input('page', 1); // Lấy trang hiện tại (mặc định là trang 1)
        $perPage = 10; // Số bài viết mỗi trang
        $offset = ($currentPage - 1) * $perPage; // Vị trí bắt đầu của các bài viết trên trang hiện tại

        // Cắt bớt các bài viết theo số trang
        $currentItems = $posts->slice($offset, $perPage)->values();

        // Tạo LengthAwarePaginator
        $posts = new LengthAwarePaginator(
            $currentItems, // Các bài viết của trang hiện tại
            $posts->count(), // Tổng số bài viết sau khi lọc
            $perPage, // Số bài viết mỗi trang
            $currentPage, // Trang hiện tại
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()] // Đường dẫn phân trang
        );

        // Phân trang kết quả tìm kiếm
        // $posts = $posts->paginate(10);


        // Trả về view với kết quả tìm kiếm
        return view('frontend.search', compact('posts', 'query', 'sortBy'));
    }

}
