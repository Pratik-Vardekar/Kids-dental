@extends('emails.layouts.base')

@section('title', 'Welcome to Kids-e-Dental')
@section('badge', 'WELCOME ABOARD')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Welcome, <span style="color:#1E9CE6;">{{ $user->name }}</span>!
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            Thank you for registering with Kids-e-Dental. Your account is ready — you can shop our pediatric dental products anytime.
        </p>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Account Details Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:24px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Account Details
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:40%;color:#64748B;border-bottom:1px solid #F1F5F9;">Name</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $user->name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;{{ $user->phone ? 'border-bottom:1px solid #F1F5F9;' : '' }}">Email</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;{{ $user->phone ? 'border-bottom:1px solid #F1F5F9;' : '' }}">
                            <a href="mailto:{{ $user->email }}" style="color:#1D72D8;text-decoration:none;">{{ $user->email }}</a>
                        </td>
                    </tr>
                    @if ($user->phone)
                        <tr>
                            <td style="padding:9px 0;color:#64748B;">Phone</td>
                            <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">{{ $user->phone }}</td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#475569;text-align:center;">
        Add your billing and shipping addresses from your profile to speed up checkout.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <a href="{{ url('/') }}" target="_blank"
                    style="display:inline-block;background-color:#1E9CE6;color:#FFFFFF;font-size:14px;font-weight:700;padding:12px 28px;border-radius:8px;text-decoration:none;">
                    Start Shopping
                </a>
            </td>
        </tr>
    </table>
@endsection
