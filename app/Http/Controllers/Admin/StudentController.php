<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function show(User $student): View
    {
        $this->ensureStudent($student);

        return view('admin.students.show', [
            'student' => $student->load(['enrollments.course', 'orders.course']),
        ]);
    }

    public function edit(User $student): View
    {
        $this->ensureStudent($student);

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        $this->ensureStudent($student);

        $student->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]));

        return redirect()->route('admin.students.show', $student)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $student): RedirectResponse
    {
        $this->ensureStudent($student);

        $student->forceFill([
            'name' => 'Siswa dihapus',
            'email' => 'deleted-student-'.$student->getKey().'@example.invalid',
            'phone' => null,
            'address' => null,
            'password' => Str::random(64),
            'remember_token' => Str::random(60),
            'email_verified_at' => null,
            'role' => 'deleted',
        ])->save();

        $student->delete();

        return redirect()->route('admin.datatable')
            ->with('success', 'Akun siswa berhasil dinonaktifkan dan data pribadinya dianonimkan. Riwayat pesanan tetap disimpan.');
    }

    private function ensureStudent(User $student): void
    {
        abort_unless($student->getAttribute('role') === 'student', 404);
    }
}
