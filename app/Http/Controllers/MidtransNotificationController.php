<?php

namespace App\Http\Controllers;

use App\MidtransPaymentService;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransPaymentService $payments): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'string', 'max:50'],
            'status_code' => ['required', 'string', 'max:3'],
            'gross_amount' => ['required', 'string', 'regex:/\A\d+(?:\.\d{1,2})?\z/'],
            'signature_key' => ['required', 'string', 'regex:/\A[a-fA-F0-9]{128}\z/'],
            'transaction_status' => ['required', 'string', 'max:32'],
            'fraud_status' => ['nullable', 'string', 'max:32'],
            'currency' => ['sometimes', 'string', 'in:IDR'],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Invalid notification payload.'], 422);
        }

        $notification = $validator->validated();

        if (! $payments->hasValidNotificationSignature($notification)) {
            return response()->json(['message' => 'Invalid notification signature.'], 403);
        }

        $order = Order::query()
            ->where('midtrans_order_id', $notification['order_id'])
            ->first();

        if ($order === null) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        if (($notification['currency'] ?? 'IDR') !== 'IDR'
            || ! $payments->notificationAmountMatches($order, $notification['gross_amount'])) {
            return response()->json(['message' => 'Notification does not match the order.'], 422);
        }

        $payments->applyNotification($order, $notification);

        return response()->json(['message' => 'Notification processed.']);
    }
}
