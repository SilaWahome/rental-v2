<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IotechService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $walletId;
    protected string $authUrl;
    protected string $baseUrl;
    protected bool $sandbox;

    public function __construct()
    {
        $this->clientId = (string) config('services.iotech.client_id', '');
        $this->clientSecret = (string) config('services.iotech.client_secret', '');
        $this->walletId = (string) config('services.iotech.wallet_id', '');
        $this->authUrl = (string) config('services.iotech.auth_url', 'https://id.iotec.io/connect/token');
        $this->baseUrl = rtrim((string) config('services.iotech.base_url', 'https://pay.iotec.io'), '/');
        $this->sandbox = (bool) config('services.iotech.sandbox', false);
    }

    public function isDemoKey(): bool
    {
        return $this->sandbox
            || $this->clientId === ''
            || $this->clientSecret === ''
            || str_contains($this->clientId, 'sample')
            || str_contains($this->clientSecret, 'sample');
    }

    public function getAccessToken(): ?string
    {
        if ($this->isDemoKey()) {
            return null;
        }

        $cacheKey = 'iotech_access_token_' . md5($this->clientId);

        return Cache::remember($cacheKey, 240, function () {
            try {
                $response = Http::asForm()
                    ->acceptJson()
                    ->timeout(15)
                    ->post($this->authUrl, [
                        'grant_type' => 'client_credentials',
                        'client_id' => $this->clientId,
                        'client_secret' => $this->clientSecret,
                    ]);

                if ($response->successful()) {
                    return $response->json('access_token');
                }

                Log::error('ioTec Auth Error [HTTP ' . $response->status() . ']: ' . $response->body());
            } catch (\Throwable $e) {
                Log::error('ioTec Auth Exception: ' . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * Initiate Mobile Money or Card Collection via ioTec Pay API.
     */
    public function initializeCollection(array $data): array
    {
        $amount = (float) $data['amount'];
        $currency = strtoupper((string) ($data['currency'] ?? 'UGX'));
        $reference = (string) $data['reference'];
        $category = strcasecmp((string) ($data['category'] ?? 'MobileMoney'), 'card') === 0 ? 'Card' : 'MobileMoney';
        $payerName = (string) ($data['name'] ?? 'LuxeHomes Tenant');
        $phone = $this->formatUgandanPhoneNumber((string) ($data['phone'] ?? ''));
        $email = (string) ($data['email'] ?? '');
        $callbackUrl = (string) ($data['callback_url'] ?? route('iotech.callback', ['reference' => $reference]));

        if ($this->isDemoKey()) {
            return [
                'success' => true,
                'sandbox' => true,
                'reference' => $reference,
                'transaction_id' => 'SANDBOX-' . $reference,
                'authorization_url' => $callbackUrl,
                'message' => 'Sandbox collection initiated.',
            ];
        }

        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'message' => 'Unable to authenticate with ioTec Pay.'];
        }

        try {
            if ($category === 'Card') {
                $endpoint = "{$this->baseUrl}/api/collections/collect/card";
                $payload = [
                    'category' => 'Card',
                    'currency' => $currency,
                    'walletId' => $this->walletId,
                    'externalId' => $reference,
                    'payer' => $email,
                    'payerName' => $payerName,
                    'amount' => $amount,
                    'redirectUrl' => $callbackUrl,
                ];
            } else {
                $endpoint = "{$this->baseUrl}/api/collections/collect";
                $payload = [
                    'category' => 'MobileMoney',
                    'currency' => $currency,
                    'walletId' => $this->walletId,
                    'externalId' => $reference,
                    'payer' => $phone,
                    'payerName' => $payerName,
                    'payerNote' => (string) ($data['note'] ?? 'LuxeHomes Rent Payment'),
                    'amount' => $amount,
                    'payeeNote' => config('app.name', 'LuxeHomes'),
                    'redirectUrl' => $callbackUrl,
                    'transactionChargesCategory' => 'ChargeWallet',
                ];
            }

            $response = Http::withToken($token)->timeout(20)->post($endpoint, $payload);
            if ($response->successful()) {
                $resData = $response->json() ?? [];
                $transactionId = $resData['id'] ?? null;
                $redirectUrl = $resData['cardRedirectUrl']
                    ?? $resData['redirectUrl']
                    ?? $resData['paymentUrl']
                    ?? $resData['url']
                    ?? $callbackUrl;

                if ($transactionId) {
                    Cache::put('iotech_tx_' . $reference, $transactionId, 86400);
                }

                return [
                    'success' => true,
                    'sandbox' => false,
                    'reference' => $reference,
                    'transaction_id' => $transactionId,
                    'authorization_url' => $redirectUrl,
                    'raw' => $resData,
                ];
            }

            Log::error('ioTec Collection Error: ' . $response->body());
            return [
                'success' => false,
                'message' => $response->json('message') ?? 'ioTec rejected collection request.',
            ];
        } catch (\Throwable $e) {
            Log::error('ioTec Collection Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'ioTec connection failed.'];
        }
    }

    /**
     * Verify Collection status by ioTec transaction ID.
     */
    public function verifyCollection(string $transactionId): array
    {
        if ($this->isDemoKey() || str_starts_with($transactionId, 'SANDBOX-')) {
            return [
                'success' => true,
                'data' => ['status' => 'Success', 'id' => $transactionId],
            ];
        }

        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'message' => 'Auth failed'];
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->get("{$this->baseUrl}/api/collections/status/{$transactionId}");

            if ($response->successful()) {
                $data = $response->json() ?? [];
                $status = strtolower((string) ($data['status'] ?? ''));

                if (in_array($status, ['success', 'successful', 'completed'], true)) {
                    return ['success' => true, 'data' => $data];
                }

                return ['success' => false, 'status' => $status, 'data' => $data];
            }
        } catch (\Throwable $e) {
            Log::error('ioTec verifyCollection Exception: ' . $e->getMessage());
        }

        return ['success' => false, 'message' => 'Verification failed'];
    }

    /**
     * Disburse funds from ioTec wallet to a Mobile Money recipient.
     * Endpoint: POST /api/disbursements/disburse
     */
    public function disburse(array $data): array
    {
        $amount = (float) $data['amount'];
        $currency = strtoupper((string) ($data['currency'] ?? 'UGX'));
        $reference = (string) $data['reference'];
        $phone = $this->formatUgandanPhoneNumber((string) $data['phone']);
        $recipientName = (string) ($data['name'] ?? 'Landlord');

        if ($this->isDemoKey()) {
            return [
                'success' => true,
                'sandbox' => true,
                'reference' => $reference,
                'transaction_id' => 'SANDBOX-DISB-' . $reference,
                'status' => 'completed',
            ];
        }

        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'message' => 'Unable to authenticate with ioTec Pay.'];
        }

        try {
            $response = Http::withToken($token)
                ->timeout(20)
                ->post("{$this->baseUrl}/api/disbursements/disburse", [
                    'category' => 'MobileMoney',
                    'currency' => $currency,
                    'walletId' => $this->walletId,
                    'externalId' => $reference,
                    'payee' => $phone,
                    'payeeName' => $recipientName,
                    'amount' => $amount,
                    'payerNote' => 'LuxeHomes Payout ' . $reference,
                    'payeeNote' => (string) ($data['note'] ?? 'Rental disbursement'),
                ]);

            if ($response->successful()) {
                $resData = $response->json() ?? [];
                return [
                    'success' => true,
                    'sandbox' => false,
                    'reference' => $reference,
                    'transaction_id' => $resData['id'] ?? null,
                    'status' => strtolower((string) ($resData['status'] ?? 'pending')),
                    'raw' => $resData,
                ];
            }

            Log::error('ioTec Disbursement Error: ' . $response->body());
            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Disbursement request rejected by ioTec.',
            ];
        } catch (\Throwable $e) {
            Log::error('ioTec Disbursement Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'ioTec disbursement request failed.'];
        }
    }

    public function formatUgandanPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '256' . substr($digits, 1);
        }
        if (str_starts_with($digits, '7') && strlen($digits) === 9) {
            return '256' . $digits;
        }
        return $digits;
    }
}
