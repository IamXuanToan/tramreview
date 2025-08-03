<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Audit;
use App\Models\Category;
use App\Models\UserActivitylog;
use Illuminate\Http\Request;
use Session;

class PostCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        Session::put("ModuleActive", "category");
    }
    public function index(Request $request)
    {
        $nameModule = "post-category";
        $nameModuleVietnamese = "danh mục";
        $status = $request->input('status', 'all');
        $search = $request->input("search");

        // Khởi tạo query builder chỉ lấy danh mục cha (parent_id là null)
        $query = Category::whereNull('parent_id')->with('children'); // Chỉ lấy các danh mục cha

        // Kiểm tra trạng thái và thay đổi query cho phù hợp
        if ($status === 'trash') {
            // Nếu trạng thái là 'trash', lấy dữ liệu đã xóa mềm
            $query = $query->onlyTrashed();
        }

        // Sắp xếp theo id giảm dần
        $categoriess = $query->orderBy("id", "DESC")->get();

        // Đếm số lượng danh mục theo từng trạng thái
        $counts = [
            'all' => Category::whereNull('parent_id')->count(),
            'public' => Category::where("status", "public")->whereNull('parent_id')->count(),
            'pending' => Category::where("status", "pending")->whereNull('parent_id')->count(),
            'archived' => Category::where("status", "archived")->whereNull('parent_id')->count(),
            'trash' => Category::onlyTrashed()->whereNull('parent_id')->count(),
        ];

        return view('backend.category.index', compact('categoriess', 'counts', 'status', 'nameModule', 'nameModuleVietnamese'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Lấy danh mục cha có status = public, đồng thời lấy luôn danh mục con
        $categories = Category::whereNull('parent_id')
            ->where('status', 'public')
            ->with('children')
            ->get();

        return view('backend.category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|unique:categories,name',
            'description' => 'required|string|min:2',
            'parent_id' => 'nullable|exists:categories,id', // Kiểm tra nếu parent_id tồn tại
        ]);

        // Kiểm tra xem parent_id có phải là một danh mục con không
        if ($request->parent_id) {
            $parentCategory = Category::find($request->parent_id);
            // dd($parentCategory);
            // Nếu danh mục cha có parent_id (tức là nó là danh mục con), thì không thể chọn làm parent
            if ($parentCategory && $parentCategory->parent_id !== null) {
                emotify('error', 'Danh mục không thể chọn.');
                return back()->withInput();
            }
        }


        $category = Category::create([
            'name' => $validated['name'],
            'parent_id' => $request->parent_id,
            'description' => $validated['description'],
            'status' => $request->status,
        ]);

        if ($category) {
            $new_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);
            $category->addActivityLog($category, 'create', [], $new_values);

            emotify('success', 'Tạo danh mục bài viết mới thành công.');
            return back();
        }

        emotify('error', 'Tạo danh mục bài viết mới thất bại.');
        return back()->withInput();
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $category = Category::find($id);

        if (!$category) {
            emotify('error', 'Không tồn tại dữ liệu trong hệ thống.');

            return redirect()->route('post-category.index');
        }
        // Lấy danh mục cha có status = public, đồng thời lấy luôn danh mục con
        $categories = Category::whereNull('parent_id')
            ->where('status', 'public')
            ->with('children')
            ->get();

        return view('backend.category.show', compact('categories', 'category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $category = Category::find($id);

        if (!$category) {
            emotify('error', 'Không tồn tại dữ liệu trong hệ thống.');

            return redirect()->route('post-category.index');
        }

        // Lấy danh mục cha có status = public, đồng thời lấy luôn danh mục con
        $categories = Category::whereNull('parent_id')
            ->where('status', 'public')
            ->with('children')
            ->get();

        return view('backend.category.edit', compact('categories', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            emotify('error', 'Không tồn tại dữ liệu trong hệ thống.');
            return redirect()->route('post-category.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|unique:categories,name,' . $id,
            'description' => 'required|string|min:2',
            'sort_order' => 'required|integer',
            'parent_id' => 'nullable|exists:categories,id', // Kiểm tra nếu parent_id tồn tại
        ]);

        // Kiểm tra nếu danh mục cố gắng làm cha chính nó
        if ($request->parent_id && $category->id == $validated['parent_id']) {
            emotify('error', 'Danh mục không thể là cha của chính nó.');
            return back()->withInput();
        }

        // Kiểm tra xem parent_id có phải là một danh mục con không
        if ($request->parent_id) {
            $parentCategory = Category::find($request->parent_id);

            // Nếu danh mục cha có parent_id (tức là nó là danh mục con), thì không thể chọn làm parent
            if ($parentCategory && $parentCategory->parent_id !== null) {
                emotify('error', 'Danh mục chọn danh mục này.');
                return back()->withInput();
            }
        }

        $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

        $category->name = $validated['name'];
        $category->parent_id = $request->parent_id;
        $category->description = $validated['description'];
        $category->sort_order = $validated['sort_order'];
        $category->status = $request->status;

        if ($category->save()) {
            $new_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);
            $category->addActivityLog($category, 'update', $old_values, $new_values);

            emotify('success', 'Chỉnh sửa danh mục bài viết thành công.');
            return back()->withInput();
        }

        emotify('error', 'Chỉnh sửa danh mục bài viết thất bại.');
        return back()->withInput();
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $post_category)
    {
        $category = Category::find($post_category);

        if ($category) {
            // Xóa tất cả danh mục con trước khi xóa danh mục cha
            $this->deleteChildren($category);

            $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

            $category->addActivityLog($category, 'delete', $old_values, []);
            // Xóa danh mục cha
            $category->delete();

            return response()->json([
                "code" => "success",
                "status" => "Xóa tạm thời danh mục bài viết thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa tạm thời danh mục bài viết thất bại",
            ]);
        }
    }


    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', Category::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', Category::class)
            ->where('causer_id', auth('admin')->user()->id)
            ->latest()
            ->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không quyền truy cập.');
            return redirect()->back();
        }

        // dd($unreadLogs);
        return view('backend.category.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {

        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }
        return view('backend.category.history_detail', compact('log'));
    }

    /**
     * Xóa đệ quy tất cả danh mục con của danh mục hiện tại
     */


    private function deleteChildren($category)
    {
        foreach ($category->children as $child) {
            $this->deleteChildren($child); // Xóa danh mục con của danh mục con
            $child->delete(); // Xóa danh mục con hiện tại
        }
    }
    // hàm chỉnh sửa action 

    public function updateAction(Request $request)
    {
        // Lấy giá trị hành động (action) từ request, ví dụ: "delete", "restore", "forceDelete" hoặc một trạng thái khác
        $action = $request->action;

        // Lấy danh sách các ID danh mục được chọn để thực hiện thao tác hàng loạt
        $selecteds = $request->selecteds;

        // Biến kiểm tra lỗi, nếu gặp bất kỳ danh mục nào không tìm thấy sẽ gán error = 1
        $error = 0;

        // Nếu hành động là "delete" (xóa mềm)
        if ($action == "delete") {
            foreach ($selecteds as $selected) {
                // Tìm danh mục theo ID (chỉ lấy danh mục không bị xóa mềm)
                $category = Category::find($selected);
                if ($category) {
                    // Gọi hàm đệ quy để xóa tất cả các danh mục con của danh mục hiện tại
                    $this->deleteChildren($category);

                    $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

                    $category->addActivityLog($category, 'delete', $old_values, []);
                    // Xóa danh mục cha (xóa mềm)
                    $category->delete();
                } else {
                    // Nếu không tìm thấy danh mục, đánh dấu lỗi
                    $error = 1;
                }
            }
        }
        // Nếu hành động là "restore" (khôi phục danh mục đã xóa mềm)
        elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                // Tìm danh mục theo ID, bao gồm cả những danh mục đã bị xóa mềm
                $category = Category::withTrashed()->find($selected);
                if ($category) {
                    // Khôi phục danh mục cha
                    $category->restore();
                    $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

                    $category->addActivityLog($category, 'restore', $old_values, []);
                    // Gọi hàm đệ quy để khôi phục tất cả danh mục con của danh mục này
                    $this->restoreChildren($category);
                } else {
                    // Nếu không tìm thấy danh mục, đánh dấu lỗi
                    $error = 1;
                }
            }
        }
        // Nếu hành động là "forceDelete" (xóa vĩnh viễn)
        elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                // Tìm danh mục theo ID, bao gồm cả các danh mục đã bị xóa mềm
                $category = Category::withTrashed()->find($selected);
                if ($category) {
                    // Xóa vĩnh viễn danh mục cha
                    $category->forceDelete();
                    $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

                    $category->addActivityLog($category, 'forceDelete', $old_values, []);
                    // Gọi hàm đệ quy để xóa vĩnh viễn tất cả danh mục con của danh mục này
                    $this->forceDeleteChildren($category);
                } else {
                    // Nếu không tìm thấy danh mục, đánh dấu lỗi
                    $error = 1;
                }
            }
        }
        // Trường hợp còn lại, xem như hành động là thay đổi trạng thái của danh mục
        else {
            foreach ($selecteds as $selected) {
                // Tìm danh mục theo ID (chỉ lấy danh mục không bị xóa mềm)
                $category = Category::find($selected);
                $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

                if ($category) {
                    // Cập nhật thuộc tính status của danh mục cha
                    $category->status = $action;

                    $category->save();

                    $new_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

                    $category->addActivityLog($category, 'update', $old_values, $new_values);
                    // Cập nhật trạng thái cho tất cả danh mục con của danh mục hiện tại
                    $this->updateChildrenStatus($category, $action);
                } else {
                    // Nếu không tìm thấy danh mục, đánh dấu lỗi
                    $error = 1;
                }
            }
        }


        // Trả về phản hồi JSON dựa trên kết quả thao tác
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

    /**
     * Hàm đệ quy để cập nhật trạng thái cho tất cả các danh mục con.
     */
    private function updateChildrenStatus($category, $status)
    {
        // Lấy tất cả danh mục con của danh mục hiện tại
        $children = $category->children;

        foreach ($children as $child) {
            // Cập nhật trạng thái cho danh mục con
            $child->status = $status;
            $child->save();

            // Gọi đệ quy để cập nhật trạng thái cho các danh mục con của danh mục con
            $this->updateChildrenStatus($child, $status);
        }
    }


    public function restore(int $post_category)
    {
        //

        $category = Category::withTrashed()->find($post_category);
        // $category = 1;

        if ($category) {

            //Khôi phục danh mục cha
            $category->restore();
            $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

            $category->addActivityLog($category, 'restore', $old_values, []);
            //Khôi phục danh mục con
            $this->restoreChildren($category);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục danh mục bài viết thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục danh mục bài viết thất bại",
                ]
            );
        }
    }

    // Hàm đệ quy để khôi phục danh mục con
    private function restoreChildren($category)
    {
        // Lấy tất cả danh mục con kể cả bị xóa mềm
        $children = $category->children()->withTrashed()->get();

        foreach ($children as $child) {
            $child->restore();
            // Gọi lại chính nó để khôi phục các danh mục con của con
            $this->restoreChildren($child);
        }
    }


    public function forceDelete(int $post_category)
    {
        //
        $category = Category::withTrashed()->find($post_category);
        // $category = 1;

        if ($category) {
            $category->forceDelete();
            $old_values = $category->only(['id', 'name', 'parent_id', 'description', 'sort_order', 'status']);

            $category->addActivityLog($category, 'forceDelete', $old_values, []);
            $this->forceDeleteChildren($category);
            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa danh mục bài viết vĩnh viễn thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa danh mục bài viết vĩnh viễn thất bại",
                ]
            );
        }
    }

    private function forceDeleteChildren($category)
    {
        // Lấy tất cả danh mục con kể cả bị xóa mềm
        $children = $category->children()->withTrashed()->get();

        foreach ($children as $child) {
            $child->forceDelete();
            // Gọi lại chính nó để khôi phục các danh mục con của con
            $this->forceDeleteChildren($child);
        }
    }
}
