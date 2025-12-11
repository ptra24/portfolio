<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Education;

class EducationController extends Controller
{
    /**
     * Trả về danh sách học vấn
     */
    public function index()
    {
        return Education::all();
    }
}
