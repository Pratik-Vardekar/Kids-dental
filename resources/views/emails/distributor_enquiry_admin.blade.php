@extends('emails.layouts.base')

@section('title', 'New Distributor Enquiry — #' . $enquiry->id)
@section('badge', 'DISTRIBUTOR ENQUIRY')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:26px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Hi, <span style="color:#1E9CE6;">Admin.</span>
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            A new &ldquo;Become a Distributor&rdquo; enquiry has been submitted through the website.
        </p>
        <div style="margin-top:14px;">
            <span style="display:inline-block;background-color:#EAF3FC;color:#1E4E8C;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid #D3E6FA;">
                Enquiry #{{ $enquiry->id }} &bull; {{ optional($enquiry->created_at)->format('d M Y, h:i A') }}
            </span>
        </div>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Company Details Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Distributor / Company Details
            </td>
        </tr>
        <tr>
            <td style="padding:10px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#475569;">
                    <tr>
                        <td style="padding:9px 0;width:38%;color:#64748B;border-bottom:1px solid #F1F5F9;">Company Name</td>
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
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Email Address</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;border-bottom:1px solid #F1F5F9;">
                            <a href="mailto:{{ $enquiry->email }}" style="color:#1D72D8;text-decoration:none;">{{ $enquiry->email }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Mobile Number</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;border-bottom:1px solid #F1F5F9;">
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $enquiry->mobile_no) }}" style="color:#111827;text-decoration:none;">
                                {{ $enquiry->mobile_no }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;border-bottom:1px solid #F1F5F9;">Country / City</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                            {{ $enquiry->country_city }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:9px 0;color:#64748B;">Submitted At</td>
                        <td style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">
                            {{ optional($enquiry->created_at)->format('l, d M Y - h:i A') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Message Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-left:4px solid #F59E0B;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:26px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:16px;font-weight:700;color:#0F1E36;">
                Message / Comments
            </td>
        </tr>
        <tr>
            <td style="padding:18px 20px;font-size:14px;line-height:1.7;color:#334155;">
                @if (filled($enquiry->message))
                    {!! nl2br(e($enquiry->message)) !!}
                @else
                    <em style="color:#94A3B8;">No additional message provided.</em>
                @endif
            </td>
        </tr>
    </table>

    <!-- CTA Buttons -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding-right:10px;">
                            <a href="mailto:{{ $enquiry->email }}?subject={{ urlencode('Regarding your Kids-e-Dental Distributor Enquiry') }}"
                                style="background-color:#1E9CE6;color:#FFFFFF;padding:12px 22px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-block;font-size:14px;">
                                Reply to {{ $enquiry->contact_person }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.distributor-enquiries.show', $enquiry->id) }}"
                                style="background-color:#EAF3FC;color:#1E4E8C;padding:12px 22px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-block;font-size:14px;border:1px solid #CBE0F7;">
                                View in Admin
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection

@section('footer_subtext')
    This email was sent automatically from <strong>Kids-e-Dental</strong> Admin Portal.
@endsection
