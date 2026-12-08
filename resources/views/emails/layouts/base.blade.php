<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kids-e-Dental')</title>
</head>

<body style="margin:0;padding:0;background-color:#F3F6FA;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#1E293B;-webkit-font-smoothing:antialiased;">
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
                                        <a href="{{ url('/') }}" target="_blank" style="text-decoration:none;display:inline-block;">
                                            <img src="{{ asset('backend/assets/images/KidseDental_Logo.png') }}"
                                                alt="Kids-e-Dental" style="height:46px;width:auto;max-width:100%;display:block;border:0;">
                                        </a>
                                    </td>
                                    <td align="right" style="vertical-align:middle;">
                                        <span
                                            style="display:inline-block;background-color:@yield('badge_bg', '#D8E9FA');color:@yield('badge_color', '#1E4E8C');font-size:11px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;padding:7px 16px;border-radius:999px;white-space:nowrap;">
                                            @yield('badge', 'NOTIFICATION')
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px 30px 28px;background-color:#FFFFFF;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="background-color:#ECF5FD;background-image:linear-gradient(180deg,#F5FAFF 0%,#E8F3FC 100%);padding:22px 24px 18px;text-align:center;border-top:1px solid #DFECF9;border-bottom:6px solid #1E9CE6;">
                            <p style="margin:0 0 4px;font-size:17px;font-weight:700;font-style:italic;color:#11467B;">
                                Thank you for choosing Kids-e-dental!
                            </p>
                            <div style="width:120px;height:3px;margin:0 auto 12px;background-color:#F59E0B;border-radius:999px;"></div>
                            @hasSection('footer_subtext')
                                <p style="margin:0 0 6px;font-size:12.5px;color:#475569;">
                                    @yield('footer_subtext')
                                </p>
                            @endif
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
