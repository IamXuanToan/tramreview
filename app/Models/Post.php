<?php

namespace App\Models;

use Cache;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\Schema\FaqPageSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\AlternateTag;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Str;
use Swis\Laravel\Fulltext\Indexable;
use App\Services\SitemapService;  // Import service SitemapService

class Post extends Model
{
    //
    use HasSEO;
    use SoftDeletes, Indexable;
    protected $fillable = [
        'admin_id',
        'category_id',
        'title',
        'slug',
        'old_slug',
        'content',
        'views_count',
        'thumbnail',
        'meta_description',
        'short_description',
        'status',
        'check_at',
        'scheduled_at',
    ];

    protected $indexTitleColumns = ['title', 'slug', 'category.name', 'old_slug'];
    protected $indexContentColumns = ['content', 'short_description', 'meta_description', 'admin.name'];
    protected static function boot()
    {
        parent::boot();
        // Gọi dịch vụ cập nhật sitemap khi bài viết được tạo
        static::created(function ($post) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });

        // Gọi dịch vụ cập nhật sitemap khi bài viết được cập nhật
        static::updated(function ($post) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });

        static::deleted(function ($post) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->title,  // Tiêu đề trang (có thể có hậu tố)
            description: $this->meta_description,  // Mô tả bài viết
            author: $this->admin->nickname,  // Tên tác giả
            image: asset('storage/thumbnails/' . $this->thumbnail),  // Ảnh đại diện
            enableTitleSuffix: true,  // Cho phép thêm hậu tố vào tiêu đề
            published_time: $this->created_at,  // Thời gian xuất bản bài viết
            modified_time: $this->updated_at,  // Thời gian cập nhật bài viết
            robots: 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
            alternates: [
                new AlternateTag(
                    hreflang: 'vi',
                    href: route('user.post.show', ['slug' => $this->slug]),
                ),
            ],
            schema: SchemaCollection::make()
                ->add(fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Article',  // Chọn loại schema là Article
                    'headline' => $this->title,  // Tiêu đề bài viết
                    'description' => $this->meta_description,  // Mô tả bài viết
                    'author' => [
                        '@type' => 'Person',
                        'name' => $this->admin->nickname,  // Tên tác giả
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Trạm Review',  // Tên nhà xuất bản
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => asset('storage/images/favicon.ico'),  // URL của logo nhà xuất bản
                        ],
                    ],
                    'datePublished' => $this->created_at->toW3CString(),  // Thời gian xuất bản
                    'dateModified' => $this->updated_at->toW3CString(),  // Thời gian cập nhật
                    'image' => asset('storage/thumbnails/' . $this->thumbnail),  // Hình ảnh bài viết
                ])
                ->addBreadcrumbs(function (BreadcrumbListSchema $breadcrumbs, SEOData $SEOData): BreadcrumbListSchema {
                    return $breadcrumbs
                        ->prependBreadcrumbs([
                            'Trang chủ' => route('home'),  // Đường dẫn trang chủ
                            $this->category->name => route('user.category.show', $this->category->slug),  // Đường dẫn danh mục bài viết
                        ])
                        ->appendBreadcrumbs([
                            $this->title => route('user.post.show', ['slug' => $this->slug]),  // Đường dẫn bài viết hiện tại
                        ]);
                })
        );
    }


    public function setTitleAttribute($value)
    {
        // Gán giá trị trực tiếp cho trường 'title'
        $this->attributes['title'] = $value;

        // Sử dụng hàm Str::slug để chuyển đổi tên thành slug (chuỗi URL thân thiện),
        // với dấu phân cách là dấu gạch ngang (-)
        $this->attributes['slug'] = Str::slug($value, '-');
    }

    public function addActivityLog($model, $event = 'create', $old_values = [], $new_values = [], )
    {
        //chuyển event sang tiếng việt
        switch ($event) {
            case 'create':
                $eventToVN = 'tạo mới';
                break;
            case 'update':
                $eventToVN = 'cập nhật';
                break;
            case 'restore':
                $eventToVN = 'khôi phục';
                break;
            case 'delete':
                $eventToVN = 'xóa';
                break;
            case 'forceDelete':
                $eventToVN = 'xóa vĩnh viễn';
                break;
            default:
                $eventToVN = 'không xác định';
                break;
        }

        // Log activity
        $activity = activity()
            ->causedBy(auth('admin')->user())
            ->performedOn($model)
            ->event($event)
            ->withProperties(
                [
                    'old_values' => $old_values,
                    'new_values' => $new_values
                ]
            )
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' bài viết: ' . $model->name);

        // Lấy admin hiện tại
        $currentAdmin = auth('admin')->user();

        // Lấy danh sách các admin có quyền "history.notification.read"
        $adminIdsWithPermission = Admin::permission(['history.notification.read', 'history.notification.read_all'])->pluck('id')->toArray();


        // Lấy timestamp hiện tại
        $timestamp = now();

        // Đảm bảo log được tạo cho admin hiện tại
        $logEntries = [
            [
                'activitylog_id' => $activity->id,
                'admin_id' => $currentAdmin->id,
                'created_at' => $timestamp,
                'updated_at' => $timestamp
            ]
        ];

        // Ghi log cho các admin có quyền "history.notification.read"
        foreach ($adminIdsWithPermission as $adminId) {
            if ($adminId != $currentAdmin->id) {
                $logEntries[] = [
                    'activitylog_id' => $activity->id,
                    'admin_id' => $adminId,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp
                ];
            }
        }

        // Chèn log vào database (giảm số lượng truy vấn)
        UserActivitylog::insert($logEntries);
    }

    public function getStatusLabelAttribute(): string
    {
        $statuses = [
            'pending' => 'Chờ duyệt',
            'public' => 'Công khai',
            'darf' => 'Nháp',
            'scheduled' => 'Đã lên lịch',
            'archived' => 'Lưu trữ',
        ];
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }
    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $statuses = [
            'pending' => 'badge text-bg-primary',
            'public' => 'badge text-bg-success',
            'darf' => 'badge text-bg-secondary',
            'scheduled' => 'badge text-bg-info',
            'archived' => 'badge text-bg-warning',
        ];

        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }

    function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    function image()
    {
        return $this->hasMany(PostImage::class, 'post_id');
    }

    function comments()
    {
        return $this->hasMany(Comment::class, 'post_id');

    }

    function bookmark($user_id)
    {
        return $this->hasMany(Bookmark::class, 'post_id')
            ->where('user_id', $user_id);
    }
}
