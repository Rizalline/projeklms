<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->where('is_published', true)
            ->with('category')
            ->orderBy('title')
            ->get();

        return view('landing.pricing', compact('courses'));
    }
}
