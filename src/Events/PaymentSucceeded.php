<?php

namespace FintechSystems\Payfast\Events;

use FintechSystems\Payfast\Receipt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentSucceeded
{
    use Dispatchable;
    use SerializesModels;

    /**
     * The billable entity.
     */
    public Model $billable;

    /**
     * The receipt instance.
     */
    public Receipt $receipt;

    /**
     * The webhook payload.
     */
    public array $payload;

    /**
     * Create a new event instance.
     */
    public function __construct(Receipt $receipt, array $payload)
    {
        $this->receipt = $receipt;
        $this->payload = $payload;
    }
}
