<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function show(Request $request, Course $course): Response
    {
        $student = $request->user();
        $enrollment = $student
            ->enrollments()
            ->whereBelongsTo($course)
            ->with([
                'course.lessons' => fn ($query) => $query->where('is_published', true),
                'progress',
            ])
            ->firstOrFail();

        abort_unless($enrollment->isCompleted(), 403);

        return Pdf::loadView('landing.certificate', compact('course', 'student'))
            ->setPaper('a4', 'landscape')
            ->download('sertifikat-'.Str::slug($student->name).'-'.Str::slug($course->title).'.pdf');
    }
}
