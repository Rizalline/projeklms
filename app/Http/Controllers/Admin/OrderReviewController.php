<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OrderReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::query()
                ->with(['user', 'course'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['user', 'course']),
        ]);
    }

    public function markPaid(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            abort_unless(
                filled($lockedOrder->midtrans_order_id)
                    && in_array($lockedOrder->status, [
                        Order::STATUS_PENDING,
                        Order::STATUS_FAILED,
                    ], true),
                409,
            );

            $lockedOrder->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => $lockedOrder->paid_at ?? now(),
                'payment_url' => null,
            ]);

            Enrollment::firstOrCreate([
                'user_id' => $lockedOrder->user_id,
                'course_id' => $lockedOrder->course_id,
            ], [
                'enrolled_at' => now(),
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('status', 'Pesanan ditandai lunas dan kursus telah dibuka.');
    }
}
