<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SmsService
 *
 * Sends SMS via any HTTP gateway.
 * Supports two built-in providers used widely in Tanzania:
 *
 *   1. Generic HTTP gateway  — set SMS_PROVIDER=generic (default)
 *      POST {endpoint} with JSON body {to, message, from}
 *      Bearer token auth via SMS_TOKEN
 *
 *   2. Beem Africa           — set SMS_PROVIDER=beem
 *      Uses Beem Africa API (beem.africa) popular in Tanzania
 *      Requires SMS_API_KEY and SMS_SECRET_KEY from Beem dashboard
 *
 *   3. AfricasTalking        — set SMS_PROVIDER=africastalking
 *      Uses AfricasTalking sandbox/production
 *      Requires SMS_API_KEY and SMS_USERNAME from AT dashboard
 *
 * When SMS_ENDPOINT / SMS_API_KEY is not configured, messages are
 * written to the application log instead of failing silently —
 * this makes development/testing easy without a real gateway.
 *
 * .env example (Beem Africa):
 *   SMS_PROVIDER=beem
 *   SMS_API_KEY=your-beem-api-key
 *   SMS_SECRET_KEY=your-beem-secret-key
 *   SMS_FROM=PangaNyumba
 *
 * .env example (AfricasTalking):
 *   SMS_PROVIDER=africastalking
 *   SMS_API_KEY=your-at-api-key
 *   SMS_USERNAME=your-at-username    (use 'sandbox' for testing)
 *   SMS_FROM=PangaNyumba
 *
 * .env example (Generic):
 *   SMS_PROVIDER=generic
 *   SMS_ENDPOINT=https://your-gateway.com/api/send
 *   SMS_TOKEN=your-bearer-token
 *   SMS_FROM=PangaNyumba
 */
class SmsService
{
    /**
     * Send an SMS message to the given phone number.
     *
     * @param  string  $phone    E.164 number, e.g. +255712345678
     * @param  string  $message  Plain-text message (keep under 160 chars for 1 credit)
     * @return bool              true on success, false on failure or unconfigured
     */
    public function send(string $phone, string $message): bool
    {
        $provider = strtolower(config('services.sms.provider', 'generic'));

        return match ($provider) {
            'beem'           => $this->sendViaBeem($phone, $message),
            'africastalking' => $this->sendViaAfricasTalking($phone, $message),
            default          => $this->sendViaGeneric($phone, $message),
        };
    }

    // ─────────────────────────────────────────────────────────────
    //  Provider: Beem Africa (beem.africa)
    //  Docs: https://beem.africa/documentation
    // ─────────────────────────────────────────────────────────────

    private function sendViaBeem(string $phone, string $message): bool
    {
        $apiKey    = config('services.sms.api_key');
        $secretKey = config('services.sms.secret_key');

        if (! $apiKey || ! $secretKey) {
            $this->logNotConfigured('Beem', $phone, $message);
            return false;
        }

        // Beem expects the recipient as an array of objects
        $payload = [
            'source_addr' => config('services.sms.from', 'PangaNyumba'),
            'encoding'    => 0,
            'message'     => $message,
            'recipients'  => [
                ['recipient_id' => 1, 'dest_addr' => $this->toE164($phone)],
            ],
        ];

        try {
            $response = Http::withBasicAuth($apiKey, $secretKey)
                ->acceptJson()
                ->timeout(15)
                ->post('https://apisms.beem.africa/v1/send', $payload);

            if ($response->successful()) {
                $data = $response->json();
                // Beem returns {"code":100,...} for success
                if (isset($data['code']) && $data['code'] === 100) {
                    Log::info('SMS sent via Beem.', ['phone' => $phone]);
                    return true;
                }
                Log::warning('Beem SMS: non-success code.', [
                    'phone' => $phone, 'response' => $data,
                ]);
                return false;
            }

            Log::warning('Beem SMS HTTP error.', [
                'phone' => $phone, 'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Beem SMS exception.', ['phone' => $phone, 'error' => $e->getMessage()]);
        }

        return false;
    }

    // ─────────────────────────────────────────────────────────────
    //  Provider: AfricasTalking
    //  Docs: https://developers.africastalking.com/docs/sms/sending
    // ─────────────────────────────────────────────────────────────

    private function sendViaAfricasTalking(string $phone, string $message): bool
    {
        $apiKey   = config('services.sms.api_key');
        $username = config('services.sms.username', 'sandbox');

        if (! $apiKey) {
            $this->logNotConfigured('AfricasTalking', $phone, $message);
            return false;
        }

        try {
            $response = Http::withHeaders([
                'apiKey' => $apiKey,
                'Accept' => 'application/json',
            ])
                ->asForm()
                ->timeout(15)
                ->post("https://api.africastalking.com/version1/messaging", [
                    'username' => $username,
                    'to'       => $this->toE164($phone),
                    'message'  => $message,
                    'from'     => config('services.sms.from', 'PangaNyumba'),
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $recipients = $data['SMSMessageData']['Recipients'] ?? [];
                foreach ($recipients as $r) {
                    if ($r['statusCode'] === 101) {
                        Log::info('SMS sent via AfricasTalking.', ['phone' => $phone]);
                        return true;
                    }
                }
                Log::warning('AfricasTalking SMS not delivered.', [
                    'phone' => $phone, 'response' => $data,
                ]);
                return false;
            }

            Log::warning('AfricasTalking SMS HTTP error.', [
                'phone' => $phone, 'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AfricasTalking SMS exception.', [
                'phone' => $phone, 'error' => $e->getMessage(),
            ]);
        }

        return false;
    }

    // ─────────────────────────────────────────────────────────────
    //  Provider: Generic HTTP gateway
    // ─────────────────────────────────────────────────────────────

    private function sendViaGeneric(string $phone, string $message): bool
    {
        $endpoint = config('services.sms.endpoint');

        if (! $endpoint) {
            $this->logNotConfigured('Generic', $phone, $message);
            return false;
        }

        try {
            $request = Http::acceptJson()->timeout(10);

            if ($token = config('services.sms.token')) {
                $request = $request->withToken($token);
            }

            $response = $request->post($endpoint, [
                'to'      => $this->toE164($phone),
                'message' => $message,
                'from'    => config('services.sms.from', 'PangaNyumba'),
            ]);

            if ($response->successful()) {
                Log::info('SMS sent via generic gateway.', ['phone' => $phone]);
                return true;
            }

            Log::warning('Generic SMS gateway rejected message.', [
                'phone' => $phone, 'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Generic SMS delivery failed.', [
                'phone' => $phone, 'error' => $e->getMessage(),
            ]);
        }

        return false;
    }

    // ─────────────────────────────────────────────────────────────
    //  Helpers
    // ─────────────────────────────────────────────────────────────

    /**
     * When SMS is not configured, log the intended message at INFO level
     * so developers can see it during testing without a real gateway.
     */
    private function logNotConfigured(string $provider, string $phone, string $message): void
    {
        Log::info("SMS [{$provider}] not configured — message logged for development.", [
            'to'      => $phone,
            'message' => $message,
        ]);
    }

    /**
     * Ensure phone is in E.164 format (+255XXXXXXXXX).
     * Handles Tanzanian numbers starting with 0 or +255.
     */
    private function toE164(string $phone): string
    {
        $phone = preg_replace('/\s+/', '', trim($phone));

        if (str_starts_with($phone, '0') && strlen($phone) === 10) {
            return '+255' . substr($phone, 1);
        }

        return $phone;
    }
}
