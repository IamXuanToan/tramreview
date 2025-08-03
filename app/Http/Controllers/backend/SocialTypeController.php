<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\SocialType;
use App\Models\UserActivitylog;
use Illuminate\Http\Request;
use Session;
use Swis\Laravel\Fulltext\Search;

class SocialTypeController extends Controller
{
    //
    public function __construct()
    {
        
        Session::put("ModuleActive", "social");
    }
    public function index(Request $request)
    {
        //
        $nameModule = "social";
        $nameModuleVietnamese = "mạng xã hội";
        $status = $request->input('status', 'all'); // Mặc định là "all"
        $search = $request->input("search");

        $num_social = 10;

        // Khởi tạo query builder
        $query = SocialType::query();

        // Tìm kiếm full-text
        $socialIds = [];
        if ($search) {
            $searchFullText = new Search();
            $searchResults = $searchFullText->runForClass($search, SocialType::class);
            // Lấy danh sách ID từ kết quả tìm kiếm
            $socialIds = $searchResults->pluck('indexable.id')->toArray();
            // Truy vấn lại bằng Query Builder để phân trang
            $query = SocialType::whereIn('id', $socialIds);
        }

        // Tính tổng số lượng các trạng thái với điều kiện hiện tại
        $counts = [
            'all' => SocialType::when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->count(),

            'public' => SocialType::when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->where("status", "public")->count(),

            'pending' => SocialType::when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->where("status", "pending")->count(),

            'archived' => SocialType::when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->where("status", "archived")->count(),

            'draft' => SocialType::when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->where("status", "draft")->count(),

            'trash' => SocialType::onlyTrashed()->when($search, function ($q) use ($socialIds) {
                $q->whereIn('id', $socialIds);
            })->count(),
        ];

        if ($status != 'all') {
            $socials = $query->where("status", $status)->orderBy("id", "DESC")->paginate($num_social);
        }

        // Phân trang
        $socials = $query->orderBy("id", "DESC")->paginate($num_social);

        // Điều kiện khi $status là "trash"
        if ($status == "trash" && !$search) {
            // Lấy danh sách bài viết đã bị xóa mềm
            $socials = SocialType::onlyTrashed()->orderBy("id", "DESC")->paginate($num_social);
        } else if ($status == "trash" && $search) {
            // Sử dụng kết quả tìm kiếm Full-text trên các bài viết đã bị xóa mềm
            $socials = SocialType::onlyTrashed()
                ->whereIn('id', $socialIds)
                ->latest()
                ->paginate($num_social);
        }

        return view("backend.social.index", [
            'socials' => $socials,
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
        return view('backend.social.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:social_types,name',
            'icon' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required',
        ]);

        $social = SocialType::create([
            'name' => $validated['name'],
            'icon' => $validated['icon'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'admin_id' => auth('admin')->user()->id,
        ]);

        if ($social) {
            $new_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);

            $social->addActivityLog($social, 'create', [], $new_values);
            emotify('success', 'Thêm mãng xã hội mới ' . $validated['name'] . ' thành công.');
            return redirect()->route('social.index');
        }

        emotify('error', 'Thêm mãng xã hội mới ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $social = SocialType::findOrFail($id);
        return view('backend.social.show', data: compact('social'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $social = SocialType::find($id);

        if (!$social) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('social.index');
        }

        $socials = SocialType::all()->groupBy((function ($social) {
            return explode('.', $social->name)[0];
        }));

        // dd($socials);

        return view('backend.social.edit', compact('socials', 'social'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $social = SocialType::find($id);

        if (!$social) {
            emotify('success', 'Dữ liệu không tồn tại trong hệ thống.');
            return redirect()->route('social.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:social_types,name,' . $id,
            'icon' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required',
        ]);

        $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);

        if ($social->update($validated)) {

            $new_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);

            if ($old_values != $new_values) {
                $social->addActivityLog($social, 'update', $old_values, $new_values);
            }

            emotify('success', 'Cập nhật mạng xã hội ' . $validated['name'] . ' thành công.');

            return redirect()->route('social.index');
        }

        emotify('error', 'Cập nhật mạng xã hội ' . $validated['name'] . ' thất bại.');
        return redirect()->back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $socialID)
    {
        //
        $social = SocialType::find($socialID);
        if ($social) {
            $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);

            $social->delete();

            $social->addActivityLog($social, 'delete', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Xóa mạng xã hội thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Xóa mạng xã hội thất bại",
                ]
            );
        }
    }

    public function historyShow()
    {
        $curentAdmin = Admin::find(auth('admin')->user()->id);

        if ($curentAdmin && $curentAdmin->hasPermissionTo('history.notification.read_all')) {
            $logs = Activity::where('subject_type', SocialType::class)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)->where('admin_id', $curentAdmin->id)
                ->get();

        } elseif ($curentAdmin) {
            $logs = Activity::where('subject_type', SocialType::class)
                ->where('causer_id', auth('admin')->user()->id)
                ->latest()
                ->paginate(10);

            $unreadLogs = UserActivitylog::where('admin_id', auth('admin')->user()->id)
                ->whereIn('activitylog_id', $logs->pluck('id'))
                ->where('is_read', false)
                ->get();
        } else {
            emotify('success', 'Bạn không mạng xã hội truy cập.');
            return redirect()->back();
        }

        return view('backend.social.history', compact('logs', 'unreadLogs'));
    }

    public function historyDetail($logId)
    {
        $log = Activity::find($logId);

        if (!$log) {
            emotify('error', 'Lịch sử không tồn tại.');
            return redirect()->back();
        }

        return view('backend.social.history_detail', compact('log'));
    }


    public function restore(int $socialID)
    {
        //
        $social = SocialType::withTrashed()->find($socialID);

        if ($social) {
            $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);
            $social->restore();
            $social->addActivityLog($social, 'restore', $old_values, []);

            return response()->json(
                [
                    "code" => "success",
                    "status" => "Khôi phục mạng xã hội thành công",
                ]
            );

        } else {
            return response()->json(
                [
                    "code" => 'error',
                    "status" => "Khôi phục mạng xã hội thất bại",
                ]
            );
        }
    }

    public function forceDelete(int $socialID)
    {
        $social = SocialType::withTrashed()->find($socialID);

        if ($social) {
            $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);
            $social->forceDelete();
            $social->addActivityLog($social, 'forceDelete', $old_values, []);

            return response()->json([
                "code" => "success",
                "status" => "Xóa mạng xã hội vĩnh viễn thành công",
            ]);
        } else {
            return response()->json([
                "code" => 'error',
                "status" => "Xóa mạng xã hội vĩnh viễn thất bại",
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
                $social = SocialType::find($selected);
                if ($social) {

                    $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);

                    $social->delete();
                    $social->addActivityLog($social, 'delete', $old_values, []);

                } else {
                    $error = 1;
                }
            }
        } elseif ($action == "restore") {
            foreach ($selecteds as $selected) {
                $social = SocialType::withTrashed()->find($selected);
                if ($social) {
                    $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);
                    $social->restore();
                    $social->addActivityLog($social, 'restore', $old_values, []);

                } else {
                    $error = 1;
                }
            }

        } elseif ($action == "forceDelete") {
            foreach ($selecteds as $selected) {
                $social = SocialType::withTrashed()->find($selected);
                if ($social) {
                    $old_values = $social->only(['id', 'name', 'icon','description', 'status', 'admin_id']);
                    $social->forceDelete();
                    $social->addActivityLog($social, 'forceDelete', $old_values, []);
                } else {
                    $error = 1;
                }
            }

        } else {
            foreach ($selecteds as $selected) {
                $social = SocialType::find($selected);
                if ($social) {
                    $social->status = $action;
                    $social->save();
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

}
