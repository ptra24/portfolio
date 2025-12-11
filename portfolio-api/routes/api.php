<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\JsonResponse; // Dùng cho kiểu trả về rõ ràng (tùy chọn)

// <-- KHAI BÁO CÁC MODEL VÀ CONTROLLER -->
use App\Models\Post;
use App\Models\Project; 
use App\Models\Profile; 
use App\Models\Skill; 
use App\Http\Controllers\SkillController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Định nghĩa các API route cho dự án Portfolio của bạn
|
*/

// =============================================================
// API PROFILE 
// =============================================================

Route::get('/profile', function (): JsonResponse {
    $profile = Profile::first(); 
    if (!$profile) {
        return response()->json(['message' => 'Thông tin cá nhân chưa được thiết lập.'], 404);
    }
    return response()->json($profile);
});

// =============================================================
// API SKILLS (MỚI: SỬ DỤNG CONTROLLER)
// =============================================================

Route::get('/skills', [SkillController::class, 'index']); // <--- ROUTE NÀY DÙNG SkillController

// =============================================================
// API PROJECTS 
// =============================================================

Route::get('/projects', function (): JsonResponse {
    return response()->json(Project::all()); 
});

// =============================================================
// API BLOG POSTS
// =============================================================

// Danh sách tất cả bài viết
Route::get('/blog-posts', function (): JsonResponse {
    return response()->json(Post::all()); 
});

// Chi tiết bài viết (đã chuyển sang dùng cột slug thay vì id)
Route::get('/blog-posts/{slug}', function (string $slug): JsonResponse {
    $post = Post::where('slug', $slug)->first(); // Tìm theo cột slug
    if (!$post) {
        return response()->json(['message' => 'Bài viết không tồn tại.'], 404);
    }
    return response()->json($post);
});

// =============================================================
// API CONTACT (POST REQUEST)
// =============================================================

Route::post('/contact', function (Request $request): JsonResponse {
    // 1. Kiểm tra dữ liệu (Validation)
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);
    
    // 2. Trả về phản hồi thành công
    return response()->json([
        'message' => 'Cảm ơn bạn! Tin nhắn liên hệ của bạn đã được nhận thành công.',
        'data_received' => $validated
    ], 200);
});

// =============================================================
// API USER (Mặc định Laravel)
// =============================================================
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});