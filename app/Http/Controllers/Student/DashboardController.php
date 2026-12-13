<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $enrollments = $request->user()
            ->enrollments()
            ->with([
                'course.category',
                'course.lessons' => fn ($query) => $query->where('is_published', true),
                'progress',
            ])
            ->latest('enrolled_at')
            ->get();

        $orders = $request->user()
            ->orders()
            ->with('course')
            ->latest()
            ->get();

        return view('landing.student-dashboard', compact('enrollments', 'orders'));
    }
}
