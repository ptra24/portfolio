<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
  // database/migrations/..._create_profiles_table.php
Schema::create('profiles', function (Blueprint $table) {
    $table->id();
    $table->string('full_name');       // Họ và Tên
    $table->string('job_title');       // Chức danh (Web Developer)
    $table->date('date_of_birth');     // Ngày sinh
    $table->string('phone');           // Điện thoại
    $table->string('email');           // Email
    $table->string('address');         // Địa chỉ
    $table->string('github_link')->nullable();    // Đường dẫn Github
    $table->string('linkedin_link')->nullable();  // Đường dẫn LinkedIn
    $table->text('career_goal');       // Mục tiêu nghề nghiệp
    $table->text('education');         // Học vấn
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
