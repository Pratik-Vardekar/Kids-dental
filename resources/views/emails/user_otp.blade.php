<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Verification Code</title>
</head>

<body style="margin:0;padding:0;background-color:#F3F5F8;font-family:Arial,Helvetica,sans-serif;color:#222222;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F3F5F8;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:560px;background-color:#FFFFFF;border:1px solid #EAECEF;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <!-- Header -->
                    <tr>
                        <td align="center"
                            style="background-color:#FDF6EE;background-image:linear-gradient(180deg,#FDF4EA 0%,#FFFBF6 100%);padding:26px 24px 22px;text-align:center;border-bottom:1px solid #F4ECE2;">
                            <img src="{{ asset('backend/assets/images/KidseDental_Logo.png') }}" alt="Kids-e-Dental"
                                style="height:52px;width:auto;max-width:100%;display:block;margin:0 auto;">
                            <div style="margin-top:12px;">
                                <span
                                    style="display:inline-block;background-color:#F58220;color:#FFFFFF;font-size:13px;font-weight:600;line-height:1.2;padding:7px 22px;border-radius:999px;letter-spacing:0.2px;">
                                    {{ ($purpose ?? 'register') === 'login' ? 'Login Verification' : 'Account Verification' }}
                                </span>
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px 28px 24px;background-color:#FFFFFF;">
                            <p style="margin:0 0 16px;font-size:17px;line-height:1.4;color:#222222;">
                                Hi <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#333333;">
                                @if (($purpose ?? 'register') === 'login')
                                    Please use the One-Time Password (OTP) below to log in to your Kids-e-dental
                                    account:
                                @else
                                    Thank you for registering with Kids-e-dental! To complete your registration and
                                    verify your account, please use the One-Time Password (OTP) below:
                                @endif
                            </p>

                            <!-- OTP Box -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:0 0 24px;background-color:#FFF6EA;border:1.5px dashed #F4A236;border-radius:10px;">
                                <tr>
                                    <td align="center" style="padding:20px 20px 16px;text-align:center;">
                                        <div
                                            style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1.6px;color:#555555;margin:0 0 10px;">
                                            Your One-Time Password
                                        </div>
                                        <div
                                            style="font-size:36px;font-weight:800;letter-spacing:10px;padding-left:10px;color:#F58220;line-height:1.15;margin:0 0 14px;">
                                            {{ $otp }}
                                        </div>
                                        <div
                                            style="border-top:1px solid #F2E2CE;padding-top:12px;font-size:13.5px;color:#555555;line-height:1.4;">
                                            <span style="display:inline-block;vertical-align:middle;margin-right:4px;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    style="vertical-align:middle;display:inline-block;">
                                                    <circle cx="12" cy="12" r="9.5" stroke="#555555" stroke-width="1.8" />
                                                    <path d="M12 7V12L15.5 14" stroke="#555555" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                            <span style="vertical-align:middle;">Valid for 10 minutes</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 22px;font-size:14px;line-height:1.6;color:#444444;">
                                If you did not request this code, please ignore this email or reach out to our support
                                team.
                            </p>

                            <!-- Security Note -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border-top:1px solid #EEEEEE;">
                                <tr>
                                    <td style="padding-top:18px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="vertical-align:middle;padding-right:10px;">
                                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg" style="display:block;">
                                                        <path
                                                            d="M12 2L4 5.5V11.2C4 16.3 7.4 20.9 12 22C16.6 20.9 20 16.3 20 11.2V5.5L12 2Z"
                                                            fill="#F58220" />
                                                        <rect x="8.5" y="10.5" width="7" height="5.5" rx="1"
                                                            fill="#FFFFFF" />
                                                        <path
                                                            d="M10 10.5V9C10 7.9 10.9 7 12 7C13.1 7 14 7.9 14 9V10.5"
                                                            stroke="#FFFFFF" stroke-width="1.5"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                </td>
                                                <td
                                                    style="vertical-align:middle;font-size:13.5px;line-height:1.5;color:#555555;">
                                                    For security reasons, never share this OTP with anyone.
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
                            style="background-color:#F7F8FA;padding:16px 24px;text-align:center;font-size:12px;color:#6B7280;border-top:1px solid #ECEEF2;">
                            &copy; {{ date('Y') }} Kids-e-dental. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
