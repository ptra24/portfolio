<?php

namespace App\Http\Controllers;

use App\Models\Skill; // <--- Dòng này quan trọng
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Lấy danh sách tất cả các kỹ năng.
     */
    public function index() // <--- Tên hàm phải là index()
    {
        return Skill::all(); 
    }
}