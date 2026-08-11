<?php

namespace App\Mail;

use App\Models\UpdateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UpdateRequestReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public UpdateRequest $updateRequest) {}

    public function build()
    {
        return $this->subject('Update Request Received - NasHub')
            ->markdown('emails.update-request-received');
    }
}
