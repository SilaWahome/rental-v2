<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PesapalService
{
    protected string $baseUrl;
    protected string $consumerKey;
    protected string $consumerSecret;

    public function __construct()
    {
        $sandbox = config('services.pesapal.sandbox', true);
        $this->baseUrl = $sandbox 
            ? 'https://cybspesa.pesapal.com/pesapalv3' 
            : 'https://pay.pesapal.com/v3';
        
        $this->consumerKey = config('services.pesapal.consumer_key');
        $this->consumerSecret = config('services.pesapal.consumer_secret');
    }

    /**
     * Get Authentication Bearer Token
     */
    public function getAccessToken(): ?string
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post("{$this->baseUrl}/api/Auth/RegisterConsumer", [
                'consumer_key' => $this->consumerKey,
                'consumer_secret' => $this->consumerSecret,
            ]);

            if ($response->successful()) {
                return $response->json('token');
            }

            Log::error('PesaPal Access Token request failed', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('PesaPal Access Token Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Register IPN URL
     */
    public function registerIpn(string $token, string $ipnUrl): ?string
    {
        try {
            $response = Http::withToken($token)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->post("{$this->baseUrl}/api/URLRegister/RegisterIPN", [
                    'url' => $ipnUrl,
                    'ipn_notification_type' => 'GET',
                ]);

            if ($response->successful()) {
                return $response->json('ipn_id');
            }

            Log::error('PesaPal IPN registration failed', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('PesaPal IPN Registration Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Submit Order Request
     */
    public function submitOrder(
        string $token,
        string $ipnId,
        string $reference,
        float $amount,
        string $currency,
        string $description,
        array $tenantDetails,
        string $callbackUrl
    ): ?array {
        try {
            // Clean up phone number to prevent formatting issues
            $phone = preg_replace('/[^0-9+]/', '', $tenantDetails['phone'] ?? '');
            if (empty($phone)) {
                $phone = '256000000000'; // FallbackUganda
            }

            $body = [
                'id' => $reference,
                'amount' => $amount,
                'currency' => $currency,
                'description' => $description,
                'callback_url' => $callbackUrl,
                'notification_id' => $ipnId,
                'billing_address' => [
                    'email_address' => $tenantDetails['email'] ?: 'tenant@luxehomes.com',
                    'phone_number' => $phone,
                    'country_code' => $currency === 'KES' ? 'KE' : ($currency === 'USD' ? 'US' : 'UG'),
                    'first_name' => $tenantDetails['first_name'] ?: 'Guest',
                    'last_name' => $tenantDetails['last_name'] ?: 'Tenant',
                ]
            ];

            $response = Http::withToken($token)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->post("{$this->baseUrl}/api/Transactions/SubmitOrderRequest", $body);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PesaPal Submit Order Request failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'payload' => $body
            ]);
        } catch (\Exception $e) {
            Log::error('PesaPal Submit Order Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get Transaction Status
     */
    public function getTransactionStatus(string $token, string $trackingId): ?array
    {
        try {
            $response = Http::withToken($token)
                ->withHeaders([
                    'Accept' => 'application/json',
                ])->get("{$this->baseUrl}/api/Transactions/GetTransactionStatus", [
                    'pesapalTrackingId' => $trackingId,
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PesaPal Get Transaction Status failed', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('PesaPal Get Status Exception: ' . $e->getMessage());
        }

        return null;
    }
}
