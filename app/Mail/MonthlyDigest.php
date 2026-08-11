<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyDigest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public int $portfolioViews,
        public int $pendingUpdates,
        public ?string $portfolioUrl,
    ) {}

    public function build()
    {
        return $this->subject('Your NasHub Monthly Digest')
            ->markdown('emails.monthly-digest');
    }
}
