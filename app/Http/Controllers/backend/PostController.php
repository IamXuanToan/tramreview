<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\AdminSocialLink;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\UserActivitylog;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;
use Http;
use Illuminate\Http\Request;
use Log;
use Session;
use Storage;
use Swis\Laravel\Fulltext\Search;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        Session::put("ModuleActive", "post");
    }

    public function index(Request $request)
    {
        $nameModule = "post";
        $nameModuleVietnamese = "bài viết";
        $status = $request->input('status', 'all'); // Mặc định là "all"
        $search = $request->input("search");


        $num_post = 10;
        // Khởi tạo query builder
        $query = Post::query();

        // Thêm điều kiện check_at null
        if ($status === 'check_at') {
            $query = $query->whereNull('check_at');
        }

        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        if (!$permission) {
            $query = $query->where('admin_id', auth('admin')->user()->id);
        }

        // Tìm kiếm full-text
        $postIds = [];
        if ($search) {
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, Post::class);
            $postIds = $searchResults->pluck('indexable.id')->toArray();
            $query = Post::whereIn('id', $postIds);
        }

        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->count(),

            'public' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->where("status", "public")->count(),

            'scheduled' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->where("status", "scheduled")->count(),

            'pending' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->where("status", "pending")->count(),

            'archived' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->where("status", "archived")->count(),

            'draft' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->where("status", "draft")->count(),

            'trash' => Post::onlyTrashed()->when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->count(),

            'check_at' => Post::when($search, function ($q) use ($postIds) {
                $q->whereIn('id', $postIds);
            })->whereNull('check_at')->count(),
        ];

        // Kiểm tra điều kiện status
        if ($status === 'trash') {
            // Lấy dữ liệu đã xóa mềm
            $posts = $query->onlyTrashed()->orderBy("id", "DESC")->paginate($num_post);
        } elseif ($status != 'all' && $status != 'check_at') {
            $posts = $query->where("status", $status)->orderBy("id", "DESC")->paginate($num_post);
        } elseif ($status === 'check_at') {
            $posts = $query->orderBy("id", "DESC")->paginate($num_post);
        } else {
            $posts = $query->orderBy("id", "DESC")->paginate($num_post);
        }

        return view("backend.post.index", [
            'posts' => $posts,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
            'nameModule' => $nameModule,
            'nameModuleVietnamese' => $nameModuleVietnamese,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // Lấy danh mục cha có status = public, đồng thời lấy luôn danh mục con
        $categories = Category::whereNull('parent_id')
            ->where('status', 'public')
            ->with('children')
            ->get();

        return view('backend.post.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 📝 Xác thực dữ liệu đầu vào
        $validated = $request->validate([
            'title' => 'required|string|unique:posts,title',
            'category_id' => 'required|exists:categories,id',
            'meta_description' => 'required|string',
            'short_description' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'required|image',
            'status' => 'required|in:draft,pending,scheduled,public,archived',
            'scheduled_at' => [
                'nullable',
                'required_if:status,scheduled',
                'date',
                function ($attribute, $value, $fail) {
                    $now = now()->addMinutes(30);
                    if ($value && Carbon::parse($value)->lessThan($now)) {
                        $fail('Thời gian lên lịch phải ít nhất 30 phút sau thời điểm hiện tại.');
                    }
                }
            ],
        ]);

        $validated['admin_id'] = auth('admin')->id() ?? 1; // Nếu không có user đăng nhập

        // 📂 Tạo thư mục lưu ảnh theo ngày
        $upload_dir = "uploads/" . date('Y/m/d') . "/";
        Storage::disk('public')->makeDirectory($upload_dir);

        // 🖼️ Xử lý và lưu ảnh thumbnail
        if ($request->hasFile('thumbnail')) {
            $thumbnailFile = $request->file('thumbnail');
            $originalFileName = $thumbnailFile->getClientOriginalName(); // Lấy tên file gốc
            $fileInfo = pathinfo($originalFileName);
            $extension = $fileInfo['extension'];
            $fileNameWithoutExt = $fileInfo['filename'];

            // 📌 Tạo tên file mới cho thumbnail
            $thumbnailPath = 'thumbnails/' . $originalFileName;

            // Nếu file đã tồn tại thì tự động đổi tên
            $k = 1;
            while (Storage::disk('public')->exists($thumbnailPath)) {
                $originalFileNewName = $fileNameWithoutExt . '-Copy(' . $k . ').' . $extension;
                $thumbnailPath = 'thumbnails/' . $originalFileNewName;
                $k++;
            }

            // Lưu ảnh thumbnail
            $thumbnailContent = file_get_contents($thumbnailFile->getRealPath());
            Storage::disk('public')->put($thumbnailPath, $thumbnailContent);

            // Gán đường dẫn ảnh thumbnail vào validated
            $validated['thumbnail'] = $thumbnailPath;
        }

        // ✅ Tạo bài viết (record trong CSDL)
        $post = Post::create($validated);

        // ✅ Xử lý từng ảnh trong nội dung (cho phép tải từ URL lẫn file từ Elfinder)
        preg_match_all(
            '/<img[^>]+src=["\']?([^"\'>]+)["\']?[^>]*alt=["\']?([^"\'>]*)["\']?/i',
            $validated['content'],
            $matches
        );
        $images = $matches[1]; // Danh sách src của ảnh
        $altTexts = $matches[2]; // Danh sách alt text

        // ✅ Xử lý từng ảnh trong nội dung (cho phép tải từ URL lẫn file từ Elfinder)
        foreach ($images as $index => $oldUrl) {
            // Sử dụng tên file làm alt text (không có phần mở rộng)
            $altText = !empty($altTexts[$index]) ? $altTexts[$index] : null;
            $fileName = pathinfo($oldUrl);
            $baseFileName = $fileName['filename']; // Lấy tên file không có phần mở rộng

            $extension = $fileName['extension']; // Lấy phần mở rộng của file
            $newUrl = $upload_dir . $baseFileName . '.' . $extension;

            // 🔄 Đổi tên nếu trùng
            $k = 1;
            while (Storage::disk('public')->exists($newUrl)) {
                $newUrl = $upload_dir . $baseFileName . "-Copy({$k})." . $extension;
                $k++;
            }

            // Xử lý ảnh từ URL hoặc từ file local (Elfinder)
            if (strpos($oldUrl, 'http') === 0) {
                // Ảnh từ URL bên ngoài
                $client = new Client();
                try {
                    // Gửi request GET đến URL
                    $response = $client->get($oldUrl, [
                        'timeout' => 10, // Timeout sau 10 giây nếu server không phản hồi
                        'http_errors' => false, // Không throw exception nếu HTTP status code không phải 200
                    ]);

                    // Kiểm tra HTTP status code
                    if ($response->getStatusCode() !== 200) {
                        Log::error("Không thể tải ảnh từ URL: {$oldUrl} - HTTP Code: " . $response->getStatusCode());
                        continue;
                    }

                    // Lấy nội dung ảnh từ response
                    $imageContent = $response->getBody()->getContents();

                    // Lưu ảnh vào storage
                    Storage::disk('public')->put($newUrl, $imageContent);

                } catch (\Exception $e) {
                    Log::error("Lỗi khi tải ảnh từ URL: {$oldUrl} | Chi tiết lỗi: " . $e->getMessage());
                }
            } else {
                // Ảnh từ Elfinder (đường dẫn local)
                $imagePath = public_path($oldUrl);
                if (!file_exists($imagePath)) {
                    continue;
                }

                // Đọc ảnh và lưu vào thư mục storage
                $imageContent = file_get_contents($imagePath);
                Storage::disk('public')->put($newUrl, $imageContent);
            }

            // 🔍 Lấy thông tin ảnh trong storage và lưu vào bảng post_images
            $imagePathInStorage = Storage::disk('public')->path($newUrl);
            // dd( $imagePathInStorage);
            if (file_exists($imagePathInStorage)) {
                $imageInfo = getimagesize($imagePathInStorage);
                $mimeType = $imageInfo['mime'] ?? null;
                $size = round(filesize($imagePathInStorage) / 1024, 2); // Kích thước KB

                PostImage::create([
                    'post_id' => $post->id,
                    'image_path' => $newUrl,
                    'alt_text' => $altText, // Lưu alt text là tên file không có phần mở rộng
                    'mime_type' => $mimeType,
                    'size' => $size,
                    'admin_id' => auth('admin')->user()->id ?? 1, // hoặc 1 nếu không có user
                ]);
            }

            // 🔄 Cập nhật đường dẫn ảnh trong nội dung thành URL tuyệt đối và cập nhật alt text
            $validated['content'] = str_replace($oldUrl, asset('storage/' . $newUrl), $validated['content']);
        }



        // ✅ Cập nhật lại bài viết với nội dung mới
        $post->update(['content' => $validated['content']]);

        if ($post) {
            $new_values = $post->only([
                'id',
                'admin_id',
                'category_id',
                'title',
                'content',
                'thumbnail',
                'meta_description',
                'short_description',
                'status',
                'check_at',
                'scheduled_at'
            ]);

            $post->addActivityLog($post, 'create', [], $new_values);
            emotify('success', 'Tạo bài viết mới thành công.');
            return redirect()->route('post.index');
        }

        emotify('error', 'Tạo bài viết mới thất bại.');
        return back()->withInput();
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::find($id);
        if (!$permission) {
            $post = Post::where('id', $id)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }

        if (!$post) {
            emotify('error', 'Bài viết không tồn tại.');
            return redirect()->back();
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

        return view('backend.post.show', compact('post', 'latestPosts', 'nameRoles', 'socials', 'adminPosts', 'relatedPosts', 'num_comment'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::find($id);
        if (!$permission) {
            $post = Post::where('id', $id)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }

        if (!$post) {
            emotify('error', 'Bài viết không tồn tại.');
            return redirect()->back();
        }
        // Lấy danh mục cha có status = public, đồng thời lấy luôn danh mục con
        $categories = Category::where('status', 'public')
            ->where('id', '!=', $post->category_id)
            ->orWhere('id', $post->category_id)
            ->with('children')
            ->get();

        return view('backend.post.edit', compact('categories', 'post'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::find($id);
        if (!$permission) {
            $post = Post::where('id', $id)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }

        if (!$post) {
            emotify('error', 'Bài viết không tồn tại.');
            return redirect()->back();
        }

        $old_slug = $post->slug;
        $old_values = $post->only([
            'id',
            'admin_id',
            'category_id',
            'title',
            'content',
            'thumbnail',
            'meta_description',
            'short_description',
            'status',
            'check_at',
            'scheduled_at'
        ]);

        $oldContent = $post->content;
        $imageNameOlds = [];
        $relativePaths = [];

        $validated = $request->validate([
            'title' => 'required|string|unique:posts,title,' . $id,
            'category_id' => 'required|exists:categories,id',
            'meta_description' => 'required|string',
            'short_description' => 'required|string',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|image',
            'status' => 'required|in:draft,pending,scheduled,public,archived',
            'scheduled_at' => [
                'nullable',
                'required_if:status,scheduled',
                'date',
                function ($attribute, $value, $fail) {
                    $now = now()->addMinutes(30);
                    if ($value && Carbon::parse($value)->lessThan($now)) {
                        $fail('Thời gian lên lịch phải ít nhất 30 phút sau thời điểm hiện tại.');
                    }
                }
            ],
        ]);

        // Tạo thư mục lưu ảnh theo ngày
        $upload_dir = "uploads/" . date('Y/m/d') . "/";
        Storage::disk('public')->makeDirectory($upload_dir);

        // Xử lý ảnh thumbnail
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            $thumbnailFile = $request->file('thumbnail');
            $originalFileName = $thumbnailFile->getClientOriginalName();
            $fileInfo = pathinfo($originalFileName);
            $extension = $fileInfo['extension'];
            $fileNameWithoutExt = $fileInfo['filename'];

            $thumbnailPath = 'thumbnails/' . $originalFileName;

            // Đổi tên nếu ảnh trùng
            $k = 1;
            while (Storage::disk('public')->exists($thumbnailPath)) {
                $originalFileNewName = $fileNameWithoutExt . '-Copy(' . $k . ').' . $extension;
                $thumbnailPath = 'thumbnails/' . $originalFileNewName;
                $k++;
            }

            // Lưu ảnh thumbnail
            $thumbnailContent = file_get_contents($thumbnailFile->getRealPath());
            Storage::disk('public')->put($thumbnailPath, $thumbnailContent);
            $validated['thumbnail'] = $thumbnailPath;
        }

        // Xử lý ảnh trong nội dung bài viết
        if (!empty($validated['content']) && $validated['content'] != $oldContent) {
            // Lấy ảnh trong nội dung cũ
            $imageNameOlds = PostImage::where('post_id', $post->id)->get();

            preg_match_all(
                '/<img[^>]+src=["\']?([^"\'>]+)["\']?[^>]*alt=["\']?([^"\'>]*)["\']?/i',
                $validated['content'],
                $matches
            );

            $images = $matches[1];  // Danh sách src của ảnh
            $altTexts = $matches[2];  // Danh sách alt text

            // Xử lý ảnh mới
            foreach ($images as $index => $imgUrl) {
                $altText = !empty($altTexts[$index]) ? $altTexts[$index] : null;

                // Lấy tên file không có phần mở rộng để làm alt text
                $fileName = pathinfo($imgUrl);
                $baseFileName = $fileName['filename']; // Lấy tên file không có phần mở rộng

                // Nếu ảnh là URL đã có trên hệ thống, chỉ cần lưu đường dẫn tương đối
                if (strpos($imgUrl, asset('storage/')) !== false) {
                    $relativePaths[] = str_replace(asset('storage') . '/', '', $imgUrl);
                    continue;
                }

                // Xử lý ảnh từ URL ngoài hệ thống
                $extension = isset($fileName['extension']) ? $fileName['extension'] : 'webp'; // Nếu không có phần mở rộng, gán mặc định là 'webp'
                $newUrl = $upload_dir . $baseFileName . '.' . $extension; // Tạo đường dẫn cho ảnh mới

                // Đổi tên nếu trùng
                $k = 1;
                while (Storage::disk('public')->exists($newUrl)) {
                    $newUrl = $upload_dir . $baseFileName . "-Copy({$k})." . $extension;
                    $k++;
                }

                // Tải ảnh từ URL bên ngoài
                if (strpos($imgUrl, 'http') === 0) {
                    $client = new Client();
                    try {
                        $response = $client->get($imgUrl, [
                            'timeout' => 10, // Thời gian chờ 10 giây
                            'http_errors' => false, // Không ném exception khi mã lỗi không phải 200
                        ]);

                        // Kiểm tra HTTP status code
                        if ($response->getStatusCode() !== 200) {
                            Log::error("Không thể tải ảnh từ URL: {$imgUrl} - HTTP Code: " . $response->getStatusCode());
                            continue; // Bỏ qua ảnh không tải được
                        }

                        // Lấy nội dung ảnh từ response
                        $imageContent = $response->getBody()->getContents();

                        // Lưu ảnh vào thư mục lưu trữ
                        Storage::disk('public')->put($newUrl, $imageContent);

                    } catch (\Exception $e) {
                        Log::error("Lỗi khi tải ảnh từ URL: {$imgUrl} | Chi tiết lỗi: " . $e->getMessage());
                        continue; // Bỏ qua ảnh không tải được và tiếp tục xử lý ảnh tiếp theo
                    }
                } else {
                    // Ảnh từ hệ thống nội bộ (Elfinder)
                    $imagePath = public_path($imgUrl);
                    if (file_exists($imagePath)) {
                        $imageContent = file_get_contents($imagePath);
                        Storage::disk('public')->put($newUrl, $imageContent);
                    } else {
                        Log::error("Ảnh không tồn tại tại đường dẫn hệ thống nội bộ: {$imgUrl}");
                        continue; // Bỏ qua ảnh nếu không tìm thấy trong hệ thống nội bộ
                    }
                }
                // 🔍 Lấy thông tin ảnh trong storage và lưu vào bảng post_images
                $imagePathInStorage = Storage::disk('public')->path($newUrl);
                // dd( $imagePathInStorage);
                if (file_exists($imagePathInStorage)) {
                    $imageInfo = getimagesize($imagePathInStorage);
                    $mimeType = $imageInfo['mime'] ?? null;
                    $size = round(filesize($imagePathInStorage) / 1024, 2); // Kích thước KB

                    PostImage::create([
                        'post_id' => $post->id,
                        'image_path' => $newUrl,
                        'alt_text' => $altText, // Lưu alt text là tên file không có phần mở rộng
                        'mime_type' => $mimeType,
                        'size' => $size,
                        'admin_id' => auth('admin')->user()->id ?? 1, // hoặc 1 nếu không có user
                    ]);
                }

                // Cập nhật lại URL ảnh trong nội dung thành URL tuyệt đối
                $validated['content'] = str_replace($imgUrl, asset('storage/' . $newUrl), $validated['content']);
            }

        } else {
            unset($validated['content']);
        }

        // Xóa ảnh cũ không còn trong nội dung
        if ($imageNameOlds) {
            foreach ($imageNameOlds as $imageNameOld) {
                if (!in_array($imageNameOld->image_path, $relativePaths)) {
                    Storage::disk('public')->delete($imageNameOld->image_path);
                    $imageNameOld->delete();
                }
            }
        }

        $validated['old_slug'] = $old_slug;

        if ($post->update($validated)) {
            $new_values = $post->only([
                'id',
                'admin_id',
                'category_id',
                'title',
                'content',
                'thumbnail',
                'meta_description',
                'short_description',
                'status',
                'check_at',
                'scheduled_at'
            ]);

            $post->addActivityLog($post, 'update', $old_values, $new_values);
            emotify('success', 'Cập nhật bài viết thành công.');
            return redirect()->back();
        }

        emotify('error', 'Cập nhật bài viết thất bại.');
        return back()->withInput();
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $postID)
    {
        //
        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::find($postID);
        if (!$permission) {
            $post = Post::where('id', $postID)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }

        if ($post) {

            $old_values = $post->only([
                'id',
                'admin_id',
                'category_id',
                'title',
                'content',
                'thumbnail',
                'meta_description',
                'short_description',
                'status',
                'check_at',
                'scheduled_at'
            ]);

            $post->addActivityLog($post, 'delete', $old_values, []);

            $post->delete();
            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa bài viết thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa bài viết thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', Post::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', Post::class)->where('causer_id', auth('admin')->user()->id)->latest()->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không quyền truy cập.');
            return redirect()->back();
        }

        return view('backend.post.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }
        return view('backend.post.history_detail', compact('log'));
    }


    public function restore(int $postID)
    {
        //


        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::withTrashed()->find($postID);
        if (!$permission) {
            $post = Post::withTrashed()->where('id', $postID)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }


        if ($post) {
            $old_values = $post->only([
                'id',
                'admin_id',
                'category_id',
                'title',
                'content',
                'thumbnail',
                'meta_description',
                'short_description',
                'status',
                'check_at',
                'scheduled_at'
            ]);

            $post->addActivityLog($post, 'restore', $old_values, []);

            $post->restore();
            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục bài viết thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục bài viết thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $postID)
    {
        $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
        $post = Post::withTrashed()->find($postID);
        if (!$permission) {
            $post = Post::withTrashed()->where('id', $postID)
                ->where('admin_id', auth('admin')->user()->id)
                ->first();
        }

        if ($post) {

            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            if ($post->thumbnail_mobile) {
                Storage::disk('public')->delete($post->thumbnail_mobile);
            }

            // Lấy danh sách các ảnh liên quan của bài viết
            $postImages = PostImage::where('post_id', $post->id)->get();
            foreach ($postImages as $image) {
                // Xóa file ảnh từ storage
                Storage::disk('public')->delete($image->image_path);
                // Xóa record trong DB
                $image->delete();
            }

            $old_values = $post->only([
                'id',
                'admin_id',
                'category_id',
                'title',
                'content',
                'thumbnail',
                'meta_description',
                'short_description',
                'status',
                'check_at',
                'scheduled_at'
            ]);

            $post->addActivityLog($post, 'forceDelete', $old_values, []);
            // Xóa bài viết khỏi DB
            $post->forceDelete();

            return response()->json([
                "code" => "success",
                "status" => "Xóa bài viết vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa bài viết vĩnh viễn thất bại",
            ]);
        }
    }



    // hàm chỉnh sửa action 

    public function updateAction(Request $request)
    {
        // $action = 1;
        $action = $request->action;
        $selecteds = $request->selecteds;
        $error = 0;

        if ($action == "delete") {
            foreach ($selecteds as $selected) {
                $post = Post::find($selected);
                if ($post) {
                    $old_values = $post->only([
                        'id',
                        'admin_id',
                        'category_id',
                        'title',
                        'content',
                        'thumbnail',
                        'meta_description',
                        'short_description',
                        'status',
                        'check_at',
                        'scheduled_at'
                    ]);

                    $post->addActivityLog($post, 'delete', $old_values, []);
                    $post->delete();
                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $post = Post::withTrashed()->find($selected);
                if ($post) {
                    $old_values = $post->only([
                        'id',
                        'admin_id',
                        'category_id',
                        'title',
                        'content',
                        'thumbnail',
                        'meta_description',
                        'short_description',
                        'status',
                        'check_at',
                        'scheduled_at'
                    ]);

                    $post->addActivityLog($post, 'restore', $old_values, []);
                    $post->restore();
                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $post = Post::withTrashed()->find($selected);
                $permission = auth('admin')->user()->hasPermissionTo('post.view_all');
                $post = Post::withTrashed()->find($postID);
                if (!$permission) {
                    $post = Post::withTrashed()->where('id', $postID)
                        ->where('admin_id', auth('admin')->user()->id)
                        ->first();
                }

                if ($post) {
                    if ($post->thumbnail) {
                        Storage::disk('public')->delete($post->thumbnail);
                    }

                    if ($post->thumbnail_mobile) {
                        Storage::disk('public')->delete($post->thumbnail_mobile);
                    }

                    // Lấy danh sách các ảnh liên quan của bài viết
                    $postImages = PostImage::where('post_id', $post->id)->get();
                    foreach ($postImages as $image) {
                        // Xóa file ảnh từ storage
                        Storage::disk('public')->delete($image->image_path);
                        // Xóa record trong DB
                        $image->delete();
                    }

                    $old_values = $post->only([
                        'id',
                        'admin_id',
                        'category_id',
                        'title',
                        'content',
                        'thumbnail',
                        'meta_description',
                        'short_description',
                        'status',
                        'check_at',
                        'scheduled_at'
                    ]);

                    $post->addActivityLog($post, 'forceDelete', $old_values, []);
                    // Xóa bài viết khỏi DB
                    $post->forceDelete();
                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $post = Post::find($selected);
                $old_values = $post->only([
                    'id',
                    'admin_id',
                    'category_id',
                    'title',
                    'content',
                    'thumbnail',
                    'meta_description',
                    'short_description',
                    'status',
                    'check_at',
                    'scheduled_at'
                ]);
                if ($post) {
                    if ($action !== 'scheduled') {
                        $post->scheduled_at = null;
                    }
                    $post->status = $action;


                    $post->save();

                    $new_values = $post->only([
                        'id',
                        'admin_id',
                        'category_id',
                        'title',
                        'content',
                        'thumbnail',
                        'meta_description',
                        'short_description',
                        'status',
                        'check_at',
                        'scheduled_at'
                    ]);
                    $post->addActivityLog($post, 'update', $old_values, $new_values);
                } else {
                    $error = 1;
                }
            }
        }

        if ($error == 0) {
            return response()->json(
                [
                    "code" => "success",
                    "status" => "Thực hiện thay đổi hàng loạt thành công",
                ]
            );
        } else {
            return response()->json(
                [
                    "code" => "error",
                    "status" => "Thực hiện thay đổi hàng loạt thất bại",
                ]
            );
        }

    }

    public function checkAt(Post $post)
    {
        // Cập nhật check_at về thời gian hiện tại
        $post->update(['check_at' => now()]);

        emotify('success', 'Kiểm tra bài viết thành công.');

        return redirect()->route('post.index');
    }

}
