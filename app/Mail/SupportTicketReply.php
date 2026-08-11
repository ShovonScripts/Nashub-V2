<?php

namespace App\Mail;

use App\Models\SupportToken;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportTicketReply extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public SupportToken $token) {}

    public function build()
    {
        return $this->subject('New Reply on Ticket ' . $this->token->token_number . ' - NasHub')
            ->markdown('emails.support-ticket-reply');
    }
}
