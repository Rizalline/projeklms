<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'learnerCount' => User::query()->where('role', 'student')->count(),
            'courseCount' => Course::query()->where('is_published', true)->count(),
            'lessonCount' => Lesson::query()->where('is_published', true)->count(),
            'enrollmentCount' => Enrollment::count(),
            'latestStudents' => User::query()
                ->where('role', 'student')
                ->withCount('enrollments')
                ->latest()
                ->limit(5)
                ->get(),
            'latestEnrollments' => Enrollment::query()
                ->with(['user', 'course'])
                ->latest('enrolled_at')
                ->limit(5)
                ->get(),
            'popularCourses' => Course::query()
                ->where('is_published', true)
                ->withCount('enrollments')
                ->orderByDesc('enrollments_count')
                ->orderBy('title')
                ->limit(5)
                ->get(),
        ]);
    }
}
