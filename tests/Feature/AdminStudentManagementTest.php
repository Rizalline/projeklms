<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminStudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_a_student_and_their_enrollments_and_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($admin)
            ->get(route('admin.students.show', $student))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($student->email)
            ->assertSee('Kursus yang Diikuti')
            ->assertSee('Riwayat Pesanan');

        $this->get(route('admin.students.edit', $student))
            ->assertOk()
            ->assertSee('Ubah Data Siswa')
            ->assertSee($student->email);
    }

    public function test_admin_can_update_student_contact_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($admin)
            ->put(route('admin.students.update', $student), [
                'name' => 'Nama Baru',
                'email' => $student->email,
                'phone' => '08123456789',
                'address' => 'Alamat Baru',
            ])
            ->assertRedirect(route('admin.students.show', $student));

        $this->assertDatabaseHas('users', [
            'id' => $student->getKey(),
            'name' => 'Nama Baru',
            'phone' => '08123456789',
            'address' => 'Alamat Baru',
        ]);
    }

    public function test_admin_can_anonymize_and_soft_delete_student_without_losing_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $order = Order::factory()->for($student)->create();

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.datatable'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('users', ['id' => $student->getKey()]);
        $this->assertDatabaseHas('orders', ['id' => $order->getKey(), 'user_id' => $student->getKey()]);

        $anonymizedStudent = User::withTrashed()->findOrFail($student->getKey());
        $this->assertSame('Siswa dihapus', $anonymizedStudent->name);
        $this->assertSame('deleted-student-'.$student->getKey().'@example.invalid', $anonymizedStudent->email);
        $this->assertNull($anonymizedStudent->phone);
        $this->assertNull($anonymizedStudent->address);
        $this->assertSame('Siswa dihapus', $order->fresh()->user->name);
    }

    public function test_deleted_student_is_not_available_for_login_or_student_listing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'student',
            'email' => 'student-to-delete@example.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.datatable'))
            ->assertSessionHas('success');

        $this->get(route('admin.datatable'))
            ->assertOk()
            ->assertDontSee('student-to-delete@example.com');

        $this->assertFalse(Auth::attempt([
            'email' => 'student-to-delete@example.com',
            'password' => 'password',
        ]));
    }

    public function test_student_management_routes_do_not_allow_managing_admin_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.students.show', $anotherAdmin))
            ->assertNotFound();

        $this->delete(route('admin.students.destroy', $anotherAdmin))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $anotherAdmin->getKey()]);
    }
}
