<?php

namespace App\Events;

use App\Models\UpdateRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UpdateRequestInProgress
{
    use Dispatchable, SerializesModels;

    public function __construct(public UpdateRequest $updateRequest) {}
}
