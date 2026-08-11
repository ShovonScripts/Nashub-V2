<?php

namespace App\Mail;

use App\Models\SupportToken;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportTicketStatusChanged extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public SupportToken $token,
        public string $oldStatus,
        public string $newStatus,
    ) {}

    public function build()
    {
        return $this->subject('Ticket ' . $this->token->token_number . ' Status Updated - NasHub')
            ->markdown('emails.support-ticket-status-changed');
    }
}
