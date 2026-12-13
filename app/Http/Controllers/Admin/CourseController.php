<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', ['courses' => Course::query()->with('category')->withCount('lessons')->orderBy('title')->get()]);
    }

    public function create(): View
    {
        return view('admin.courses.create', ['categories' => Category::query()->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::create($this->validatedData($request));
        $this->storeImage($request, $course);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', ['course' => $course, 'categories' => Category::query()->orderBy('name')->get()]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validatedData($request, $course));
        $this->storeImage($request, $course);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->orders()->exists()) {
            return redirect()->route('admin.courses.index')->with('error', 'Kursus tidak dapat dihapus karena sudah memiliki pesanan.');
        }

        if ($course->image_path) {
            Storage::disk('public')->delete($course->image_path);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Course $course = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string'],
            'slug' => ['required', 'string', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'description' => ['required', 'string'],
            'level' => ['required', 'in:A1,A2,B1,B2,C1,C2'],
            'price' => ['nullable', 'integer'],
            'is_published' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($validated['image']);

        return $validated;
    }

    private function storeImage(Request $request, Course $course): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        if ($course->image_path) {
            Storage::disk('public')->delete($course->image_path);
        }

        $course->update(['image_path' => $request->file('image')->store('courses', 'public')]);
    }
}
