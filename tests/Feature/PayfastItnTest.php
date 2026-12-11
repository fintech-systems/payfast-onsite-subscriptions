<?php

use FintechSystems\Payfast\PayfastItn;
use FintechSystems\Payfast\Receipt;
use FintechSystems\Payfast\Subscription;
use Illuminate\Support\Facades\Http;
use Tests\Feature\FeatureTestCase;

uses(FeatureTestCase::class);

beforeEach(function () {
    config([
        'payfast.test_mode' => false,
        'payfast.merchant_id' => '10000100',
        'payfast.passphrase' => 'jt7NOE43FZPn',
        'payfast.itn_trusted_ips' => ['127.0.0.1', '::1'],
    ]);
});

it('rejects a forged Payfast notification', function () {
    $before = Receipt::count();

    $this->post('/payfast/notify', [
        'payment_status' => 'COMPLETE',
        'amount_gross' => '1.00',
        'm_payment_id' => 'forged-1',
        'pf_payment_id' => '1',
        'item_name' => 'Invoice',
        'amount_fee' => '0.00',
        'amount_net' => '1.00',
    ])->assertStatus(400);

    expect(Receipt::count())->toBe($before);
});

it('records a Payfast notification that Payfast confirms', function () {
    Http::fake([
        (new PayfastItn())->validateUrl() => Http::response('VALID', 200),
    ]);

    $this->post('/payfast/notify', signedItn())
        ->assertOk();

    expect(Receipt::count())->toBe(1);
});

it('rejects a signed Payfast notification that Payfast does not confirm', function () {
    Http::fake([
        (new PayfastItn())->validateUrl() => Http::response('INVALID', 200),
    ]);

    $this->post('/payfast/notify', signedItn())
        ->assertStatus(400);

    expect(Receipt::count())->toBe(0);
});

it('rejects a signed Payfast notification from an unknown source', function () {
    config(['payfast.itn_trusted_ips' => []]);

    Http::fake([
        (new PayfastItn())->validateUrl() => Http::response('VALID', 200),
    ]);

    $this->post('/payfast/notify', signedItn())
        ->assertStatus(400);

    Http::assertNothingSent();
    expect(Receipt::count())->toBe(0);
});

it('rejects a forged subscription notification', function () {
    $before = Subscription::count();

    $this->post('/payfast/notify', [
        'payment_status' => 'COMPLETE',
        'token' => 'forged-token',
        'amount_gross' => '1.00',
        'merchant_id' => '10000100',
    ])->assertStatus(400);

    expect(Subscription::count())->toBe($before);
});

function signedItn(): array
{
    $payload = [
        'm_payment_id' => 'once-1',
        'pf_payment_id' => '1001',
        'payment_status' => 'COMPLETE',
        'item_name' => 'Once off',
        'item_description' => 'Once off',
        'amount_gross' => '10.00',
        'amount_fee' => '-1.00',
        'amount_net' => '9.00',
        'custom_str1' => 'App\\Models\\User',
        'custom_int1' => '1',
        'merchant_id' => (string) config('payfast.merchant_id'),
    ];

    $payload['signature'] = (new PayfastItn())->sign(
        $payload,
        (string) config('payfast.passphrase')
    );

    return $payload;
}
