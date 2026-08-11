<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactReply extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactSubmission $submission,
        public string $replyMessage,
        public ?string $adminName = null,
    ) {}

    public function build()
    {
        return $this->subject("Re: {$this->submission->subject}")
            ->html($this->replyMessage);
    }
}
