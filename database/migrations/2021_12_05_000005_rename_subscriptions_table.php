<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('subscriptions', 'payfast_token')) {
            throw new Exception('Cannot rename table: subscriptions table does not contain payfast_token column');
        }

        Schema::rename('subscriptions', 'payfast_subscriptions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('payfast_subscriptions', 'subscriptions');
    }
};
