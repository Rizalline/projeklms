<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->where('is_published', true)
            ->with('category')
            ->orderBy('title')
            ->get();

        return view('landing.course-index', compact('courses'));
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless($course->is_published, 404);

        $course->load([
            'category',
            'lessons' => fn ($query) => $query->where('is_published', true),
        ]);

        $user = $request->user();
        $isEnrolled = $user !== null
            && $user->enrollments()->whereBelongsTo($course)->exists();

        return view('landing.course-detail', compact('course', 'isEnrolled'));
    }
}
