@extends('emails.layouts.base')

@section('title', 'Order Confirmed — #' . $order->display_order_id)
@section('badge', 'ORDER CONFIRMED')
@section('badge_bg', '#DCFCE7')
@section('badge_color', '#166534')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Thank you, <span style="color:#1E9CE6;">{{ $order->user->name ?? 'Customer' }}</span>!
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            Your order has been received successfully. We&rsquo;ll start packing your items shortly.
            @if (!empty($order->invoice_no))
                Your invoice <strong>{{ $order->display_invoice_no }}</strong> is attached.
            @else
                Your invoice PDF is attached.
            @endif
        </p>
        <div style="margin-top:16px;">
            <span style="display:inline-block;background-color:#DCFCE7;color:#166534;padding:7px 16px;border-radius:999px;font-size:13px;font-weight:700;">
                &#10003; Order #{{ $order->display_order_id }} Confirmed
            </span>
        </div>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Order Invoice Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Order Invoice
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:40%;color:#64748B;border-bottom:1px solid #F1F5F9;">Invoice No.</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $order->display_invoice_no ?: $order->display_order_id }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Date</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : '' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Billed to</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;border-bottom:1px solid #F1F5F9;">
                            <a href="mailto:{{ $order->user->email ?? '' }}" style="color:#1D72D8;text-decoration:none;">
                                {{ $order->user->email ?? '' }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Payment Method</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            @if (($order->payment_method ?? '') === 'razorpay')
                                Razorpay ({{ ucfirst($order->payment_status ?? 'pending') }})
                            @else
                                Cash on Delivery
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;">Order Status</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">
                            {{ ucfirst($order->order_status ?? 'pending') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Items & Totals Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Order Summary
            </td>
        </tr>
        <tr>
            <td style="padding:14px 20px;">
                @if ($order->items->isNotEmpty())
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:12px;font-size:14px;color:#475569;">
                        <thead>
                            <tr>
                                <th align="left" style="padding:8px 0;border-bottom:1px solid #DCEAF7;color:#64748B;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;">Product</th>
                                <th align="center" style="padding:8px 0;border-bottom:1px solid #DCEAF7;color:#64748B;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;">Qty</th>
                                <th align="right" style="padding:8px 0;border-bottom:1px solid #DCEAF7;color:#64748B;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #F1F5F9;color:#1E293B;">
                                        {{ $item->product->name ?? 'Product' }}
                                    </td>
                                    <td align="center" style="padding:10px 0;border-bottom:1px solid #F1F5F9;color:#475569;">
                                        {{ $item->quantity }}
                                    </td>
                                    <td align="right" style="padding:10px 0;border-bottom:1px solid #F1F5F9;font-weight:700;color:#111827;">
                                        &#8377;{{ number_format((float) $item->total, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:4px 0;color:#64748B;">Subtotal</td>
                        <td style="padding:4px 0;text-align:right;font-weight:600;color:#111827;">
                            &#8377;{{ number_format((float) ($orderSummary['items_subtotal'] ?? $order->subtotal), 2) }}
                        </td>
                    </tr>
                    @if ((float) ($orderSummary['discount_amount'] ?? $order->discount) > 0)
                        <tr>
                            <td style="padding:4px 0;color:#64748B;">Discount</td>
                            <td style="padding:4px 0;text-align:right;font-weight:600;color:#DC2626;">
                                -&#8377;{{ number_format((float) ($orderSummary['discount_amount'] ?? $order->discount), 2) }}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:4px 0;color:#64748B;">Shipping</td>
                        <td style="padding:4px 0;text-align:right;font-weight:600;color:#111827;">
                            &#8377;{{ number_format((float) ($orderSummary['shipping_charge'] ?? $order->shipping_charge), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0 10px;color:#64748B;border-bottom:1px solid #E2E8F0;">
                            {{ $orderSummary['gst_rate_label'] ?? 'GST (inclusive)' }}
                        </td>
                        <td style="padding:4px 0 10px;text-align:right;font-weight:600;color:#111827;border-bottom:1px solid #E2E8F0;">
                            &#8377;{{ number_format((float) ($orderSummary['gst_amount'] ?? 0), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0 2px;font-size:16px;font-weight:800;color:#0F1E36;">Grand Total</td>
                        <td style="padding:12px 0 2px;text-align:right;font-size:16px;font-weight:800;color:#166534;">
                            &#8377;{{ number_format((float) ($orderSummary['grand_total'] ?? $order->grand_total), 2) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @php $shipping = $order->shippingAddress ?? $order->addresses->where('type', 'shipping')->first(); @endphp
    @if ($shipping)
        <!-- Shipping Address Card -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
            style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
            <tr>
                <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                    Shipping Address
                </td>
            </tr>
            <tr>
                <td style="padding:16px 20px;font-size:14px;line-height:1.65;color:#334155;">
                    <strong style="color:#0F1E36;">{{ $shipping->name }}</strong><br>
                    @if (!empty($shipping->phone))
                        {{ $shipping->phone }}<br>
                    @endif
                    {{ $shipping->address }}
                    @if (!empty($shipping->landmark))
                        , {{ $shipping->landmark }}
                    @endif
                    <br>
                    {{ $shipping->city }}@if (!empty($shipping->state)), {{ $shipping->state }}@endif
                    @if (!empty($shipping->pincode)) &mdash; {{ $shipping->pincode }}@endif
                </td>
            </tr>
        </table>
    @endif

    <p style="margin:0;font-size:13.5px;line-height:1.6;color:#64748B;text-align:center;">
        If you have any questions, just reply to this email. Thank you for shopping with Kids-e-Dental!
    </p>
@endsection
