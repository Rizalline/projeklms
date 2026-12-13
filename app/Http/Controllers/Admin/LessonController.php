<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    public function index(): View
    {
        return view('admin.lessons.index', [
            'courses' => Course::query()->with('lessons')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.lessons.create', [
            'courses' => Course::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Lesson::create($this->validatedData($request));

        return redirect()->route('admin.lessons.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Lesson $lesson): View
    {
        return view('admin.lessons.edit', [
            'lesson' => $lesson,
            'courses' => Course::query()->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson->update($this->validatedData($request, $lesson));

        return redirect()->route('admin.lessons.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        return redirect()->route('admin.lessons.index')->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Lesson $lesson = null): array
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lessons', 'slug')
                    ->where('course_id', $request->integer('course_id'))
                    ->ignore($lesson?->id),
            ],
            'content' => ['nullable', 'string'],
            'video_path' => ['nullable', 'url', 'max:255', 'regex:~(youtube\.com|youtu\.be)~i'],
            'position' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('lessons', 'position')
                    ->where('course_id', $request->integer('course_id'))
                    ->ignore($lesson?->id),
            ],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}
