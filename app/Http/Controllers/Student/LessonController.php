<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Progress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View
    {
        abort_unless($lesson->course_id === $course->id && $lesson->is_published, 404);

        $enrollment = $request->user()->enrollments()->where('course_id', $course->id)->firstOrFail();
        $progress = $enrollment->progress()->where('lesson_id', $lesson->id)->first();

        return view('landing.lesson', compact('course', 'lesson', 'progress'));
    }

    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id && $lesson->is_published, 404);

        $enrollment = $request->user()->enrollments()->where('course_id', $course->id)->firstOrFail();

        Progress::updateOrCreate([
            'enrollment_id' => $enrollment->id,
            'lesson_id' => $lesson->id,
        ], [
            'completed_at' => now(),
        ]);

        return redirect()->route('student.dashboard')->with('status', 'Lesson marked as complete.');
    }
}
