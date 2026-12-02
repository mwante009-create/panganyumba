<?php

namespace Tests\Feature;

use App\Services\SelcomGateway;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SelcomGatewayTest extends TestCase
{
    public function test_wallet_push_uses_selcom_hmac_headers_and_international_phone(): void
    {
        config([
            'services.selcom.base_url' => 'https://sandbox.selcom.example',
            'services.selcom.api_key' => 'test-api-key',
            'services.selcom.api_secret' => 'test-api-secret',
            'services.selcom.vendor' => 'test-vendor',
            'services.selcom.pin' => '123456',
        ]);
        Http::fake([
            'https://sandbox.selcom.example/v1/wallet/pushussd' => Http::response([
                'transid' => 'PN-TEST-1',
                'resultcode' => '111',
                'result' => 'PENDING',
            ]),
        ]);

        $result = app(SelcomGateway::class)->pushWallet(
            'PN-TEST-1',
            '42',
            350000,
            '+255712345678'
        );

        $this->assertSame('111', $result['resultcode']);
        Http::assertSent(function (ClientRequest $request): bool {
            $data = $request->data();
            $timestamp = $request->header('Timestamp')[0] ?? '';
            $signedFields = 'vendor,pin,transid,utilityref,amount,msisdn';
            $signingString = 'timestamp='.$timestamp;
            foreach (explode(',', $signedFields) as $field) {
                $signingString .= '&'.$field.'='.$data[$field];
            }
            $expectedDigest = base64_encode(hash_hmac(
                'sha256',
                $signingString,
                'test-api-secret',
                true
            ));

            return $request->url() === 'https://sandbox.selcom.example/v1/wallet/pushussd'
                && $request->hasHeader('Authorization', 'SELCOM '.base64_encode('test-api-key'))
                && $request->hasHeader('Digest-Method', 'HS256')
                && $request->hasHeader('Signed-Fields', $signedFields)
                && $request->hasHeader('Digest', $expectedDigest)
                && ($data['msisdn'] ?? null) === '255712345678';
        });
    }
}
