<?php

use FintechSystems\Payfast\PayfastItn;

it('builds the Payfast ITN signature from the posted field order and passphrase', function () {
    $payload = [
        'merchant_id' => '10000100',
        'merchant_key' => '46f0cd694581a',
        'amount' => '100.00',
        'item_name' => 'Test Item',
    ];

    $signature = (new PayfastItn())->sign($payload, 'jt7NOE43FZPn');

    expect($signature)->toBe('711830950e3c917da00a3193efecdfb8');
});
