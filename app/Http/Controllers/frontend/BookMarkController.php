<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Session;

class BookMarkController extends Controller
{
    //
    function index()
    {
        Session::put('ActiveProfile', 'bookmark');

        $bookmarks = Bookmark::where('user_id', auth()->user()->id)
            ->whereHas('post', function ($query) {
                $query->where('status', 'public');
            })
            ->latest()->paginate(10);

        // dd($bookmarks);
        return view('frontend.profile.bookmark', compact('bookmarks'));
    }

    function postBookmark(Request $request)
    {
        $post_id = $request->post_id;
        $user_id = $request->userId;

        //Kiểm tra xem post_id và user_id có null hoặc rỗng không?
        if (empty($post_id) && empty($user_id)) {
            // Nếu dúng trả về error
            return response()->json([
                'status' => 'error',
            ]);
        }

        // Kiểm tra xem bookmark đã tồn tài chưa
        $bookmark = Bookmark::where('user_id', $user_id)
            ->where('post_id', $post_id)->first();

        if (!$bookmark) {
            // Nếu chưa có thì tạo
            $bookmark = Bookmark::create([
                'post_id' => $post_id,
                'user_id' => $user_id,
            ]);
            if ($bookmark) {
                return response()->json([
                    'status' => 'success',
                ]);
            }
        }

        return response()->json([
            'status' => 'error',
        ]);
    }

    function deleteBookmark(Request $request)
    {
        $post_id = $request->post_id;
        $user_id = $request->userId;

        //Kiểm tra xem post_id và user_id có null hoặc rỗng không?
        if (empty($post_id) && empty($user_id)) {
            // Nếu dúng trả về error
            return response()->json([
                'status' => 'error',
            ]);
        }

        // Kiểm tra xem bookmark đã tồn tài chưa
        $bookmark = Bookmark::where('user_id', $user_id)
            ->where('post_id', $post_id)->first();

        if ($bookmark) {
            // Nếu tồn tại thì xóa
            $bookmark->delete();
            return response()->json([
                'status' => 'success',
            ]);

        }

        return response()->json([
            'status' => 'error',
        ]);
    }

    function deleteBookmarkProfile($id)
    {
        $bookmark = Bookmark::findOrFail($id);
        $bookmark->delete();

        emotify('success', 'Xóa bài viết thành công.');
        return back();
    }

    function deleteBookmarkAllProfile($id)
    {
        $bookmarks = Bookmark::where('user_id', $id)->get();

        if ($bookmarks) {
            foreach ($bookmarks as $bookmark) {
                $bookmark->delete();
            }

            emotify('success', 'Xóa tất cả bài viết thành công.');
            return back();
        }


        emotify('error', 'Xóa tất cả bài viết thất bại.');
        return back();
    }
}
