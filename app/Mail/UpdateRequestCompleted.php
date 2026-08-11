<?php

namespace App\Mail;

use App\Models\UpdateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UpdateRequestCompleted extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public UpdateRequest $updateRequest) {}

    public function build()
    {
        return $this->subject('Your Update Request Has Been Completed')
            ->markdown('emails.update-request-completed');
    }
}
