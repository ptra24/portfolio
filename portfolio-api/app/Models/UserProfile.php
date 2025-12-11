<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // <-- Cần Model cơ bản

class UserProfile extends Model
{
    // Bảng trong MySQL là 'user_profiles'
    protected $table = 'user_profiles'; 
    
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
    
    // Nếu bạn không muốn Laravel tự động quản lý timestamps (created_at, updated_at):
    // public $timestamps = false;
}