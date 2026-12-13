<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Feedback::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'course' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]));

        return redirect()->route('home')->with('feedback_success', 'Kritik dan saran berhasil dikirim.');
    }
}
