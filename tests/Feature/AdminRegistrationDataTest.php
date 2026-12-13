<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_registration_data(): void
    {
        $this->get(route('admin.datatable'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_student_cannot_view_admin_registration_data(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('admin.datatable'))
            ->assertForbidden();
    }

    public function test_admin_sees_registered_accounts_and_course_enrollments(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $student = User::factory()->create([
            'name' => 'New English Learner',
            'email' => 'new-learner@example.com',
        ]);
        $course = Course::factory()
            ->for(Category::factory())
            ->create(['title' => 'English From Database']);
        Enrollment::factory()
            ->for($student)
            ->for($course)
            ->create();

        $this->actingAs($admin)
            ->get(route('admin.datatable'))
            ->assertOk()
            ->assertSee('Data Siswa')
            ->assertSee(route('admin.students.show', $student))
            ->assertSee('new-learner@example.com')
            ->assertSee('Pendaftaran Kursus')
            ->assertSee('English From Database')
            ->assertDontSee($admin->email);

    }
}
