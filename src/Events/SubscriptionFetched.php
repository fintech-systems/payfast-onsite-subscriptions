<?php

namespace FintechSystems\Payfast\Events;

use FintechSystems\Payfast\Subscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubscriptionFetched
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
     * The subscription instance.
     *
     * @var Subscription
     */
    public $subscription;

    /**
     * The payload array.
     *
     * @var array
     */
    public $payload;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Model $billable, Subscription $subscription, array $payload)
    {
        $this->billable = $billable;
        $this->subscription = $subscription;
        $this->payload = $payload;
    }
}
