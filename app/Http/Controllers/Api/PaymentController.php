<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\BuyNow;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShippingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    private ?array $orderColumns = null;
    private ?array $orderPaymentColumns = null;

    private function razorpay(): Api
    {
        $key = config('services.razorpay.key') ?: env('RAZORPAY_KEY');
        $secret = config('services.razorpay.secret') ?: env('RAZORPAY_SECRET');

        return new Api($key, $secret);
    }

    private function razorpayKey(): ?string
    {
        return config('services.razorpay.key') ?: env('RAZORPAY_KEY');
    }

    /**
     * Proceed to Razorpay Payment API (called on "Proceed to Payment" click from checkout?source=buy_now or cart).
     * Supports both:
     * 1) Creating a pending Razorpay order directly from Buy Now / Cart items
     * 2) Creating a Razorpay order for an existing pending Order via order_id
     */
    public function proceedToPayment(Request $request)
    {
        $user = $this->resolveApiUser($request);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Please login to proceed with payment',
            ], 401);
        }

        $sessionId = $this->getSessionId($request);

        DB::beginTransaction();

        try {
            $order = null;
            $shippingAddress = null;
            $explicitSource = $request->input('source')
                ?: $request->input('checkout_type')
                ?: $request->query('source');

            $source = strtolower((string) ($explicitSource ?: 'buy_now'));

            $requestedOrderId = $request->input('order_id');
            if (!empty($requestedOrderId)) {
                $order = $this->findOrderForUser($requestedOrderId, $user->id);

                if (!$order) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Order not found',
                    ], 404);
                }

                if ($order->payment_status === 'paid') {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Order payment is already completed',
                    ], 422);
                }

                $shippingAddress = $order->shippingAddress()->first();
            } else {
                $isCartSource = ($source === 'cart');
                $items = $this->fetchCheckoutItems($user->id, $sessionId, $isCartSource);

                if ($items->isEmpty() && empty($explicitSource)) {
                    $isCartSource = !$isCartSource;
                    $source = $isCartSource ? 'cart' : 'buy_now';
                    $items = $this->fetchCheckoutItems($user->id, $sessionId, $isCartSource);
                }

                if ($items->isEmpty()) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'No items found for checkout',
                    ], 404);
                }

                $address = $this->resolveDeliveryAddress($request, $items, $user->id);
                if (!$address) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Please select or add a delivery address to proceed with payment',
                    ], 422);
                }

                $subtotal = 0.0;
                foreach ($items as $item) {
                    $availableStock = $this->getAvailableStock($item->product_id, $item->variant_id);
                    if ($availableStock < (int) $item->quantity) {
                        $productName = $item->product->name . ($item->variant ? ' (' . ($item->variant->sku ?? 'Variant') . ')' : '');
                        DB::rollBack();
                        return response()->json([
                            'status' => false,
                            'message' => 'Insufficient stock for ' . $productName,
                            'available_stock' => $availableStock,
                        ], 400);
                    }

                    $subtotal += $this->getItemUnitPrice($item) * (int) $item->quantity;
                }
                $subtotal = round($subtotal, 2);

                $discountAmount = 0.0;
                $couponCode = null;
                $couponCodeToUse = $request->input('coupon_code') ?: $items->first()?->coupon_code;

                if (!empty($couponCodeToUse)) {
                    $coupon = Coupon::where('code', $couponCodeToUse)->where('status', 1)->first();
                    if ($coupon) {
                        if ($coupon->hasReachedUserLimit($user->id)) {
                            DB::rollBack();
                            return response()->json([
                                'status' => false,
                                'message' => "You have already used this coupon {$coupon->usage_limit} times.",
                            ], 422);
                        }

                        $couponDiscount = $this->calculateCouponDiscount($coupon, $subtotal, $user->id);
                        if ($couponDiscount > 0) {
                            $discountAmount = $couponDiscount;
                            $couponCode = $coupon->code;
                        }
                    }
                }

                $gstPercentage = 0.0;
                $amountAfterDiscount = max(0, $subtotal - $discountAmount);
                $gstAmount = round(($amountAfterDiscount * $gstPercentage) / 100, 2);
                $shippingCharge = $this->calculateShippingCharge($subtotal);
                $grandTotal = round($amountAfterDiscount + $gstAmount + $shippingCharge, 2);

                $orderPayload = $this->filterColumns('orders', [
                    'user_id' => $user->id,
                    'order_id' => Order::temporaryOrderNumber(),
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'coupon_discount' => $discountAmount,
                    'coupon_code' => $couponCode,
                    'shipping_charge' => $shippingCharge,
                    'gst_rate' => $gstPercentage,
                    'cgst_amount' => round($gstAmount / 2, 2),
                    'sgst_amount' => round($gstAmount / 2, 2),
                    'igst_amount' => 0,
                    'taxable_amount' => max(0, round($amountAfterDiscount - $gstAmount, 2)),
                    'grand_total' => $grandTotal,
                    'paid_amount' => 0,
                    'due_amount' => $grandTotal,
                    'payment_method' => 'razorpay',
                    'payment_gateway' => 'razorpay',
                    'payment_type' => 'full',
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                    'invoice_date' => now(),
                    'order_source' => $source,
                    'notes' => 'awaiting_payment:' . $source,
                ]);

                $order = Order::create($orderPayload);

                $formattedAddress = $address->formatted_address ?? (
                    $address->address ?: trim(($address->flat ?? '') . ', ' . ($address->area ?? ''), ', ')
                );

                $addressPayload = [
                    'order_id' => $order->id,
                    'name' => $address->name ?? ($user->name ?? 'Customer'),
                    'phone' => $address->phone ?? ($user->phone ?? ''),
                    'alternate_phone' => $address->alternate_phone ?? null,
                    'company_name' => $address->company_name ?? null,
                    'gstin' => $address->gstin ?? null,
                    'address' => $formattedAddress ?: 'Address',
                    'landmark' => $address->landmark ?? null,
                    'city' => $address->city ?? '',
                    'state' => $address->state ?? '',
                    'country' => $address->country ?? 'India',
                    'pincode' => $address->pincode ?? '',
                ];
                $shippingAddress = OrderAddress::create(array_merge($addressPayload, ['type' => 'shipping']));
                OrderAddress::create(array_merge($addressPayload, ['type' => 'billing']));

                foreach ($items as $item) {
                    $unitPrice = $this->getItemUnitPrice($item);
                    $variant = $item->variant ?: ($item->variant_id ? ProductVariant::find($item->variant_id) : null);
                    $product = $item->product ?: Product::find($item->product_id);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'product_name' => $product?->name,
                        'product_image' => $product?->thumbnail,
                        'product_sku' => $variant?->sku ?: ($product?->sku ?? null),
                        'arch' => $item->arch ?? $variant?->arch,
                        'size' => ($item->size !== null && $item->size !== '') ? (string) $item->size : ($variant?->size !== null && $variant?->size !== '' ? (string) $variant->size : null),
                        'quantity' => (int) $item->quantity,
                        'price' => $unitPrice,
                        'total' => round($unitPrice * (int) $item->quantity, 2),
                    ]);
                }

                $order->assignOrderNumber();
            }

            $grandTotal = (float) $order->grand_total;
            $payNow = round((float) ($order->due_amount > 0 ? $order->due_amount : $grandTotal), 2);

            if ($payNow <= 0) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Payable amount must be greater than zero',
                ], 422);
            }

            $dueAfterPayment = round(max(0, $grandTotal - ((float) $order->paid_amount + $payNow)), 2);
            $amountInPaise = (int) round($payNow * 100);
            $api = $this->razorpay();

            $razorpayOrder = $api->order->create([
                'receipt' => (string) ($order->display_order_id ?: ('order_' . $order->id)),
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'payment_capture' => 1,
                'notes' => [
                    'order_id' => $order->id,
                    'order_number' => $order->display_order_id,
                    'user_id' => $user->id,
                    'source' => $order->order_source ?: $source,
                ],
            ]);

            $razorpayOrderArray = method_exists($razorpayOrder, 'toArray')
                ? $razorpayOrder->toArray()
                : (array) $razorpayOrder;

            $razorpayOrderId = $razorpayOrderArray['id'] ?? $razorpayOrder['id'];

            $order->update($this->filterColumns('orders', [
                'payment_method' => 'razorpay',
                'payment_gateway' => 'razorpay',
                'payment_type' => 'full',
                'razorpay_order_id' => $razorpayOrderId,
            ]));

            DB::commit();

            $razorpayKey = $this->razorpayKey();
            $prefill = [
                'name' => $shippingAddress?->name ?: ($user->name ?? ''),
                'email' => $user->email ?? '',
                'contact' => $shippingAddress?->phone ?: ($user->phone ?? ''),
            ];

            return response()->json([
                'status' => true,
                'message' => 'Razorpay payment initialized successfully',
                'order_id' => $order->id,
                'order_number' => $order->display_order_id,
                'payment_method' => 'razorpay',
                'amount' => $payNow,
                'amount_in_paise' => $amountInPaise,
                'currency' => 'INR',
                'razorpay_key' => $razorpayKey,
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay' => [
                    'key' => $razorpayKey,
                    'order_id' => $razorpayOrderId,
                    'amount' => $amountInPaise,
                    'currency' => 'INR',
                    'name' => config('app.name', 'Kids-e-Dental'),
                    'description' => 'Order ' . $order->display_order_id,
                    'prefill' => $prefill,
                ],
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->display_order_id,
                    'subtotal' => round((float) $order->subtotal, 2),
                    'discount_amount' => round((float) $order->discount, 2),
                    'gst_amount' => round((float) ($order->cgst_amount + $order->sgst_amount + $order->igst_amount), 2),
                    'shipping_charge' => round((float) $order->shipping_charge, 2),
                    'grand_total' => $grandTotal,
                    'pay_now' => $payNow,
                    'due_amount' => $dueAfterPayment,
                    'amount' => $payNow,
                    'amount_in_paise' => $amountInPaise,
                    'currency' => 'INR',
                    'payment_method' => 'razorpay',
                    'coupon_applied' => $order->coupon_code,
                    'razorpay_key' => $razorpayKey,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_order' => $razorpayOrderArray,
                    'prefill' => $prefill,
                ],
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Proceed to payment failed: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to initialize Razorpay payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Backward-compatible createOrder endpoint delegating to proceedToPayment.
     */
    public function createOrder(Request $request)
    {
        return $this->proceedToPayment($request);
    }

    /**
     * Verify Razorpay Payment API (/api/verify-payment, /api/varify-payment, /api/payment/verify).
     */
    public function verifyPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'nullable',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $this->resolveApiUser($request);
        $razorpayOrderId = trim((string) $request->input('razorpay_order_id'));
        $razorpayPaymentId = trim((string) $request->input('razorpay_payment_id'));
        $razorpaySignature = trim((string) $request->input('razorpay_signature'));

        $order = $this->findOrderForVerification($request->input('order_id'), $razorpayOrderId, $user?->id);

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found for payment verification',
            ], 404);
        }

        try {
            $api = $this->razorpay();

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature,
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay signature verification failed for order #' . $order->id . ': ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Payment verification failed: invalid signature',
                'error' => $e->getMessage(),
            ], 400);
        }

        if ($order->payment_status === 'paid' || OrderPayment::where('transaction_id', $razorpayPaymentId)->where('status', 'success')->exists()) {
            return response()->json([
                'status' => true,
                'message' => 'Payment verified successfully',
                'order_id' => $order->id,
                'order_number' => $order->display_order_id,
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->display_order_id,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'transaction_id' => $razorpayPaymentId,
                    'grand_total' => round((float) $order->grand_total, 2),
                    'paid_amount' => round((float) $order->paid_amount, 2),
                    'due_amount' => round((float) $order->due_amount, 2),
                    'payment_status' => $order->payment_status,
                    'order_status' => $order->order_status,
                ],
            ], 200);
        }

        $paidAmount = (float) ($order->due_amount > 0 ? $order->due_amount : $order->grand_total);
        try {
            $payment = $api->payment->fetch($razorpayPaymentId);
            if (!empty($payment['amount'])) {
                $paidAmount = round(((float) $payment['amount']) / 100, 2);
            }
        } catch (\Throwable $e) {
            Log::warning('Unable to fetch Razorpay payment amount for ' . $razorpayPaymentId . ': ' . $e->getMessage());
        }

        DB::beginTransaction();

        try {
            $order = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            $paymentStage = ($order->payment_type === 'partial') ? 'advance' : 'full';

            OrderPayment::create($this->filterColumns('order_payments', [
                'order_id' => $order->id,
                'amount' => $paidAmount,
                'type' => 'payment',
                'payment_method' => 'razorpay',
                'reference' => $razorpayOrderId,
                'transaction_id' => $razorpayPaymentId,
                'status' => 'success',
                'paid_at' => now(),
                'note' => 'Verified via Razorpay',
                'payment_stage' => $paymentStage,
            ]));

            $newPaidAmount = round((float) $order->paid_amount + $paidAmount, 2);
            $newDueAmount = round(max(0, (float) $order->grand_total - $newPaidAmount), 2);
            $paymentStatus = $newDueAmount > 0 ? 'partial' : 'paid';

            $shouldFinalizeOrder = in_array($order->order_source, ['buy_now', 'cart'], true)
                || str_starts_with((string) $order->notes, 'awaiting_payment:');

            $effectiveSource = $order->order_source ?: str_replace('awaiting_payment:', '', (string) $order->notes);

            $orderUpdate = [
                'transaction_id' => $razorpayPaymentId,
                'payment_gateway' => 'razorpay',
                'payment_method' => 'razorpay',
                'payment_id' => $razorpayPaymentId,
                'razorpay_order_id' => $razorpayOrderId,
                'paid_amount' => $newPaidAmount,
                'due_amount' => $newDueAmount,
                'payment_status' => $paymentStatus,
                'order_status' => 'processing',
            ];

            if (str_starts_with((string) $order->notes, 'awaiting_payment:')) {
                $orderUpdate['notes'] = null;
            }

            $order->update($this->filterColumns('orders', $orderUpdate));

            if ($shouldFinalizeOrder) {
                foreach ($order->items as $orderItem) {
                    $this->deductItemStock($orderItem->product_id, $orderItem->variant_id, (int) $orderItem->quantity);
                }

                if (!empty($order->coupon_code)) {
                    Coupon::where('code', $order->coupon_code)->increment('used_count');
                }

                $this->clearPurchasedItems($order, $this->getSessionId($request), $effectiveSource);
            }

            $order->assignOrderNumber();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Payment verified successfully',
                'order_id' => $order->id,
                'order_number' => $order->display_order_id,
                'payment_status' => $paymentStatus,
                'order_status' => 'processing',
                'paid_amount' => $newPaidAmount,
                'due_amount' => $newDueAmount,
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->display_order_id,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'transaction_id' => $razorpayPaymentId,
                    'grand_total' => round((float) $order->grand_total, 2),
                    'paid_amount' => $newPaidAmount,
                    'due_amount' => $newDueAmount,
                    'payment_status' => $paymentStatus,
                    'order_status' => 'processing',
                    'payment_type' => $order->payment_type,
                    'is_completed' => $newDueAmount <= 0,
                ],
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Payment verification update failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Razorpay webhook handler.
     */
    public function webhook(Request $request)
    {
        try {
            $payload = $request->all();

            if (($payload['event'] ?? null) === 'payment.captured') {
                $payment = $payload['payload']['payment']['entity'] ?? [];
                $razorpayPaymentId = $payment['id'] ?? null;
                $razorpayOrderId = $payment['order_id'] ?? null;

                $order = null;
                if ($razorpayOrderId && Schema::hasColumn('orders', 'razorpay_order_id')) {
                    $order = Order::where('razorpay_order_id', $razorpayOrderId)->first();
                }
                if (!$order && $razorpayPaymentId && Schema::hasColumn('orders', 'payment_id')) {
                    $order = Order::where('payment_id', $razorpayPaymentId)->first();
                }

                if ($order && $order->payment_status !== 'paid') {
                    $paidAmount = !empty($payment['amount'])
                        ? round(((float) $payment['amount']) / 100, 2)
                        : (float) $order->grand_total;

                    $order->update($this->filterColumns('orders', [
                        'payment_status' => 'paid',
                        'order_status' => 'processing',
                        'payment_gateway' => 'razorpay',
                        'payment_method' => 'razorpay',
                        'payment_id' => $razorpayPaymentId,
                        'transaction_id' => $razorpayPaymentId,
                        'paid_amount' => $paidAmount,
                        'due_amount' => 0,
                    ]));
                }
            }

            return response()->json(['status' => true]);
        } catch (\Throwable $e) {
            Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['status' => false], 500);
        }
    }

    private function findOrderForUser($orderIdentifier, int $userId): ?Order
    {
        $query = Order::where('user_id', $userId);

        if (is_numeric($orderIdentifier)) {
            return (clone $query)->where('id', (int) $orderIdentifier)->first()
                ?: (clone $query)->where('order_id', (string) $orderIdentifier)->first();
        }

        return $query->where('order_id', trim((string) $orderIdentifier))->first();
    }

    private function findOrderForVerification($orderIdentifier, string $razorpayOrderId, ?int $userId): ?Order
    {
        if (!empty($orderIdentifier)) {
            $query = Order::query();
            if ($userId) {
                $query->where('user_id', $userId);
            }

            $found = is_numeric($orderIdentifier)
                ? (clone $query)->where('id', (int) $orderIdentifier)->first()
                : (clone $query)->where('order_id', trim((string) $orderIdentifier))->first();

            if ($found) {
                return $found;
            }
        }

        if ($razorpayOrderId !== '' && Schema::hasColumn('orders', 'razorpay_order_id')) {
            return Order::where('razorpay_order_id', $razorpayOrderId)->first();
        }

        return null;
    }

    private function fetchCheckoutItems(int $userId, ?string $sessionId, bool $fromCart)
    {
        $query = $fromCart
            ? Cart::with(['product', 'variant'])
            : BuyNow::with(['product', 'variant']);

        $query->where(function ($q) use ($userId, $sessionId) {
            $q->where('user_id', $userId);
            if ($sessionId) {
                $q->orWhere('session_id', $sessionId);
            }
        });

        return $query->orderBy('id', 'desc')
            ->get()
            ->filter(fn ($item) => $item->product !== null)
            ->values();
    }

    private function resolveDeliveryAddress(Request $request, $items, int $userId): ?Address
    {
        $addressId = $request->input('address_id')
            ?? $items->first()?->address_id
            ?? Address::where('user_id', $userId)->orderByDesc('is_default')->latest()->value('id');

        if (!$addressId) {
            return null;
        }

        return Address::where('id', $addressId)->where('user_id', $userId)->first()
            ?: Address::find($addressId);
    }

    private function getAvailableStock(int $productId, ?int $variantId): int
    {
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            return $variant ? (int) $variant->quantity : 0;
        }

        $product = Product::find($productId);
        return $product ? (int) $product->quantity : 0;
    }

    private function getItemUnitPrice($item): float
    {
        if ($item->variant) {
            $vSelling = (float) ($item->variant->selling_price ?? 0);
            $vPrice = (float) ($item->variant->price ?? 0);
            if ($vSelling > 0) return $vSelling;
            if ($vPrice > 0) return $vPrice;
        }

        $pSelling = (float) ($item->product->selling_price ?? 0);
        $pPrice = (float) ($item->product->price ?? 0);

        return $pSelling > 0 ? $pSelling : ($pPrice > 0 ? $pPrice : 0.0);
    }

    private function calculateCouponDiscount(Coupon $coupon, float $subtotal, ?int $userId = null): float
    {
        if ((int) $coupon->status !== 1) {
            return 0.0;
        }

        $today = now()->toDateString();
        $start = $coupon->start_date ? Carbon::parse($coupon->start_date)->toDateString() : null;
        $end = $coupon->end_date ? Carbon::parse($coupon->end_date)->toDateString() : null;

        if (($start && $today < $start) || ($end && $today > $end)) {
            return 0.0;
        }

        if ($coupon->hasReachedUserLimit($userId)) {
            return 0.0;
        }

        if (!empty($coupon->minimum_amount) && $subtotal < (float) $coupon->minimum_amount) {
            return 0.0;
        }

        if ($coupon->type === 'percent') {
            $discount = ($subtotal * (float) $coupon->value) / 100;
            if (!empty($coupon->maximum_discount) && $discount > (float) $coupon->maximum_discount) {
                $discount = (float) $coupon->maximum_discount;
            }
            return round($discount, 2);
        }

        return round(min((float) $coupon->value, $subtotal), 2);
    }

    private function calculateShippingCharge(float $subtotal): float
    {
        $setting = ShippingSetting::where('status', 1)->first();
        if (!$setting) {
            return 0.0;
        }

        return $subtotal >= (float) $setting->free_shipping_amount
            ? 0.0
            : (float) $setting->shipping_charge;
    }

    private function deductItemStock(int $productId, ?int $variantId, int $qty): void
    {
        if ($variantId) {
            ProductVariant::where('id', $variantId)->decrement('quantity', $qty);
        } else {
            Product::where('id', $productId)->decrement('quantity', $qty);
        }
    }

    private function clearPurchasedItems(Order $order, ?string $sessionId, ?string $source = null): void
    {
        $productIds = $order->items->pluck('product_id')->filter()->all();
        if (empty($productIds)) {
            return;
        }

        $effectiveSource = $source ?: $order->order_source;

        if ($effectiveSource === 'cart') {
            Cart::where(function ($q) use ($order, $sessionId) {
                $q->where('user_id', $order->user_id);
                if ($sessionId) {
                    $q->orWhere('session_id', $sessionId);
                }
            })->whereIn('product_id', $productIds)->delete();
        } elseif ($effectiveSource === 'buy_now') {
            BuyNow::where(function ($q) use ($order, $sessionId) {
                $q->where('user_id', $order->user_id);
                if ($sessionId) {
                    $q->orWhere('session_id', $sessionId);
                }
            })->whereIn('product_id', $productIds)->delete();
        }
    }

    private function filterColumns(string $table, array $data): array
    {
        if ($table === 'orders') {
            $this->orderColumns ??= Schema::getColumnListing('orders');
            $columns = $this->orderColumns;
        } else {
            $this->orderPaymentColumns ??= Schema::getColumnListing('order_payments');
            $columns = $this->orderPaymentColumns;
        }

        return array_intersect_key($data, array_flip($columns));
    }
}
