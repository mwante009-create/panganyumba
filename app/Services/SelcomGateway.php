<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SelcomGateway
{
    public function configured(): bool
    {
        $config = config('services.selcom');

        return collect(['base_url', 'api_key', 'api_secret', 'vendor', 'pin', 'callback_token'])
            ->every(fn (string $key) => filled($config[$key] ?? null));
    }

    public function pushWallet(string $transactionId, string $utilityReference, int $amount, string $phone): array
    {
        $config = config('services.selcom');
        foreach (['base_url', 'api_key', 'api_secret', 'vendor', 'pin'] as $key) {
            if (blank($config[$key] ?? null)) {
                throw new RuntimeException('Selcom haijawekewa credentials zote zinazohitajika.');
            }
        }

        $payload = [
            'vendor' => $config['vendor'],
            'pin' => $config['pin'],
            'transid' => $transactionId,
            'utilityref' => $utilityReference,
            'amount' => (string) $amount,
            'msisdn' => preg_replace('/^\+/', '', $phone),
        ];
        $fields = implode(',', array_keys($payload));
        $timestamp = now()->toIso8601String();
        $signingString = 'timestamp='.$timestamp;
        foreach ($payload as $key => $value) {
            $signingString .= '&'.$key.'='.$value;
        }
        $digest = base64_encode(hash_hmac('sha256', $signingString, $config['api_secret'], true));

        $response = Http::baseUrl(rtrim($config['base_url'], '/'))
            ->acceptJson()
            ->asJson()
            ->timeout(25)
            ->withHeaders([
                'Authorization' => 'SELCOM '.base64_encode($config['api_key']),
                'Digest-Method' => 'HS256',
                'Digest' => $digest,
                'Timestamp' => $timestamp,
                'Signed-Fields' => $fields,
            ])
            ->post('/v1/wallet/pushussd', $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Selcom imeshindwa kuanzisha ombi la malipo.');
        }

        $result = $response->json();
        if (! is_array($result) || blank($result['resultcode'] ?? null)) {
            throw new RuntimeException('Jibu la Selcom halijatambulika.');
        }

        return $result;
    }

    public function validCallbackToken(?string $token): bool
    {
        $expected = (string) config('services.selcom.callback_token');

        return $expected !== '' && is_string($token) && hash_equals($expected, $token);
    }
}
