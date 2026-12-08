@extends('emails.layouts.base')

@section('title', 'Thank You for Your Distributor Enquiry — Kids-e-Dental')
@section('badge', 'RECEIVED')
@section('badge_bg', '#DCFCE7')
@section('badge_color', '#166534')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Hi, <span style="color:#1E9CE6;">{{ explode(' ', trim($enquiry->contact_person))[0] }}</span>!
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            Thank you for your interest in becoming an official distributor for <strong>Kids-e-Dental</strong>. We have received your application on behalf of <strong>{{ $enquiry->company_name }}</strong> and our partnership team will review it shortly.
        </p>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Submission Summary Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:24px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Your Submission Summary
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:40%;color:#64748B;border-bottom:1px solid #F1F5F9;">Company Name</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->company_name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Contact Person</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->contact_person }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Email</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#1D72D8;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->email }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Mobile No.</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->mobile_no }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;">Country / City</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">
                            {{ $enquiry->country_city }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#64748B;text-align:center;">
        If you need immediate assistance or have questions, feel free to reach out to us directly.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <a href="{{ url('/') }}" target="_blank"
                    style="background-color:#1E9CE6;color:#FFFFFF;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-block;font-size:14px;">
                    Visit Our Website
                </a>
            </td>
        </tr>
    </table>
@endsection

@section('footer_subtext')
    <strong>Kids-e-Dental</strong> &mdash; Leading Pediatric Dental Solutions
@endsection
