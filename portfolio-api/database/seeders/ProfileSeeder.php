<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile; // <-- SỬ DỤNG MODEL PROFILE

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa dữ liệu cũ (tùy chọn, để tránh trùng lặp nếu chạy lại)
        // Profile::truncate(); 
        
        Profile::create([
            'full_name' => 'Phạm Thanh Trà', 
            'job_title' => 'Web Developer | Sinh viên FPT Polytechnic',
            'date_of_birth' => '2004-09-04', 
            'phone' => '(+84) 787743436', 
            'email' => 'pttra24@gmail.com', 
            'address' => 'Đà Nẵng, Việt Nam',
            'github_link' => 'https://github.com/pttra24', 
            'linkedin_link' => 'https://linkedin.com/in/yourlink',
            'career_goal' => 'Tôi muốn trở thành một Full-stack Developer chuyên nghiệp, tập trung vào công nghệ Vue và Laravel.',
            'education' => 'FPT Polytechnic - Chuyên ngành Phát triển Phần mềm, 2023 - Hiện tại.',
        ]);
    }
}