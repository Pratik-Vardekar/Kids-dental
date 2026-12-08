@extends('emails.layouts.base')

@section('title', 'Thank You for Contacting Kids-e-Dental')
@section('badge', 'RECEIVED')
@section('badge_bg', '#DCFCE7')
@section('badge_color', '#166534')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Hi, <span style="color:#1E9CE6;">{{ explode(' ', trim($enquiry->full_name))[0] }}</span>!
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            Thank you for reaching out to us! We have received your enquiry and our team will get back to you shortly.
        </p>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Summary Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Your Enquiry Summary
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:35%;color:#64748B;border-bottom:1px solid #F1F5F9;">Name</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->full_name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Email</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#1D72D8;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->email }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;">Phone</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">
                            {{ $enquiry->contact_no }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @if (filled($enquiry->comment))
        <!-- Message Card -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
            style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-left:4px solid #1E9CE6;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:24px;">
            <tr>
                <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:16px;font-weight:700;color:#0F1E36;">
                    Your Message
                </td>
            </tr>
            <tr>
                <td style="padding:18px 20px;font-size:14px;line-height:1.7;color:#334155;">
                    {!! nl2br(e($enquiry->comment)) !!}
                </td>
            </tr>
        </table>
    @endif

    <div style="text-align:center;padding-top:4px;">
        <p style="margin:0 0 4px;font-size:14px;color:#64748B;">
            Need immediate assistance? Simply reply to this email.
        </p>
        <p style="margin:0;font-size:14px;font-weight:700;color:#0F1E36;">
            Warm regards, Team Kids-e-Dental
        </p>
    </div>
@endsection

@section('footer_subtext')
    <strong>Kids-e-Dental</strong> &bull; Premium Pediatric Dental Supplies &amp; Solutions
@endsection
