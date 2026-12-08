<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New User Registration</title>
</head>

<body style="margin:0;padding:0;background-color:#F3F6FA;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#1E293B;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F3F6FA;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:600px;background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;box-shadow:0 4px 18px rgba(15,23,42,0.06);">
                    <!-- Header -->
                    <tr>
                        <td
                            style="background-color:#EDF5FC;background-image:linear-gradient(120deg,#FFFBF5 0%,#ECF5FD 55%,#E3F0FC 100%);padding:22px 28px;border-bottom:1px solid #E0ECF8;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle;">
                                        <img src="{{ asset('backend/assets/images/KidseDental_Logo.png') }}"
                                            alt="Kids-e-Dental" style="height:46px;width:auto;max-width:100%;display:block;">
                                    </td>
                                    <td align="right" style="vertical-align:middle;">
                                        <span
                                            style="display:inline-block;background-color:#D8E9FA;color:#1E4E8C;font-size:11px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;padding:7px 16px;border-radius:999px;white-space:nowrap;">
                                            NEW REGISTRATION
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px 30px 28px;background-color:#FFFFFF;">
                            <!-- Greeting -->
                            <div style="text-align:center;">
                                <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
                                    Hi, <span style="color:#1E9CE6;">Admin.</span>
                                </h1>
                                <p style="margin:10px 0 0;font-size:15px;line-height:1.5;color:#334155;">
                                    A new customer has registered on the website.
                                </p>
                            </div>

                            <!-- Soft Divider -->
                            <div
                                style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);">
                            </div>

                            <!-- User Details Card -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);">
                                <tr>
                                    <td
                                        style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="vertical-align:middle;padding-right:10px;">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg" style="display:block;">
                                                        <circle cx="12" cy="8" r="4" fill="#1E73BE" />
                                                        <path d="M4 20C4 16.6863 7.58172 14 12 14C16.4183 14 20 16.6863 20 20"
                                                            fill="#1E73BE" />
                                                    </svg>
                                                </td>
                                                <td
                                                    style="vertical-align:middle;font-size:17px;font-weight:700;color:#0F1E36;">
                                                    User Details
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:14px;color:#475569;">
                                            <tr>
                                                <td style="padding:9px 0;width:40%;border-bottom:1px solid #F1F5F9;">
                                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="vertical-align:middle;padding-right:10px;">
                                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg"
                                                                    style="display:block;">
                                                                    <circle cx="12" cy="8" r="4" fill="#64748B" />
                                                                    <path
                                                                        d="M5 20C5 16.8 8.13401 14.5 12 14.5C15.866 14.5 19 16.8 19 20"
                                                                        fill="#64748B" />
                                                                </svg>
                                                            </td>
                                                            <td style="vertical-align:middle;color:#64748B;">Name</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td
                                                    style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                                                    {{ $user->name }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="padding:9px 0;vertical-align:middle;border-bottom:1px solid #F1F5F9;">
                                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="vertical-align:middle;padding-right:10px;">
                                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg"
                                                                    style="display:block;">
                                                                    <rect x="3" y="5" width="18" height="14" rx="2"
                                                                        fill="#64748B" />
                                                                    <path d="M4 7L12 13L20 7" stroke="#FFFFFF"
                                                                        stroke-width="1.8" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </td>
                                                            <td style="vertical-align:middle;color:#64748B;">Email</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td
                                                    style="padding:9px 0;text-align:right;font-weight:700;border-bottom:1px solid #F1F5F9;">
                                                    <a href="mailto:{{ $user->email }}"
                                                        style="color:#1D72D8;text-decoration:none;">{{ $user->email }}</a>
                                                </td>
                                            </tr>

                                            @if ($user->phone)
                                                <tr>
                                                    <td style="padding:9px 0;border-bottom:1px solid #F1F5F9;">
                                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                                            <tr>
                                                                <td style="vertical-align:middle;padding-right:10px;">
                                                                    <svg width="16" height="16" viewBox="0 0 24 24"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg"
                                                                        style="display:block;">
                                                                        <path
                                                                            d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.69 14.9 16.08 14.82 16.43 14.93C17.55 15.3 18.75 15.5 20 15.5C20.55 15.5 21 15.95 21 16.5V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z"
                                                                            fill="#64748B" />
                                                                    </svg>
                                                                </td>
                                                                <td style="vertical-align:middle;color:#64748B;">Phone
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td
                                                        style="padding:9px 0;text-align:right;font-weight:700;color:#111827;border-bottom:1px solid #F1F5F9;">
                                                        {{ $user->phone }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <td style="padding:9px 0;">
                                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="vertical-align:middle;padding-right:10px;">
                                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg"
                                                                    style="display:block;">
                                                                    <rect x="3" y="5" width="18" height="16" rx="2"
                                                                        stroke="#64748B" stroke-width="1.8" />
                                                                    <path d="M3 10H21" stroke="#64748B"
                                                                        stroke-width="1.8" />
                                                                    <path d="M8 3V6M16 3V6" stroke="#64748B"
                                                                        stroke-width="1.8" stroke-linecap="round" />
                                                                </svg>
                                                            </td>
                                                            <td style="vertical-align:middle;color:#64748B;">Registered
                                                                At</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td
                                                    style="padding:9px 0;text-align:right;font-weight:700;color:#111827;">
                                                    {{ $user->created_at?->format('d M Y, h:i A') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="background-color:#ECF5FD;background-image:linear-gradient(180deg,#F5FAFF 0%,#E8F3FC 100%);padding:22px 24px 18px;text-align:center;border-top:1px solid #DFECF9;border-bottom:6px solid #1E9CE6;">
                            <p
                                style="margin:0 0 4px;font-size:17px;font-weight:700;font-style:italic;color:#11467B;">
                                Thank you for choosing Kids-e-dental!
                            </p>
                            <div
                                style="width:120px;height:3px;margin:0 auto 12px;background-color:#F59E0B;border-radius:999px;">
                            </div>
                            <p style="margin:0;font-size:12px;color:#64748B;">
                                &copy; {{ date('Y') }} Kids-e-dental. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
