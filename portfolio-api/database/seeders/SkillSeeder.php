<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill; // <--- CẦN THÊM DÒNG NÀY

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Backend
            ['name' => 'PHP (Laravel)', 'category' => 'backend', 'percentage' => 85, 'color' => 'success'],
            ['name' => 'MySQL', 'category' => 'backend', 'percentage' => 75, 'color' => 'success'],
            ['name' => 'Node.js (Express)', 'category' => 'backend', 'percentage' => 60, 'color' => 'success'],
            
            // Frontend
            ['name' => 'VueJS 3', 'category' => 'frontend', 'percentage' => 90, 'color' => 'info'],
            ['name' => 'HTML & CSS (SASS)', 'category' => 'frontend', 'percentage' => 95, 'color' => 'info'],
            ['name' => 'JavaScript (ES6+)', 'category' => 'frontend', 'percentage' => 80, 'color' => 'info'],
            
            // Tools
            ['name' => 'Git & GitHub', 'category' => 'tools', 'percentage' => 80, 'color' => 'warning'],
            ['name' => 'RESTful API Design', 'category' => 'tools', 'percentage' => 70, 'color' => 'warning'],
            ['name' => 'Docker (Cơ bản)', 'category' => 'tools', 'percentage' => 50, 'color' => 'warning'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}