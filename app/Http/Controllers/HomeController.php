<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('landing.home', [
            'courses' => Course::query()
                ->where('is_published', true)
                ->with('category')
                ->orderBy('title')
                ->get(),
        ]);
    }
}
