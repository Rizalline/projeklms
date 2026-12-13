<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\MidtransPaymentException;
use App\MidtransPaymentService;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->route('pricing');
    }

    public function form(Course $course): View
    {
        abort_unless($course->is_published && $course->price > 0, 404);

        return view('landing.register', compact('course'));
    }

    public function store(
        Request $request,
        Course $course,
        MidtransPaymentService $payments,
    ): RedirectResponse {
        abort_unless($course->is_published && $course->price > 0, 404);

        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! $payments->isConfigured()) {
            return back()->withInput()->withErrors([
                'payment' => 'Pembayaran Midtrans belum dikonfigurasi. Silakan hubungi admin.',
            ]);
        }

        /** @var array{0: User, 1: Order} $registration */
        $registration = DB::transaction(function () use ($attributes, $course): array {
            $user = User::create($attributes);
            $order = $user->orders()->create([
                'course_id' => $course->id,
                'order_number' => (string) Str::uuid(),
                'amount' => $course->price,
                'currency' => 'IDR',
                'status' => Order::STATUS_PENDING,
            ]);

            return [$user, $order];
        });

        [$user, $order] = $registration;

        Auth::login($user);
        $request->session()->regenerate();

        try {
            $paymentUrl = $payments->createPaymentLink($order);
        } catch (MidtransPaymentException $exception) {
            return redirect()->route('orders.show', $order)
                ->withErrors(['payment' => $exception->getMessage()]);
        }

        return redirect()->away($paymentUrl);
    }
}
