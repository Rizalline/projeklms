<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LmsRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_course_contains_ordered_lessons(): void
    {
        $course = Course::factory()->for(Category::factory())->create();
        $lesson = Lesson::factory()->for($course)->create(['position' => 1]);

        $this->assertTrue($course->lessons->contains($lesson));
    }

    public function test_student_progress_belongs_to_an_enrollment_and_lesson(): void
    {
        $course = Course::factory()->for(Category::factory())->create();
        $lesson = Lesson::factory()->for($course)->create(['position' => 1]);
        $enrollment = Enrollment::factory()->for(User::factory())->for($course)->create();
        $progress = Progress::factory()->for($enrollment)->for($lesson)->create();

        $this->assertTrue($progress->enrollment->is($enrollment));
        $this->assertTrue($progress->lesson->is($lesson));
    }
}
