<?php

namespace FintechSystems\Payfast\Events;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubscriptionPaymentFailed
{
    use Dispatchable;
    use SerializesModels;

    /**
     * The billable entity.
     *
     * @var Model
     */
    public $billable;

    /**
     * The webhook payload.
     *
     * @var array
     */
    public $payload;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Model $billable, array $payload)
    {
        $this->billable = $billable;
        $this->payload = $payload;
    }
}
