<?php

namespace App\Providers;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Audit;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Role;
use App\Models\SocialType;
use App\Models\User;
use App\Observers\RoleObserver;
use Cache;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use RateLimiter;
use Illuminate\Http\Request;
use Route;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Route::pattern('id', '[0-9]+');
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();

        Cache::forever('all_posts', Post::where('status', 'public')->get());

        View::composer('*', function ($view) {
            // Lấy danh sách thể loại
            $categories = Category::where('status', 'public')->get();

            //Lấy số lượng bài viết đã lưu (bookmark)
            $countBookmarks = 0;

            $countNotifications = 0;

            if (auth()->check()) {
                //Lấy danh sách bài viết đã lưu và chỉ lấy các bài viết có trạng thái là public
                $countBookmarks = Bookmark::where('user_id', auth()->user()->id)
                    ->whereHas('post', function ($query) {
                        $query->where('status', 'public');
                    })->count();

                //Lấy danh sách thông báo và chỉ lấy các bài viết có trạng thái là public
                $countNotifications = Notification::where('recipient_id', auth()->user()->id)
                    ->where('is_read', false)
                    ->where('commenter_user_id', '!=', null)
                    ->whereHas('comment', function ($query) {
                        $query->whereHas('post', function ($query) {
                            $query->where('status', 'public');
                        });
                    })
                    ->count();


            }

            $view->with([
                'categories' => $categories,
                'countBookmarks' => $countBookmarks,
                'countNotifications' => $countNotifications,
            ]);
        });

        View::composer('*', function ($view) {
            $unreadCategoryAudit = true;
            $unreadPostAudit = true;
            $unreadRoleAudit = true;
            $unreadPermissionAudit = true;
            $unreadSocialTypeAudit = true;
            $unreadUserAudit = true;
            $unreadAdminAudit = true;

            if (auth('admin')->check()) {
                $unreadPostAudit = Activity::where('subject_type', Post::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id);
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;



                $unreadCategoryAudit = Activity::where('subject_type', Category::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;


                $unreadRoleAudit = Activity::where('subject_type', Role::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;

                // dd($unreadRoleAudit);

                $unreadPermissionAudit = Activity::where('subject_type', Permission::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;

                $unreadSocialTypeAudit = Activity::where('subject_type', SocialType::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;

                $unreadUserAudit = Activity::where('subject_type', User::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;



                $unreadAdminAudit = Activity::where('subject_type', Admin::class)
                    ->whereHas('userActivitylog', function ($query) {
                        $query->where('is_read', false)
                            ->where('admin_id', auth('admin')->user()->id); // Kiểm tra nếu có userActivitylog với is_read = false
                    })
                    ->exists(); // Trả về true nếu tồn tại, false nếu không có;
            }

            $view->with([
                'unreadCategoryAudit' => $unreadCategoryAudit,
                'unreadPostAudit' => $unreadPostAudit,
                'unreadRoleAudit' => $unreadRoleAudit,
                'unreadPermissionAudit' => $unreadPermissionAudit,
                'unreadSocialTypeAudit' => $unreadSocialTypeAudit,
                'unreadUserAudit' => $unreadUserAudit,
                'unreadAdminAudit' => $unreadAdminAudit,
            ]);
        });


    }
}
