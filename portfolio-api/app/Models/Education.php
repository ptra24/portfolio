<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education'; // 👈 Sửa lỗi 500
    protected $fillable = ['school', 'degree', 'field', 'start_year', 'end_year', 'description'];
}
