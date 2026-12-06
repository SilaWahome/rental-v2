<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    protected string $secretKey;
    protected string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key') ?: '';
    }

    /**
     * Initialize a Paystack transaction and return checkout details.
     *
     * @param string $email
     * @param float $amount Amount in KES (not cents; service handles conversion to cents)
     * @param string $callbackUrl
     * @param array $metadata
     * @return array|null
     */
    public function initializeTransaction(string $email, float $amount, string $callbackUrl, array $metadata = []): ?array
    {
        $amountInCents = (int) round($amount * 100);

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
                'Cache-Control' => 'no-cache',
            ])->post("{$this->baseUrl}/transaction/initialize", [
                'email' => $email,
                'amount' => $amountInCents,
                'currency' => 'KES',
                'callback_url' => $callbackUrl,
                'metadata' => $metadata,
            ]);

            if ($response->successful()) {
                $body = $response->json();
                if ($body['status'] === true) {
                    return [
                        'authorization_url' => $body['data']['authorization_url'],
                        'reference' => $body['data']['reference'],
                    ];
                }
            }

            Log::error("Paystack Initialize Transaction Failed: " . $response->body());
        } catch (\Exception $e) {
            Log::error("Paystack API Exception: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Verify a Paystack transaction by its reference.
     *
     * @param string $reference
     * @return array|null
     */
    public function verifyTransaction(string $reference): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
                'Cache-Control' => 'no-cache',
            ])->get("{$this->baseUrl}/transaction/verify/" . urlencode($reference));

            if ($response->successful()) {
                $body = $response->json();
                if ($body['status'] === true) {
                    return $body['data'];
                }
            }

            Log::error("Paystack Verify Transaction Failed: " . $response->body());
        } catch (\Exception $e) {
            Log::error("Paystack Verification API Exception: " . $e->getMessage());
        }

        return null;
    }
}
