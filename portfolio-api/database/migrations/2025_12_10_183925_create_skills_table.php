<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên kỹ năng
            $table->string('category'); // Phân loại (frontend, backend, tools)
            $table->integer('percentage')->nullable(); // Mức độ (%)
            $table->string('color')->nullable(); // Màu sắc (success, info, warning)
            $table->timestamps();
        });
    }
    // ...
};