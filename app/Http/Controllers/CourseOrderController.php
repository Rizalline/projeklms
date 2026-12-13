<?php

namespace App\Http\Controllers;

use App\MidtransPaymentException;
use App\MidtransPaymentService;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseOrderController extends Controller
{
    public function checkout(Request $request, Course $course, MidtransPaymentService $payments): View|RedirectResponse
    {
        abort_unless($course->is_published && $course->price > 0, 404);

        if ($request->user()->enrollments()->whereBelongsTo($course)->exists()) {
            return redirect()->route('student.dashboard')
                ->with('status', 'Kamu sudah terdaftar di kelas ini.');
        }

        return view('landing.checkout', [
            'course' => $course,
            'midtransConfigured' => $payments->isConfigured(),
        ]);
    }

    public function store(Request $request, Course $course, MidtransPaymentService $payments): RedirectResponse
    {
        abort_unless($course->is_published && $course->price > 0, 404);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        if (! $payments->isConfigured()) {
            return back()->withErrors([
                'payment' => 'Pembayaran Midtrans belum dikonfigurasi. Silakan hubungi admin.',
            ]);
        }

        $order = DB::transaction(function () use ($course, $request, $validated): ?Order {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);
            $user->update([
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);

            if ($user->enrollments()->whereBelongsTo($course)->exists()) {
                return null;
            }

            $existingOrder = $user->orders()
                ->whereBelongsTo($course)
                ->latest()
                ->first();

            if ($existingOrder !== null) {
                return $existingOrder;
            }

            return $user->orders()->create([
                'course_id' => $course->id,
                'order_number' => (string) Str::uuid(),
                'amount' => $course->price,
                'currency' => 'IDR',
                'status' => Order::STATUS_PENDING,
            ]);
        });

        if ($order === null) {
            return redirect()->route('student.dashboard')
                ->with('status', 'Kamu sudah terdaftar di kelas ini.');
        }

        if (in_array($order->status, [
            Order::STATUS_PAID,
        ], true)) {
            return redirect()->route('orders.show', $order);
        }

        return $this->redirectToPayment($order, $payments);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('course');

        return view('landing.order', [
            'order' => $order,
        ]);
    }

    public function pay(Request $request, Order $order, MidtransPaymentService $payments): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return $this->redirectToPayment($order, $payments);
    }

    private function redirectToPayment(Order $order, MidtransPaymentService $payments): RedirectResponse
    {
        try {
            $paymentUrl = $payments->createPaymentLink($order);
        } catch (MidtransPaymentException $exception) {
            return redirect()->route('orders.show', $order)
                ->withErrors(['payment' => $exception->getMessage()]);
        }

        return redirect()->away($paymentUrl);
    }
}
