<?php

uses(FeatureTestCase::class);
use FintechSystems\Payfast\Facades\Payfast;
use Tests\Feature\FeatureTestCase;

test('laravel dependency injection works', function () {
    $result = Payfast::di();

    expect($result)->toBeTrue();
});
