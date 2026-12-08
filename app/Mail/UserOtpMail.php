<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string|int $otp,
        public string $purpose = 'register'
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->purpose === 'login'
            ? 'Your Login OTP - Kids-e-dental'
            : 'Your Verification Code - Kids-e-dental';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user_otp',
        );
    }
}
