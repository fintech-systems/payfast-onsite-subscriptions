<?php

namespace FintechSystems\Payfast\Concerns;

use FintechSystems\Payfast\Cashier;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait ManagesReceipts
{
    /**
     * Get all the receipts for the Billable model.
     */
    public function receipts(): MorphMany
    {
        return $this->morphMany(Cashier::$receiptModel, 'billable')->orderByDesc('created_at');
    }
}
