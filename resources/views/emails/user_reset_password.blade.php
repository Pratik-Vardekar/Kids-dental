@extends('emails.layouts.base')

@section('title', 'Reset Your Password - Kids-e-Dental')
@section('badge', 'PASSWORD RESET')

@section('content')
    <!-- Greeting -->
    <div style="text-align:center;">
        <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F1E36;line-height:1.25;">
            Hi, <span style="color:#1E9CE6;">{{ $user->name ?: 'Customer' }}</span>.
        </h1>
        <p style="margin:10px 0 0;font-size:15px;line-height:1.6;color:#334155;">
            You recently requested to reset the password for your <strong>Kids-e-Dental</strong> account associated with
            <a href="mailto:{{ $user->email }}" style="color:#1D72D8;text-decoration:none;font-weight:600;">{{ $user->email }}</a>.
        </p>
    </div>

    <!-- Soft Divider -->
    <div style="width:72%;height:2px;margin:20px auto 26px;background-color:#BCE0F9;background-image:linear-gradient(90deg,rgba(188,224,249,0) 0%,#6BBDF2 50%,rgba(188,224,249,0) 100%);"></div>

    <!-- Reset Action Card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(15,23,42,0.04);margin-bottom:22px;">
        <tr>
            <td style="background-color:#EAF3FC;padding:14px 20px;border-bottom:1px solid #DCEAF7;font-size:17px;font-weight:700;color:#0F1E36;">
                Reset Your Password
            </td>
        </tr>
        <tr>
            <td style="padding:24px 20px;text-align:center;">
                <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#334155;">
                    Click the button below to choose a new password:
                </p>
                <a href="{{ $resetUrl }}" target="_blank"
                    style="display:inline-block;background-color:#1E9CE6;color:#FFFFFF;font-size:15px;font-weight:700;letter-spacing:0.3px;padding:13px 34px;border-radius:8px;text-decoration:none;">
                    Reset Password
                </a>

                <div style="background-color:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:14px 16px;margin-top:24px;text-align:left;">
                    <p style="margin:0 0 6px;font-size:12.5px;color:#64748B;line-height:1.5;">
                        If the button above doesn't work, copy and paste this link into your web browser:
                    </p>
                    <p style="margin:0;font-size:12.5px;line-height:1.5;word-break:break-all;">
                        <a href="{{ $resetUrl }}" target="_blank" style="color:#1D72D8;text-decoration:underline;">
                            {{ $resetUrl }}
                        </a>
                    </p>
                </div>
            </td>
        </tr>
    </table>

    <!-- Security Notice -->
    <div style="background-color:#FFF7EB;border:1px solid #FDE2B8;border-left:4px solid #F59E0B;border-radius:8px;padding:14px 16px;margin-bottom:16px;">
        <p style="margin:0;font-size:13px;line-height:1.55;color:#92400E;">
            <strong>Didn't request this?</strong> If you didn't ask to reset your password, you can safely ignore this email. Your current password will remain unchanged and your account is secure.
        </p>
    </div>

    <p style="margin:0;font-size:12.5px;line-height:1.5;color:#64748B;text-align:center;">
        For security reasons, please do not forward or share this link with anyone.
    </p>
@endsection
