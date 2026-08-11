<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

class VerifyEmail extends BaseVerifyEmail
{
    public function __construct(
        public string $otp
    ) {}

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(Lang::get('Verify Email Address'))
            ->line(Lang::get('Please click the button below to verify your email address.'))
            ->action(Lang::get('Verify Email Address'), $url)
            ->line(Lang::get('Or enter this OTP code on the verification page:'))
            ->line("**{$this->otp}**")
            ->line(Lang::get('This OTP will expire in 15 minutes.'))
            ->line(Lang::get('If you did not create an account, no further action is required.'));
    }
}
