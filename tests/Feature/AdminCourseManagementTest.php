<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.courses.store'), [
            'category_id' => $category->id,
            'title' => 'Speaking Class',
            'slug' => 'speaking-class',
            'description' => 'Practice speaking.',
            'level' => 'B1',
            'is_published' => 1,
        ]);

        $course = Course::query()->where('slug', 'speaking-class')->firstOrFail();
        $response->assertRedirect(route('admin.courses.index'));

        $this->actingAs($admin)->put(route('admin.courses.update', $course), [
            'category_id' => $category->id,
            'title' => 'Updated Speaking Class',
            'slug' => 'updated-speaking-class',
            'description' => 'Updated practice.',
            'level' => 'B2',
            'is_published' => 1,
        ])->assertRedirect(route('admin.courses.index'));

        $this->actingAs($admin)->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
