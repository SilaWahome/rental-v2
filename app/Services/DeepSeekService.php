<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\House;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DeepSeekService
{
    protected string $apiKey;
    protected string $apiUrl;
    protected string $model;
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->apiKey = config('services.deepseek.key', env('DEEPSEEK_API_KEY'));
        $this->apiUrl = config('services.deepseek.url', env('DEEPSEEK_API_URL', 'https://api.deepseek.com/v1/chat/completions'));
        $this->model = config('services.deepseek.model', env('DEEPSEEK_MODEL', 'deepseek-chat'));
        $this->smsService = $smsService;
    }

    public function processMessage(string $prompt, array $history = []): string
    {
        // 1. Check for "Hard Commands" first (Regex based local actions)
        if ($response = $this->checkForHardCommands($prompt)) {
            return $response;
        }

        // 2. AI Processing with System Context
        if ($this->apiKey && $this->apiKey !== 'sk-' && strlen($this->apiKey) > 10) {
            $systemContext = $this->getSystemContext();
            $aiResponse = $this->chat($prompt, $history, $systemContext);
            
            if ($aiResponse) {
                return $aiResponse;
            }
        }

        // 3. Fallback if API fails or is not configured
        return "I am unable to reach my advanced brain at the moment. Please ensure the API key is valid. Local database is still connected.";
    }

    protected function getSystemContext(): string
    {
        $totalCollected = Payment::sum('amount');
        $totalOwed = Invoice::where('status', 'unpaid')->sum('amount');
        $totalHouses = House::count();
        $totalTenants = Tenant::count();
        $vacantCount = House::where('status', 'vacant')->count();
        $occupancyRate = $totalHouses > 0 ? ($totalTenants / $totalHouses) * 100 : 0;

        return "You are the AI Assistant for LUXEHOMES, a premium rental management system. " .
               "Current System Stats:\n" .
               "- Occupancy: " . number_format($occupancyRate, 1) . "% ({$totalTenants}/{$totalHouses} units)\n" .
               "- Vacant Units: {$vacantCount}\n" .
               "- Total Revenue: " . number_format($totalCollected, 2) . "\n" .
               "- Current Arrears: " . number_format($totalOwed, 2) . "\n" .
               "Respond professionally. Avoid markdown headers unless needed for structure.";
    }

    protected function checkForHardCommands(string $prompt): ?string
    {
        if (preg_match('/(?:create|generate|add) (?:a )?(?:new )?(?:tenant|client) named ([^ ]+(?: [^ ]+)*)(?: with)? phone ([0-9]+)/i', $prompt, $matches)) {
            $name = trim($matches[1]);
            $phone = trim($matches[2]);
            $house = House::where('status', 'vacant')->first();

            if (!$house) return "COMMAND DENIED: No vacant houses available.";

            try {
                DB::beginTransaction();
                $tenant = Tenant::create([
                    'name' => $name,
                    'phone' => $phone,
                    'email' => strtolower(str_replace(' ', '.', $name)) . '@local.com',
                    'house_id' => $house->id,
                    'password' => Hash::make('password'),
                    'date_admitted' => now(),
                ]);
                $house->update(['status' => 'occupied']);
                DB::commit();

                return "RECORD CREATED SUCCESSFULLY ✅\n\n- **Name**: {$tenant->name}\n- **Assigned House**: {$house->house_number}";
            } catch (\Exception $e) {
                DB::rollBack();
                return "COMMAND FAILED ❌: " . $e->getMessage();
            }
        }

        if (preg_match('/(?:send|text|message) (?:to )?([^:]+)(?::| for) (.*)/i', $prompt, $matches)) {
            $identifier = trim($matches[1]);
            $messageContent = trim($matches[2]);

            $tenant = Tenant::where('name', 'like', "%{$identifier}%")
                ->orWhere('phone', 'like', "%{$identifier}%")
                ->orWhereHas('house', fn($q) => $q->where('house_number', $identifier))
                ->first();

            if (!$tenant) return "COMMAND DENIED: Tenant not found.";

            if ($this->smsService->sendSms($tenant, $messageContent)) {
                return "COMMAND EXECUTED SUCCESSFULLY ✅\nMessage sent to {$tenant->name}.";
            }
            return "COMMAND FAILED ❌: Error sending message.";
        }

        return null;
    }

    public function chat(string $prompt, array $history = [], string $systemPrompt = ''): ?string
    {
        try {
            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];

            foreach ($history as $msg) {
                $role = $msg['role'] === 'bot' ? 'assistant' : $msg['role'];
                $messages[] = ['role' => $role, 'content' => $msg['content']];
            }

            // Avoid duplication if the prompt is already the last message in history
            $lastMsg = end($messages);
            if (!($lastMsg && $lastMsg['role'] === 'user' && $lastMsg['content'] === $prompt)) {
                $messages[] = ['role' => 'user', 'content' => $prompt];
            }

            $response = Http::withoutVerifying()->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1500,
            ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            }

            Log::error('DeepSeek API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('DeepSeek Exception: ' . $e->getMessage());
            return null;
        }
    }
}
