<?php

namespace App\Mail;

use App\Models\UpdateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UpdateRequestInProgress extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public UpdateRequest $updateRequest) {}

    public function build()
    {
        return $this->subject('Your Update Request Is Being Processed')
            ->markdown('emails.update-request-in-progress');
    }
}
