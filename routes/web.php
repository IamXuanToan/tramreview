<?php

use App\Http\Controllers\backend\AdminUserController;
use App\Http\Controllers\backend\AuthAdminController;
use App\Http\Controllers\backend\ChangPassAdminController;
use App\Http\Controllers\backend\CommentAdminController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\PermissionController;
use App\Http\Controllers\backend\PostCategoryController;
use App\Http\Controllers\backend\PostController;
use App\Http\Controllers\backend\ProfileAdminController;
use App\Http\Controllers\backend\RoleController;
use App\Http\Controllers\backend\SocialTypeController;
use App\Http\Controllers\backend\UserActivitylogController;
use App\Http\Controllers\frontend\AuthController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\frontend\AuthorController;
use App\Http\Controllers\frontend\BookMarkController;
use App\Http\Controllers\frontend\CategoryController;
use App\Http\Controllers\frontend\CommentController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\NotificationController;
use App\Http\Controllers\frontend\PostUserController;
use App\Http\Controllers\frontend\ProfileController;
use App\Http\Controllers\frontend\SearchController;
use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\AdminLoginMiddleware;
use App\Http\Middleware\AdminPermissionMiddleware;
use App\Http\Middleware\UpdateAdminActivity;
use App\Http\Middleware\UserLoginMiddleware;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Notifications\VerifyEmailAdminNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Sitemap\Sitemap;
use Carbon\Carbon;
use Spatie\Sitemap\Tags\Url;



//===============================================================
//USER
//===============================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/generate-sitemap', function () {
    $sitemap = Sitemap::create();

    // Thêm URL chính (Trang chủ)
    $sitemap->add(Url::create('/'));

    // Thêm các URL bài viết
    $posts = Post::where('status', 'public')->get();
    foreach ($posts as $post) {
        $sitemap->add(Url::create('/bai-viet/' . $post->slug)
            ->setLastModificationDate($post->updated_at));
    }

    // Thêm các URL danh mục (category)
    $categories = Category::where('status', 'public')->get();
    foreach ($categories as $category) {
        $sitemap->add(Url::create('/the-loai/' . $category->slug)
            ->setLastModificationDate($category->updated_at));
    }

    // Tạo sitemap.xml trong thư mục public
    $sitemap->writeToFile(public_path('sitemap.xml'));

})->name('generate-sitemap');


Route::get('/dang-nhap', [AuthController::class, 'showLoginForm'])->name('login.form');

Route::post('/dang-nhap', [AuthController::class, 'login'])->name('login.process');


Route::get('/dang-ky', [AuthController::class, 'showRegisterForm'])->name('register.form');

Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.process');

Route::get('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

Route::get('/quen-mat-khau', [AuthController::class, 'showForgotPassForm'])->name('forgotPass.form');

Route::post('/quen-mat-khau', [AuthController::class, 'forgotPass'])->name('forgotPass.process');

Route::get('/dat-lai-mat-khau/token={token}&email={email}', [AuthController::class, 'showResetPassForm'])->name('resetPass.form');

Route::post('/dat-lai-mat-khau/token={token}&email={email}', [AuthController::class, 'resetPass'])->name('resetPass.process');

Route::get('/gioi-thieu', function(){
    return view('frontend.about_us');
})->name('about-us');

Route::get('/cookie', function(){
    return view('frontend.cookie');
})->name('cookie');

Route::get('/chinh-sach-bao-mat', function(){
    return view('frontend.privacy_policy');
})->name('privacy-policy');

// Route để hiển thị bài viết theo danh mục
Route::get('/the-loai/{slug}', [CategoryController::class, 'showCategory'])->name('user.category.show');

Route::get('/tac-gia/{id}', [AuthorController::class, 'index'])->name('user.author.show');

// Route để hiển thị một bài viết

Route::get('/tim-kiem', [SearchController::class, 'search'])->name('user.search');

Route::get('/bai-viet-moi-nhat', [CategoryController::class, 'getAllLatestPosts'])->name('user.latestPosts');

Route::get('/bai-viet/{slug}', [PostUserController::class, 'show'])->name('user.post.show');

Route::post('/bai-viet/tang-luot-xem', [PostUserController::class, 'updateViewCount'])->name('user.post.updateViewCount');

//COMMENT
Route::get('comment/getComments', [CommentController::class, 'getComments'])->name('comment.getComments');

//=================================
//PROFILE
//=================================
Route::middleware([UserLoginMiddleware::class])->group(function () {
    Route::get('/thong-tin-ca-nhan', [ProfileController::class, 'index'])->name('profile.index');

    Route::post('/thong-tin-ca-nhan/cap-nhat-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.updateAvatar');

    Route::post('/thong-tin-ca-nhan/cap-nhat', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/thong-tin-ca-nhan/doi-mat-khau', [ProfileController::class, 'showChangePassForm'])->name('profile.changePass.form');

    Route::post('/thong-tin-ca-nhan/doi-mat-khau', [ProfileController::class, 'changePass'])->name('profile.changePass');

    //COMMENT
    Route::post('comment/postComment', [CommentController::class, 'postComment'])->name('comment.postComment');

    Route::put('comment/putComment', [CommentController::class, 'putComment'])->name('comment.putComment');

    Route::delete('comment/deleteComment', [CommentController::class, 'deleteComment'])->name('comment.deleteComment');

    Route::get('comment/getUsers', [CommentController::class, 'getUsers'])->name('comment.getUsers');

    Route::post('comment/upvoteComment', [CommentController::class, 'upvoteComment'])->name('comment.upvoteComment');

    //BOOKMARK
    Route::get('/thong-tin-ca-nhan/bai-viet-da-luu', [BookMarkController::class, 'index'])->name('bookmark.index');

    Route::post('bookmark/postBookmark', [BookMarkController::class, 'postBookmark'])->name('bookmark.postBookmark');

    Route::post('bookmark/postBookmark', [BookMarkController::class, 'postBookmark'])->name('bookmark.postBookmark');

    Route::delete('bookmark/deleteBookmark', [BookMarkController::class, 'deleteBookmark'])->name('bookmark.deleteBookmark');

    Route::delete('/thong-tin-ca-nhan/bai-viet-da-luu/xoa/{id}', [BookMarkController::class, 'deleteBookmarkProfile'])->name('bookmark.deleteBookmarkProfile');

    Route::delete('/thong-tin-ca-nhan/bai-viet-da-luu/xoa-tat-ca/{user_id}', [BookMarkController::class, 'deleteBookmarkAllProfile'])->name('bookmark.deleteBookmarkAllProfile');

    Route::delete('bookmark/deleteAllBookmark', [BookMarkController::class, 'deleteAllBookmark'])->name('bookmark.deleteAllBookmark');

    //Notification
    Route::get('/thong-tin-ca-nhan/thong-bao', [NotificationController::class, 'index'])->name('notification.index');

    Route::put('/thong-tin-ca-nhan/thong-bao/doc-tat-ca/{user_id}', [NotificationController::class, 'readAllNotification'])->name('notification.readAllNotification');

    Route::delete('/thong-tin-ca-nhan/thong-bao/xoa-tat-ca/{user_id}', [NotificationController::class, 'deleteAllNotification'])->name('notification.deleteAllNotification');

});

//=================================
//EMAIL
//=================================
// Xác minh 
Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = User::find($id);

    // Kiểm tra xem hash có khớp với token không
    if (!$user || !hash_equals($hash, sha1($user->email))) {
        return redirect()->route('home')->withErrors('Invalid or expired verification link');
    }

    // Nếu hash hợp lệ, cập nhật verify_email
    $user->email_verified_at = now();
    $user->save();

    emotify('success', 'Xác minh địa chỉ email thành công');
    return redirect()->route('profile.index');
})->name('verification.verify');

Route::get('/email/verification/send/{id}', function ($id) {
    $user = User::find($id);

    try {
        // Gửi email xác minh
        $user->notify(new VerifyEmailNotification());

        // Nếu không có lỗi, thông báo thành công
        emotify('success', 'Gửi email xác thực thành công');
    } catch (\Exception $e) {
        // Nếu có lỗi, thông báo thất bại và log lỗi
        emotify('error', 'Gửi email xác thực thất bại: ' . $e->getMessage());
    }

    return redirect()->back();
})->name('user.verification.send');


//===============================================================
//ADMIN
//===============================================================

Route::get('admin/dang-nhap', [AuthAdminController::class, 'showLoginForm'])->name('admin.login.form')->middleware(AdminLoginMiddleware::class);
Route::post('admin/dang-nhap', [AuthAdminController::class, 'login'])->name('admin.login.process')->middleware([AdminLoginMiddleware::class]);

Route::prefix('admin')->middleware([AdminLoginMiddleware::class, UpdateAdminActivity::class])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/profile', [ProfileAdminController::class, 'index'])->name('admin.profile');

    Route::post('/profile/update-avatar', [ProfileAdminController::class, 'updateAvatar'])->name('admin.profile.updateAvatar');

    Route::post('/profile/update', [ProfileAdminController::class, 'update'])->name('admin.profile.update');
   
    Route::get('/chang-pass', [ChangPassAdminController::class, 'show'])->name('admin.chang-pass.show');
    Route::post('/chang-pass', [ChangPassAdminController::class, 'process'])->name('admin.chang-pass.process');

    Route::get('/dang-xuat', [AuthAdminController::class, 'logout'])->name('admin.logout');

    //==============================
    //POST CATEGORY
    //==============================
    Route::group(['prefix' => 'post-category'], function () {

        Route::get('/', [PostCategoryController::class, 'index'])
            ->name('post-category.index')
            ->middleware('admin.permission:category.view');

        Route::get('/create', [PostCategoryController::class, 'create'])
            ->name('post-category.create')
            ->middleware('admin.permission:category.add');

        Route::post('/', [PostCategoryController::class, 'store'])
            ->name('post-category.store')
            ->middleware('admin.permission:category.add');

        Route::get('/{id}', [PostCategoryController::class, 'show'])
            ->name('post-category.show')
            ->middleware('admin.permission:category.show');

        Route::get('/{id}/edit', [PostCategoryController::class, 'edit'])
            ->name('post-category.edit')
            ->middleware('admin.permission:category.edit');

        Route::put('/{id}', [PostCategoryController::class, 'update'])
            ->name('post-category.update')
            ->middleware('admin.permission:category.edit');

        Route::delete('/{id}', [PostCategoryController::class, 'destroy'])
            ->name('post-category.destroy')
            ->middleware('admin.permission:category.soft_delete');

        Route::get('/history', [PostCategoryController::class, 'historyShow'])
            ->name('post-category.history')
            ->middleware('admin.permission:category.history');

        Route::get('/history/{logId}', [PostCategoryController::class, 'historyDetail'])
            ->name('post-category.history.detail')
            ->middleware('admin.permission:category.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [PostCategoryController::class, "restore"])
            ->name("post-category.restore")
            ->middleware('admin.permission:category.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [PostCategoryController::class, "forceDelete"])
            ->name("post-category.force-delete")
            ->middleware('admin.permission:category.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [PostCategoryController::class, "updateAction"])
            ->name("post-category.updateAction")
            ->middleware('admin.permission:category.edit');
    });


    //==============================
    //POST
    //==============================
    Route::group(['prefix' => 'post'], function () {

        Route::get('/', [PostController::class, 'index'])
            ->name('post.index')
            ->middleware('admin.permission:post.view');

        Route::get('/create', [PostController::class, 'create'])
            ->name('post.create')
            ->middleware('admin.permission:post.add');

        Route::post('/', [PostController::class, 'store'])
            ->name('post.store')
            ->middleware('admin.permission:post.add');

        Route::get('/{id}', [PostController::class, 'show'])
            ->name('post.show')
            ->middleware('admin.permission:post.show');

        Route::get('/{id}/edit', [PostController::class, 'edit'])
            ->name('post.edit')
            ->middleware('admin.permission:post.edit');

        Route::put('/{id}', [PostController::class, 'update'])
            ->name('post.update')
            ->middleware('admin.permission:post.edit');

        Route::delete('/{id}', [PostController::class, 'destroy'])
            ->name('post.destroy')
            ->middleware('admin.permission:post.soft_delete');

        Route::get('/history', [PostController::class, 'historyShow'])
            ->name('post.history')
            ->middleware('admin.permission:post.history');

        Route::get('/history/{auditId}', [PostController::class, 'historyDetail'])
            ->name('post.history.detail')
            ->middleware('admin.permission:post.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [PostController::class, "restore"])
            ->name("post.restore")
            ->middleware('admin.permission:post.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [PostController::class, "forceDelete"])
            ->name("post.force-delete")
            ->middleware('admin.permission:post.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [PostController::class, "updateAction"])
            ->name("post.updateAction")
            ->middleware('admin.permission:post.edit');

        Route::GET('post/{post}/check-at', [PostController::class, 'checkAt'])
            ->name('post.checkAt');


        //COMMENT
        Route::post('comment/postComment', [CommentAdminController::class, 'postComment'])->name('admin.comment.postComment');

        Route::put('comment/putComment', [CommentAdminController::class, 'putComment'])->name('admin.comment.putComment');

        Route::delete('comment/deleteComment', [CommentAdminController::class, 'deleteComment'])->name('admin.comment.deleteComment');

        Route::get('comment/getUsers', [CommentAdminController::class, 'getUsers'])->name('admin.comment.getUsers');

        Route::post('comment/upvoteComment', [CommentAdminController::class, 'upvoteComment'])->name('admin.comment.upvoteComment');

        Route::get('comment/getComments', [CommentAdminController::class, 'getComments'])->name('admin.comment.getComments');

    });

    //==============================
    //PERMISSION
    //==============================
    Route::group(['prefix' => 'permission'], function () {

        Route::get('/', [PermissionController::class, 'index'])
            ->name('permission.index')
            ->middleware('admin.permission:permission.view');

        Route::post('/', [PermissionController::class, 'store'])
            ->name('permission.store')
            ->middleware('admin.permission:permission.add');

        Route::get('/{id}/edit', [PermissionController::class, 'edit'])
            ->name('permission.edit')
            ->middleware('admin.permission:permission.edit');

        Route::put('/{id}', [PermissionController::class, 'update'])
            ->name('permission.update')
            ->middleware('admin.permission:permission.edit');

        Route::delete('/{id}', [PermissionController::class, 'destroy'])
            ->name('permission.destroy')
            ->middleware('admin.permission:permission.soft_delete');

        Route::get('/history', [PermissionController::class, 'historyShow'])
            ->name('permission.history')
            ->middleware('admin.permission:permission.history');

        Route::get('/history/{auditId}', [PermissionController::class, 'historyDetail'])
            ->name('permission.history.detail')
            ->middleware('admin.permission:permission.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [PermissionController::class, "restore"])
            ->name("permission.restore")
            ->middleware('admin.permission:permission.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [PermissionController::class, "forceDelete"])
            ->name("permission.force-delete")
            ->middleware('admin.permission:permission.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [PermissionController::class, "updateAction"])
            ->name("permission.updateAction")
            ->middleware('admin.permission:permission.edit');
    });

    //==============================
    //ROLE
    //==============================
    Route::group(['prefix' => 'role'], function () {

        Route::get('/', [RoleController::class, 'index'])
            ->name('role.index')
            ->middleware('admin.permission:role.view');

        Route::get('/create', [RoleController::class, 'create'])
            ->name('role.create')
            ->middleware('admin.permission:role.add');

        Route::post('/', [RoleController::class, 'store'])
            ->name('role.store')
            ->middleware('admin.permission:role.add');

        Route::get('/{id}/edit', [RoleController::class, 'edit'])
            ->name('role.edit')
            ->middleware('admin.permission:role.edit');

        Route::put('/{id}', [RoleController::class, 'update'])
            ->name('role.update')
            ->middleware('admin.permission:role.edit');

        Route::delete('/{id}', [RoleController::class, 'destroy'])
            ->name('role.destroy')
            ->middleware('admin.permission:role.soft_delete');

        Route::get('/history', [RoleController::class, 'historyShow'])
            ->name('role.history')
            ->middleware('admin.permission:role.history');

        Route::get('/history/{logId}', [RoleController::class, 'historyDetail'])
            ->name('role.history.detail')
            ->middleware('admin.permission:role.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [RoleController::class, "restore"])
            ->name("role.restore")
            ->middleware('admin.permission:role.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [RoleController::class, "forceDelete"])
            ->name("role.force-delete")
            ->middleware('admin.permission:role.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [RoleController::class, "updateAction"])
            ->name("role.updateAction")
            ->middleware('admin.permission:role.edit');
    });

    //==============================
    //SOCIAL
    //==============================
    Route::group(['prefix' => 'social'], function () {

        Route::get('/', [SocialTypeController::class, 'index'])
            ->name('social.index')
            ->middleware('admin.permission:social.view');

        Route::get('/create', [SocialTypeController::class, 'create'])
            ->name('social.create')
            ->middleware('admin.permission:social.add');

        Route::post('/', [SocialTypeController::class, 'store'])
            ->name('social.store')
            ->middleware('admin.permission:social.add');

        Route::get('/{id}', [SocialTypeController::class, 'show'])
            ->name('social.show')
            ->middleware('admin.permission:social.show');

        Route::get('/{id}/edit', [SocialTypeController::class, 'edit'])
            ->name('social.edit')
            ->middleware('admin.permission:social.edit');

        Route::put('/{id}', [SocialTypeController::class, 'update'])
            ->name('social.update')
            ->middleware('admin.permission:social.edit');

        Route::delete('/{id}', [SocialTypeController::class, 'destroy'])
            ->name('social.destroy')
            ->middleware('admin.permission:social.soft_delete');

        Route::get('/history', [SocialTypeController::class, 'historyShow'])
            ->name('social.history')
            ->middleware('admin.permission:social.history');

        Route::get('/history/{logId}', [SocialTypeController::class, 'historyDetail'])
            ->name('social.history.detail')
            ->middleware('admin.permission:social.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [SocialTypeController::class, "restore"])
            ->name("social.restore")
            ->middleware('admin.permission:social.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [SocialTypeController::class, "forceDelete"])
            ->name("social.force-delete")
            ->middleware('admin.permission:social.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [SocialTypeController::class, "updateAction"])
            ->name("social.updateAction")
            ->middleware('admin.permission:social.edit');
    });

    //==============================
    //ADMIN
    //==============================
    Route::group(['prefix' => 'admin-user'], function () {

        Route::get('/', [AdminUserController::class, 'index'])
            ->name('admin.index')
            ->middleware('admin.permission:admin.view');

        Route::get('/create', [AdminUserController::class, 'create'])
            ->name('admin.create')
            ->middleware('admin.permission:admin.add');

        Route::post('/', [AdminUserController::class, 'store'])
            ->name('admin.store')
            ->middleware('admin.permission:admin.add');

        Route::get('/{id}', [AdminUserController::class, 'show'])
            ->name('admin.show')
            ->middleware('admin.permission:admin.show');

        Route::get('/{id}/edit', [AdminUserController::class, 'edit'])
            ->name('admin.edit')
            ->middleware('admin.permission:admin.edit');

        Route::put('/{id}', [AdminUserController::class, 'update'])
            ->name('admin.update')
            ->middleware('admin.permission:admin.edit');

        Route::delete('/{id}', [AdminUserController::class, 'destroy'])
            ->name('admin.destroy')
            ->middleware('admin.permission:admin.soft_delete');

        Route::get('/history', [AdminUserController::class, 'historyShow'])
            ->name('admin.history')
            ->middleware('admin.permission:admin.history');

        Route::get('/history/{logId}', [AdminUserController::class, 'historyDetail'])
            ->name('admin.history.detail')
            ->middleware('admin.permission:admin.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [AdminUserController::class, "restore"])
            ->name("admin.restore")
            ->middleware('admin.permission:admin.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [AdminUserController::class, "forceDelete"])
            ->name("admin.force-delete")
            ->middleware('admin.permission:admin.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [AdminUserController::class, "updateAction"])
            ->name("admin.updateAction")
            ->middleware('admin.permission:admin.edit');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::get("login-history", [AdminUserController::class, "showLoginHistory"])
            ->name("admin.login.history")
            ->middleware('admin.permission:admin.view_sessions');
    });

    //==============================
    //USER
    //==============================
    Route::group(['prefix' => 'user'], function () {

        Route::get('/', [UserController::class, 'index'])
            ->name('user.index')
            ->middleware('admin.permission:user.view');

        Route::get('/create', [UserController::class, 'create'])
            ->name('user.create')
            ->middleware('admin.permission:user.add');

        Route::post('/', [UserController::class, 'store'])
            ->name('user.store')
            ->middleware('admin.permission:user.add');

        Route::get('/{id}', [UserController::class, 'show'])
            ->name('user.show')
            ->middleware('admin.permission:user.show');

        Route::get('/{id}/edit', [UserController::class, 'edit'])
            ->name('user.edit')
            ->middleware('admin.permission:user.edit');

        Route::put('/{id}', [UserController::class, 'update'])
            ->name('user.update')
            ->middleware('admin.permission:user.edit');

        Route::post('/updateAvatar', [UserController::class, 'updateAvatar'])
            ->name('user.profile.updateAvatar')
            ->middleware('admin.permission:user.edit');

        Route::delete('/{id}', [UserController::class, 'destroy'])
            ->name('user.destroy')
            ->middleware('admin.permission:user.soft_delete');

        Route::get('/history', [UserController::class, 'historyShow'])
            ->name('user.history')
            ->middleware('admin.permission:user.history');

        Route::get('/history/{logId}', [UserController::class, 'historyDetail'])
            ->name('user.history.detail')
            ->middleware('admin.permission:user.history');

        // Khôi phục danh mục đã xóa mềm
        Route::put("restore/{id}", [UserController::class, "restore"])
            ->name("user.restore")
            ->middleware('admin.permission:user.restore');

        // Xóa vĩnh viễn danh mục
        Route::delete("force-delete/{id}", [UserController::class, "forceDelete"])
            ->name("user.force-delete")
            ->middleware('admin.permission:user.hard_delete');

        // Cập nhật hành động hàng loạt (Bulk Update)
        Route::post("update-action", [UserController::class, "updateAction"])
            ->name("user.updateAction")
            ->middleware('admin.permission:user.edit');
    });
    //==============================
    //log
    //==============================

    //Xóa vĩnh viễn log
    Route::delete("log/delete/{id}", [UserActivitylogController::class, "delete"])
        ->name("log.delete")
        ->middleware('admin.permission:history.notification.delete');

    //Đọc thông báo
    Route::get("log/read/{id}/{route}", [UserActivitylogController::class, "read"])
        ->name("log.read");

    //Đọc tất cả thông báo
    Route::get("log/readAll/{model}/{route}", [UserActivitylogController::class, "readAll"])
        ->name("log.read_all");

    //==============================
    //ERROR
    //==============================
    //View mã lỗi 403
    Route::get('/error/403', function () {
        return view('backend.errors.403');
    })->name('error.403');

    //==============================
    //VERIFY EMAIL
    //==============================

    // Xác minh email
    Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
        $admin = Admin::find($id);

        // Kiểm tra xem hash có khớp với token không
        if (!$admin || !hash_equals($hash, sha1($admin->email))) {
            return redirect()->route('home')->withErrors('Invalid or expired verification link');
        }

        // Nếu hash hợp lệ, cập nhật verify_email
        $admin->email_verified_at = now();
        $admin->save();

        emotify('success', 'Xác minh địa chỉ email thành công');
        return redirect()->route('admin.dashboard');
    })->name('admin.verification.verify');

    Route::get('/email/verification/send/{id}', function ($id) {
        $admin = Admin::find($id);

        try {
            // Gửi email xác minh
            $admin->notify(new VerifyEmailAdminNotification());

            // Nếu không có lỗi, thông báo thành công
            emotify('success', 'Gửi email xác thực thành công');
        } catch (\Exception $e) {
            // Nếu có lỗi, thông báo thất bại và log lỗi
            emotify('error', 'Gửi email xác thực thất bại: ' . $e->getMessage());
        }

        return redirect()->back();
    })->name('admin.verification.send');

});


