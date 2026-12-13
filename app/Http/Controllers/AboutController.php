<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('landing.about', [
            'courses' => Course::query()->where('is_published', true)->orderBy('title')->get(),
        ]);
    }
}
