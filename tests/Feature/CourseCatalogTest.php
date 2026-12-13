<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_shows_published_courses_only(): void
    {
        $category = Category::factory()->create();
        $publishedCourse = Course::factory()->for($category)->create(['is_published' => true]);
        $draftCourse = Course::factory()->for($category)->create(['is_published' => false]);

        $response = $this->get(route('courses.index'));

        $response
            ->assertOk()
            ->assertSee($publishedCourse->title)
            ->assertDontSee($draftCourse->title);
    }

    public function test_published_course_detail_shows_its_published_lessons(): void
    {
        $course = Course::factory()->for(Category::factory())->create([
            'is_published' => true,
            'price' => 230000,
        ]);
        $publishedLesson = Lesson::factory()->for($course)->create(['is_published' => true, 'position' => 1]);
        $draftLesson = Lesson::factory()->for($course)->create(['is_published' => false, 'position' => 2]);

        $response = $this->get(route('courses.show', $course));

        $response
            ->assertOk()
            ->assertSee($publishedLesson->title)
            ->assertSee('Rp230.000')
            ->assertSee('Daftar Kelas')
            ->assertSee(route('register.course', $course), false)
            ->assertDontSee($draftLesson->title);
    }

    public function test_enrolled_student_can_access_their_class_without_registering_again(): void
    {
        $student = User::factory()->create();
        $enrolledCourse = Course::factory()->for(Category::factory())->create([
            'is_published' => true,
            'price' => 230000,
        ]);
        $otherCourse = Course::factory()->for(Category::factory())->create([
            'is_published' => true,
            'price' => 180000,
        ]);
        Enrollment::factory()->for($student)->for($enrolledCourse)->create();

        $this->actingAs($student)
            ->get(route('courses.show', $enrolledCourse))
            ->assertOk()
            ->assertSee('Akses Kelas')
            ->assertSee(route('student.dashboard'), false)
            ->assertDontSee('Daftar Kelas')
            ->assertDontSee(route('courses.checkout', $enrolledCourse), false);

        $this->get(route('courses.show', $otherCourse))
            ->assertOk()
            ->assertSee('Daftar Kelas')
            ->assertSee(route('courses.checkout', $otherCourse), false);
    }

    public function test_draft_course_is_not_publicly_available(): void
    {
        $course = Course::factory()->for(Category::factory())->create(['is_published' => false]);

        $this->get(route('courses.show', $course))->assertNotFound();
    }
}
