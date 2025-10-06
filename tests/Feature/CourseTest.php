<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_course()
    {
        $category = Category::factory()->create();
        // ایجاد یک معلم
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        // احراز هویت با Sanctum یا Token
        sanctum::actingAs($teacher);

        // ارسال درخواست ساخت درس
        $response = $this->postJson('/api/courses', [
            'title' => 'Laravel Basics',
            'description' => 'Intro to Laravel',
            'category_id' => $category->id,
        ]);

        // بررسی وضعیت پاسخ
        $response->assertStatus(201);

        // بررسی اینکه درس واقعاً توی دیتابیس ذخیره شده یا نه
        $this->assertDatabaseHas('courses', [
            'title' => 'Laravel Basics',
            'description' => 'Intro to Laravel',
            'teacher_id' => $teacher->id,
        ]);
    }
}
