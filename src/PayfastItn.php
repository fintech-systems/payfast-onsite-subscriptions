<?php

namespace FintechSystems\Payfast;

use FintechSystems\Payfast\Exceptions\InvalidWebhookCallback;
use Illuminate\Support\Facades\Http;
use Throwable;

class PayfastItn
{
    /**
     * Fields after the signature are not covered by Payfast's hash.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function signedPayload(array $payload): array
    {
        $signed = [];

        foreach ($payload as $key => $value) {
            $signed[$key] = $value;

            if ($key === 'signature') {
                break;
            }
        }

        return $signed;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function assertAuthentic(array $payload, string $remoteIp): void
    {
        if (! $this->signatureValid($payload)) {
            throw new InvalidWebhookCallback('Signature mismatch');
        }

        if (! $this->merchantValid($payload)) {
            throw new InvalidWebhookCallback('Merchant mismatch');
        }

        if (! $this->sourceAllowed($remoteIp)) {
            throw new InvalidWebhookCallback('Source is not Payfast');
        }

        if (! $this->serverConfirmed($payload)) {
            throw new InvalidWebhookCallback('Payfast did not confirm this notification');
        }
    }

    /**
     * MD5 of the posted fields in the order received, with the passphrase appended.
     * This is Payfast's ITN signature, not the alphabetical API signature.
     *
     * @param  array<string, mixed>  $payload
     */
    public function sign(array $payload, ?string $passphrase): string
    {
        $string = $this->parameterString($payload);

        if ($passphrase !== null && $passphrase !== '') {
            $string .= '&passphrase='.urlencode(trim($passphrase));
        }

        return md5($string);
    }

    public function validateUrl(): string
    {
        $host = $this->sandbox() ? 'sandbox.payfast.co.za' : 'www.payfast.co.za';

        return "https://{$host}/eng/query/validate";
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function signatureValid(array $payload): bool
    {
        $provided = $payload['signature'] ?? null;

        if (! is_string($provided) || strlen($provided) !== 32 || ! ctype_xdigit($provided)) {
            return false;
        }

        $expected = $this->sign($payload, $this->passphrase());

        return hash_equals($expected, strtolower($provided));
    }

    public function sourceAllowed(string $remoteIp): bool
    {
        if ($remoteIp === '') {
            return false;
        }

        $trusted = config('payfast.itn_trusted_ips', []);

        if (is_array($trusted) && in_array($remoteIp, $trusted, true)) {
            return true;
        }

        return in_array($remoteIp, $this->payfastIps(), true);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function parameterString(array $payload): string
    {
        $pairs = [];

        foreach ($payload as $key => $value) {
            if ($key === 'signature') {
                break;
            }

            $pairs[] = $key.'='.urlencode($this->stringValue($value));
        }

        return implode('&', $pairs);
    }

    private function stringValue(mixed $value): string
    {
        if (is_array($value) || is_object($value)) {
            throw new InvalidWebhookCallback('Unexpected notification value');
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if ($value === null) {
            return '';
        }

        return (string) $value;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function merchantValid(array $payload): bool
    {
        $expected = $this->merchantId();
        $given = isset($payload['merchant_id']) ? (string) $payload['merchant_id'] : '';

        if ($expected === '' || $given === '') {
            return false;
        }

        return hash_equals($expected, $given);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function serverConfirmed(array $payload): bool
    {
        try {
            $response = Http::withOptions([
                'verify' => true,
            ])
                ->timeout(15)
                ->withBody($this->parameterString($payload), 'application/x-www-form-urlencoded')
                ->post($this->validateUrl());
        } catch (Throwable $e) {
            return false;
        }

        return trim($response->body()) === 'VALID';
    }

    /**
     * @return list<string>
     */
    private function payfastIps(): array
    {
        $ips = [];

        foreach ([
            'www.payfast.co.za',
            'sandbox.payfast.co.za',
            'w1w.payfast.co.za',
            'w2w.payfast.co.za',
        ] as $host) {
            $resolved = gethostbynamel($host);

            if (is_array($resolved)) {
                $ips = array_merge($ips, $resolved);
            }
        }

        return array_values(array_unique($ips));
    }

    private function sandbox(): bool
    {
        $mode = config('payfast.test_mode');

        return $mode === true || $mode === 1 || $mode === '1' || $mode === 'true';
    }

    private function merchantId(): string
    {
        $id = $this->sandbox()
            ? config('payfast.merchant_id_test')
            : config('payfast.merchant_id');

        return is_scalar($id) ? (string) $id : '';
    }

    private function passphrase(): ?string
    {
        $passphrase = $this->sandbox()
            ? config('payfast.passphrase_test')
            : config('payfast.passphrase');

        if (! is_string($passphrase) || $passphrase === '') {
            return null;
        }

        return $passphrase;
    }
}
