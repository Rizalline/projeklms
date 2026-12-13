<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CoursePriceController extends Controller
{
    public function index(): View
    {
        return view('admin.course-prices', [
            'courses' => Course::query()
                ->with('category')
                ->orderBy('title')
                ->paginate(20),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'price' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ]);

        $course->update($validated);

        return redirect()->route('admin.course-prices.index')
            ->with('status', 'Harga kursus berhasil diperbarui.');
    }
}
