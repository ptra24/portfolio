<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ (tùy chọn)
        // Post::truncate();

        Post::create([
            'title' => 'Tối ưu hóa hiệu năng Vue 3',
            'slug' => 'toi-uu-hieu-nang-vue-3',
            'excerpt' => 'Bí quyết để Vue App của bạn đạt điểm A trên Lighthouse.',
            'content' => 'Nội dung chi tiết về các kỹ thuật tối ưu hóa hiệu năng Vue 3, bao gồm lazy loading, component memoization và tối ưu hóa v-for.',
            'category' => 'Frontend',
            'published_at' => now(),
        ]);

        Post::create([
            'title' => 'Thiết kế API RESTful với Laravel',
            'slug' => 'thiet-ke-api-restful-voi-laravel',
            'excerpt' => 'Các bước tạo API mạnh mẽ, chuẩn hóa và bảo mật.',
            'content' => 'Hướng dẫn chi tiết về cách xây dựng API chuẩn RESTful, sử dụng Resources và Authentication trong Laravel.',
            'category' => 'Backend',
            'published_at' => now(),
        ]);
        
        // Thêm bài viết thứ 3 nếu bạn có
        Post::create([
            'title' => 'Sự khác biệt giữa Vue 2 và Vue 3',
            'slug' => 'su-khac-biet-giua-vue-2-va-vue-3',
            'excerpt' => 'Tổng quan về Composition API và các cải tiến khác.',
            'content' => 'So sánh chi tiết về Option API và Composition API, cùng với các cải tiến về hiệu năng và TypeScript trong Vue 3.',
            'category' => 'Frontend',
            'published_at' => now(),
        ]);
    }
}