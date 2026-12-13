<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentLearningTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_registration_page_shows_the_selected_course(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 275000]);

        $this->get(route('register.course', $course))
            ->assertOk()
            ->assertSee('Daftar di EnglishPath')
            ->assertSee($course->title)
            ->assertSee('Rp275.000')
            ->assertSee('action="'.route('register.course.store', $course).'"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="address"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_guest_sees_the_login_link_in_the_landing_header(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login').'" class="nav-link">Masuk</a>', false)
            ->assertSee('href="'.route('pricing').'" class="nav-link">Paket</a>', false)
            ->assertDontSee('Keluar');
    }

    public function test_authenticated_student_sees_a_csrf_protected_logout_button(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('type="submit" form="landing-logout-form" class="nav-link bg-transparent border-0">Keluar</button>', false)
            ->assertDontSee('href="'.route('login').'" class="nav-link">Masuk</a>', false);
    }

    public function test_registration_cannot_assign_admin_role_to_a_new_user(): void
    {
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['price' => 275000]);

        $response = $this->post(route('register.course.store', $course), [
            'name' => 'English Learner',
            'email' => 'learner@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Belajar No. 1, Semarang',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $student = User::query()->where('email', 'learner@example.com')->firstOrFail();
        $order = Order::query()->whereBelongsTo($student)->firstOrFail();

        $this->assertStringStartsWith('https://app.sandbox.midtrans.com/snap/v4/redirection/', $response->headers->get('Location'));
        $this->assertAuthenticatedAs($student);
        $this->assertDatabaseHas('users', [
            'email' => 'learner@example.com',
            'role' => 'student',
        ]);
    }

    public function test_student_without_enrollments_sees_the_empty_learning_dashboard(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada kelas yang diikuti');
    }

    public function test_authenticated_student_can_enroll_and_complete_a_lesson(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->for(Category::factory())->create(['is_published' => true]);
        $lesson = Lesson::factory()->for($course)->create(['is_published' => true, 'position' => 1]);

        Enrollment::factory()->for($user)->for($course)->create();

        $this->actingAs($user)
            ->get(route('student.lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee($lesson->title);

        $this->actingAs($user)
            ->post(route('student.lessons.complete', [$course, $lesson]))
            ->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('progress', ['lesson_id' => $lesson->id]);
    }

    public function test_certificate_unlocks_after_all_published_lessons_are_completed(): void
    {
        $student = User::factory()->create(['name' => 'Alya Putri']);
        $course = Course::factory()->for(Category::factory())->create(['is_published' => true]);
        $enrollment = Enrollment::factory()->for($student)->for($course)->create();
        $lessons = collect([1, 2, 3])->map(
            fn (int $position) => Lesson::factory()->for($course)->create([
                'is_published' => true,
                'position' => $position,
            ]),
        );
        Lesson::factory()->for($course)->create([
            'is_published' => false,
            'position' => 4,
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertDontSee('Download PDF');

        $this->get(route('student.courses.certificate', $course))->assertForbidden();

        foreach ($lessons->take(2) as $lesson) {
            $this->post(route('student.lessons.complete', [$course, $lesson]))
                ->assertRedirect(route('student.dashboard'));
        }

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertDontSee('Download PDF');

        $lastLesson = $lessons->last();
        $this->post(route('student.lessons.complete', [$course, $lastLesson]))
            ->assertRedirect(route('student.dashboard'));

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Download PDF')
            ->assertSee(route('student.courses.certificate', $course), false);

        $response = $this->get(route('student.courses.certificate', $course));
        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringStartsWith('attachment;', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('Alya Putri', view('landing.certificate', [
            'student' => $student,
            'course' => $course,
        ])->render());

        preg_match('/\/?MediaBox\s*\[\s*0(?:\.0+)?\s+0(?:\.0+)?\s+([\d.]+)\s+([\d.]+)\s*\]/', $response->getContent(), $mediaBox);
        $this->assertCount(3, $mediaBox);
        $this->assertGreaterThan((float) $mediaBox[2], (float) $mediaBox[1]);
        $this->assertSame(1, preg_match_all('/\/Type\s*\/Page\b/', $response->getContent()));

        $anotherStudent = User::factory()->create();
        $this->actingAs($anotherStudent)
            ->get(route('student.courses.certificate', $course))
            ->assertNotFound();
    }
}
