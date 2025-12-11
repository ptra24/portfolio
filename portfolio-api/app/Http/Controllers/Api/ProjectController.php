<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    // Hàm index để trả về danh sách dự án
    public function index()
    {
        return Project::all();
    }
}
