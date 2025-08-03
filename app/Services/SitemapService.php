<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapService
{
    public function generateSitemap()
    {
        $sitemap = new Sitemap();

        // Thêm URL chính (Trang chủ)
        $sitemap->add(Url::create('/'));
        $sitemap->add(Url::create('/gioi-thieu'));
        $sitemap->add(Url::create('/cookie'));
        $sitemap->add(Url::create('/chinh-sach-bao-mat'));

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
    }
}