<?php

namespace FintechSystems\Payfast\Events;

use FintechSystems\Payfast\Subscription;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubscriptionUpdated
{
    use Dispatchable;
    use SerializesModels;

    /**
     * The subscription instance.
     */
    public Subscription $subscription;

    /**
     * The webhook payload.
     */
    public array $payload;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Subscription $subscription, array $payload)
    {
        $this->subscription = $subscription;
        $this->payload = $payload;
    }
}
