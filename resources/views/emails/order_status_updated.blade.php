@extends('emails.layouts.base')

@section('title', 'Order Status Update — #' . $order->display_order_id)
@section('badge', 'ORDER STATUS')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Hi, <span style="color:#1E9CE6;">{{ $isAdmin ? 'Admin' : ($order->user->name ?? 'Customer') }}</span>.
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            @if ($isAdmin)
                The status for order <strong>#{{ $order->display_order_id }}</strong> has been updated to <strong>{{ $status }}</strong>.
            @else
                Your order <strong>#{{ $order->display_order_id }}</strong> status has been updated to <strong>{{ $status }}</strong>.
            @endif
        </p>
        <div style="margin-top:16px;">
            <span style="display:inline-block;background-color:#DCFCE7;color:#166534;padding:7px 16px;border-radius:999px;font-size:13px;font-weight:700;">
                &#10003; Status: {{ $status }}
            </span>
        </div>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Order Details Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Order Details
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:40%;color:#64748B;border-bottom:1px solid #F1F5F9;">Order No.</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            #{{ $order->display_order_id }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Date</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $order->created_at?->format('d M Y, h:i A') }}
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
                        <td style="padding:9px 0;color:#64748B;">Total Amount</td>
                        <td style="padding:9px 0;text-align:right;font-weight:800;color:#166534;">
                            &#8377;{{ number_format((float) $order->grand_total, 2) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @if (!$isAdmin)
        <p style="margin:0;font-size:13.5px;line-height:1.6;color:#64748B;text-align:center;">
            If you have any questions, just reply to this email. Thank you for shopping with Kids-e-Dental!
        </p>
    @endif
@endsection
