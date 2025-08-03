<?php

namespace App\Models; // Định nghĩa namespace của model, giúp autoload trong Laravel

use Cache;
use Illuminate\Database\Eloquent\Model;        // Import lớp Model của Laravel Eloquent
use Illuminate\Database\Eloquent\SoftDeletes;    // Import trait SoftDeletes để hỗ trợ xóa mềm (soft delete)
use OwenIt\Auditing\Contracts\Auditable;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\AlternateTag;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Str;                                          // Import helper Str để thao tác với chuỗi (chẳng hạn tạo slug)
use App\Services\SitemapService;  // Import service SitemapService

/**
 * Class Category
 *
 * Đại diện cho model danh mục (Category) trong ứng dụng.
 */
class Category extends Model
{
    use HasSEO;
    // Sử dụng trait SoftDeletes để kích hoạt chức năng xóa mềm
    use SoftDeletes;

    /**
     * Các trường có thể được gán giá trị (Mass Assignment)
     *
     * Khi tạo mới hoặc cập nhật, chỉ những trường trong mảng này mới được phép gán.
     */
    protected $fillable = [
        'name',        // Tên danh mục
        'slug',        // Slug của danh mục (sẽ được tự động tạo từ tên)
        'parent_id',   // ID của danh mục cha (nếu có)
        'description', // Mô tả danh mục
        'sort_order',  // Thứ tự sắp xếp của danh mục
        'status',      // Trạng thái của danh mục (ví dụ: pending, public, archived)
    ];

    protected static function boot()
    {
        parent::boot();
        // Gọi dịch vụ cập nhật sitemap khi bài viết được tạo
        static::created(function ($category) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });

        // Gọi dịch vụ cập nhật sitemap khi bài viết được cập nhật
        static::updated(function ($category) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });

        static::deleted(function ($category) {
            Cache::flush();
            $sitemapService = app(SitemapService::class);  // Khởi tạo instance của SitemapService
            $sitemapService->generateSitemap();  // Gọi phương thức để cập nhật sitemap
        });
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->name,  // Tiêu đề trang, dùng tên thể loại nếu có thể loại
            description: 'Chuyên mục ' . $this->name . ' cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất. Khám phá các bài viết mới nhất về ' . $this->name . ' ngay hôm nay tại Trạm Review!'
            ,  // Mô tả cho thể loại hoặc bài viết
            author: 'Trạm Review',  // Tên tác giả
            image: asset('storage/images/logo.png'),  // Ảnh đại diện mặc định (logo)
            enableTitleSuffix: true,  // Cho phép thêm hậu tố vào tiêu đề
            published_time: $this->created_at,  // Không có thời gian xuất bản cho thể loại
            modified_time: $this->updated_at,  // Không có thời gian cập nhật cho thể loại
            robots: 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
            alternates: [
                new AlternateTag(
                    hreflang: 'vi',
                    href: route('user.category.show', ['slug' => $this->slug]),  // Liên kết cho thể loại hoặc bài viết
                ),
            ],
            schema: SchemaCollection::make()
                ->add(fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',  // Sử dụng schema CollectionPage cho thể loại, Article cho bài viết
                    'headline' => $this->name,  // Tiêu đề thể loại hoặc bài viết
                    'description' => 'Chuyên mục ' . $this->name . ' cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất. Khám phá các bài viết mới nhất về ' . $this->name . ' ngay hôm nay tại Trạm Review!'
                    ,  // Mô tả thể loại hoặc bài viết
                    'author' => [
                        '@type' => 'Person',
                        'name' => 'Trạm Review',  // Tên tác giả
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Trạm Review',  // Tên nhà xuất bản
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => asset('storage/images/favicon.ico'),  // URL của logo nhà xuất bản
                        ],
                    ],
                    'datePublished' => $this->created_at->toW3CString(),  // Không có thời gian xuất bản cho thể loại
                    'dateModified' => $this->updated_at->toW3CString(),  // Không có thời gian cập nhật cho thể loại
                    'image' => asset('storage/images/logo.png'),  // Hình ảnh bài viết hoặc ảnh mặc định cho thể loại
                ])
                ->addBreadcrumbs(function (BreadcrumbListSchema $breadcrumbs, SEOData $SEOData): BreadcrumbListSchema {
                    // Breadcrumb cho bài viết
                    return $breadcrumbs
                        ->prependBreadcrumbs([
                            'Trang chủ' => route('home'),  // Đường dẫn trang chủ
                            $this->name => route('user.category.show', $this->slug),  // Đường dẫn danh mục bài viết
                        ]);
                })
        );
    }

    public function setNameAttribute($value)
    {
        // Gán giá trị trực tiếp cho trường 'name'
        $this->attributes['name'] = $value;

        // Sử dụng hàm Str::slug để chuyển đổi tên thành slug (chuỗi URL thân thiện),
        // với dấu phân cách là dấu gạch ngang (-)
        $this->attributes['slug'] = Str::slug($value, '-');
    }

    /**
     * Accessor: Lấy nhãn (label) trạng thái của danh mục
     *
     * Trả về nhãn của trạng thái dựa theo giá trị của trường 'status'
     *
     * return string Nhãn trạng thái tương ứng (ví dụ: "Chờ duyệt", "Công khai", "Lưu trữ")
     */
    public function getStatusLabelAttribute(): string
    {
        // Mảng ánh xạ trạng thái (key) sang nhãn hiển thị (value)
        $statuses = [
            'pending' => 'Chờ duyệt',
            'public' => 'Công khai',
            'archived' => 'Lưu trữ',
        ];

        // Trả về nhãn của trạng thái hiện tại nếu tồn tại,
        // nếu không có thì trả về chuỗi 'Không xác định'
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }

    /**
     * Accessor: Lấy class CSS tương ứng với trạng thái của danh mục
     *
     * Trả về class CSS dựa theo giá trị của trường 'status'
     *
     * return string Class CSS tương ứng (ví dụ: "badge badge-primary")
     */
    public function getClassAttribute(): string
    {
        // Mảng ánh xạ trạng thái sang class CSS
        $statuses = [
            'pending' => 'badge text-bg-primary',
            'public' => 'badge text-bg-success',
            'archived' => 'badge text-bg-secondary',
        ];

        // Trả về class CSS của trạng thái hiện tại nếu tồn tại,
        // nếu không thì trả về 'Không xác định'
        return $statuses[$this->attributes['status']] ?? 'Không xác định';
    }



    /**
     * Quan hệ 1-n: Lấy danh sách các danh mục con của danh mục hiện tại
     *
     * Sử dụng quan hệ hasMany để lấy các bản ghi Category có trường 'parent_id' bằng ID của danh mục hiện tại.
     * Phương thức with('children') giúp tải thêm các danh mục con lồng nhau (đệ quy).
     *
     * return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->with('children'); // Tự động tải các danh mục con của danh mục con (đệ quy)
    }

    /**
     * Quan hệ 1-n: Lấy danh sách các danh mục con, bao gồm cả những danh mục đã bị xóa mềm
     *
     * Tương tự như quan hệ children() nhưng sử dụng withTrashed() để lấy cả các bản ghi đã bị xóa mềm.
     *
     * return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function childrenWithTrashed()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->with('childrenWithTrashed') // Tải các danh mục con lồng nhau (đệ quy) bao gồm cả đã xóa mềm
            ->withTrashed();              // Lấy cả các danh mục con đã bị xóa mềm
    }

    /**
     * Quan hệ ngược 1-1: Lấy danh mục cha của danh mục hiện tại
     *
     * Sử dụng quan hệ belongsTo để liên kết với bản ghi Category có ID tương ứng với trường 'parent_id'.
     *
     * return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    function posts()
    {
        return $this->hasMany(Post::class);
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
            ->log(auth('admin')->user()->name . ' vừa ' . $eventToVN . ' thể loại: ' . $model->name);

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
}
