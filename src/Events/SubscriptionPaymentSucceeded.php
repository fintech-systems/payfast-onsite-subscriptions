<?php

namespace FintechSystems\Payfast\Events;

use FintechSystems\Payfast\Receipt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubscriptionPaymentSucceeded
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
     * The receipt instance.
     */
    public Receipt $receipt;

    /**
     * The webhook payload.
     */
    public array $payload;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Model $billable, Receipt $receipt, array $payload)
    {
        $this->billable = $billable;
        $this->receipt = $receipt;
        $this->payload = $payload;
    }

    /**
     * Indicates whether it is the customer’s first payment for this subscription.
     */
    public function isInitialPayment(): bool
    {
        return $this->payload['initial_payment'] === 1;
    }
}
