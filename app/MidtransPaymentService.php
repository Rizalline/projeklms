<?php

namespace App;

use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransPaymentService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function createPaymentLink(Order $order): string
    {
        $serverKey = config('services.midtrans.server_key');

        if (! is_string($serverKey) || blank($serverKey)) {
            throw new MidtransPaymentException('Pembayaran Midtrans belum dikonfigurasi.');
        }

        if ($order->status === Order::STATUS_PENDING && filled($order->payment_url)) {
            return $order->payment_url;
        }

        if (! in_array($order->status, [
            Order::STATUS_PENDING,
            Order::STATUS_FAILED,
        ], true)) {
            throw new MidtransPaymentException('Pesanan ini tidak dapat dibayar.');
        }

        $midtransOrderId = $order->midtrans_order_id;

        if ($order->status !== Order::STATUS_PENDING || blank($midtransOrderId)) {
            $midtransOrderId = (string) Str::uuid();
        }

        $order->update([
            'status' => Order::STATUS_PENDING,
            'midtrans_order_id' => $midtransOrderId,
            'payment_url' => null,
        ]);

        $isProduction = (bool) config('services.midtrans.is_production', false);
        $endpoint = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withBasicAuth($serverKey, '')
                ->connectTimeout(3)
                ->timeout(15)
                ->post($endpoint, [
                    'transaction_details' => [
                        'order_id' => $midtransOrderId,
                        'gross_amount' => $order->amount,
                    ],
                    'item_details' => [[
                        'id' => (string) $order->course_id,
                        'price' => $order->amount,
                        'quantity' => 1,
                        'name' => Str::limit($order->course->title, 50, ''),
                    ]],
                    'customer_details' => [
                        'first_name' => $order->user->name,
                        'email' => $order->user->email,
                        'phone' => $order->user->phone,
                    ],
                    'callbacks' => [
                        'finish' => route('orders.show', $order),
                    ],
                ]);
        } catch (ConnectionException $exception) {
            throw new MidtransPaymentException(
                'Tidak dapat terhubung ke Midtrans. Silakan coba lagi.',
                previous: $exception,
            );
        }

        if (! $response->successful()) {
            throw new MidtransPaymentException(
                'Midtrans menolak permintaan pembayaran. Periksa konfigurasi dan coba lagi.',
            );
        }

        $paymentUrl = $response->json('redirect_url');
        $expectedHost = $isProduction ? 'app.midtrans.com' : 'app.sandbox.midtrans.com';

        if (! is_string($paymentUrl)
            || parse_url($paymentUrl, PHP_URL_SCHEME) !== 'https'
            || parse_url($paymentUrl, PHP_URL_HOST) !== $expectedHost) {
            throw new MidtransPaymentException('Midtrans tidak mengembalikan tautan pembayaran yang valid.');
        }

        $order->refresh();

        if ($order->status === Order::STATUS_PENDING
            && $order->midtrans_order_id === $midtransOrderId) {
            $order->update(['payment_url' => $paymentUrl]);
        }

        return $paymentUrl;
    }

    /**
     * @param  array<string, mixed>  $notification
     */
    public function hasValidNotificationSignature(array $notification): bool
    {
        $serverKey = config('services.midtrans.server_key');
        $signature = $notification['signature_key'] ?? null;

        if (! is_string($serverKey) || blank($serverKey) || ! is_string($signature)) {
            return false;
        }

        $expectedSignature = hash('sha512', implode('', [
            $notification['order_id'],
            $notification['status_code'],
            $notification['gross_amount'],
            $serverKey,
        ]));

        return hash_equals($expectedSignature, $signature);
    }

    public function notificationAmountMatches(Order $order, string $grossAmount): bool
    {
        if (preg_match('/\A(\d+)(?:\.(\d{1,2}))?\z/', $grossAmount, $matches) !== 1) {
            return false;
        }

        $wholeAmount = ltrim($matches[1], '0');
        $wholeAmount = $wholeAmount === '' ? '0' : $wholeAmount;
        $fractionalAmount = str_pad($matches[2] ?? '', 2, '0');

        return $wholeAmount === (string) $order->amount
            && $fractionalAmount === '00';
    }

    /**
     * @param  array<string, mixed>  $notification
     */
    public function applyNotification(Order $order, array $notification): void
    {
        DB::transaction(function () use ($order, $notification): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->midtrans_order_id !== $notification['order_id']
                || $lockedOrder->status === Order::STATUS_PAID) {
                return;
            }

            $transactionStatus = $notification['transaction_status'];
            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && ($notification['fraud_status'] ?? null) === 'accept');
            $isFailed = in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)
                || ($transactionStatus === 'capture' && ($notification['fraud_status'] ?? null) === 'deny');

            if ($isPaid) {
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
            } elseif ($isFailed) {
                $lockedOrder->update([
                    'status' => Order::STATUS_FAILED,
                    'payment_url' => null,
                ]);
            }
        });
    }
}
