<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // BẮT BUỘC: Khai báo tên bảng chính xác trong MySQL
    protected $table = 'user_profiles'; 
    
    // Khai báo các trường dữ liệu có thể được gán giá trị
    protected $fillable = [
        'full_name',
        'job_title',
        'date_of_birth',
        'phone',
        'email',
        'address',
        'github_link',
        'linkedin_link',
        'career_goal',
        'education',
    ];
}