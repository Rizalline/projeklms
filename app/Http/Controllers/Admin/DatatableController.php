<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DatatableController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.datatable', [
            'users' => User::query()
                ->where('role', 'student')
                ->latest()
                ->get(),
            'enrollments' => Enrollment::query()
                ->with(['user', 'course.category'])
                ->latest('enrolled_at')
                ->get(),
            'exportPdf' => $request->input('export') === 'pdf',
            'exportTarget' => $request->input('target', 'enrollments'),
        ]);
    }
}
