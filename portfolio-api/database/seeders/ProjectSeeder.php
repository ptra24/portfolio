<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ (tùy chọn)
        // Project::truncate();

        Project::create([
            'title' => 'E-commerce Website',
            'description' => 'Phát triển nền tảng thương mại điện tử đầy đủ tính năng sử dụng Laravel và Vue.js.',
            'technologies' => 'Laravel, Vue.js, MySQL, Tailwind CSS',
            'link' => 'https://github.com/pttra24/ecommerce-project',
            'status' => 'Hoàn thành',
            'type' => 'Fullstack',
        ]);

        Project::create([
            'title' => 'Portfolio Cá nhân ',
            'description' => 'Ứng dụng SPA (Single Page Application) sử dụng Vue 3, kết nối với API Laravel.',
            'technologies' => 'Vue 3, Vue Router, Pinia, Laravel API',
            'link' => 'https://github.com/pttra24/portfolio-client',
            'status' => 'Đang phát triển',
            'type' => 'Frontend/API',
        ]);
    }
}