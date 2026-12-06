<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentReceipt;
use App\Models\Tenant;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramWebhookController extends Controller
{
    protected TelegramService $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    /**
     * Handle incoming updates from Telegram.
     */
    public function __invoke(Request $request)
    {
        $update = $request->all();
        Log::info('Telegram Webhook Payload:', $update);

        if (!isset($update['message'])) {
            return response()->json(['status' => 'ok']);
        }

        $message = $update['message'];
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';

        // 1. Linking via /start {uuid}
        if (Str::startsWith($text, '/start ')) {
            $uuid = Str::after($text, '/start ');
            $this->handleLinking($chatId, $uuid);
            return response()->json(['status' => 'ok']);
        }

        // 2. Receipt Handling (Photos)
        if (isset($message['photo'])) {
            $this->handleReceipt($chatId, $message);
            return response()->json(['status' => 'ok']);
        }

        // 3. Simple echo or help for unlinked users
        $this->telegram->sendMessage($chatId, "Welcome touxe Homes! Please use the 'Connect to Telegram' button in your dashboard to link your account.");

        return response()->json(['status' => 'ok']);
    }

    /**
     * Handles the /start {uuid} linking process.
     */
    protected function handleLinking($chatId, $uuid)
    {
        $tenant = Tenant::where('uuid', $uuid)->first();

        if ($tenant) {
            $tenant->update(['telegram_chat_id' => $chatId]);
            $this->telegram->sendMessage($chatId, "Hello {$tenant->name}! Your account has been successfully linked to Luxe Homes. You will now receive monthly reminders and receipts via this chat.");
            
            // Send a sample welcome message
            $this->telegram->sendMessage($chatId, "You're all set! If you have any proof of payment to send, just snap a photo and send it here.");
        } else {
            $this->telegram->sendMessage($chatId, "Sorry, I couldn't find your tenant record. Please try clicking the 'Connect to Telegram' button again from your dashboard.");
        }
    }

    /**
     * Handles incoming receipts (photos).
     */
    protected function handleReceipt($chatId, $message)
    {
        $tenant = Tenant::where('telegram_chat_id', $chatId)->first();

        if (!$tenant) {
            $this->telegram->sendMessage($chatId, "Please link your account first by using the 'Connect to Telegram' button in your dashboard.");
            return;
        }

        // Telegram sends multiple sizes; the last one is the largest.
        $photo = end($message['photo']);
        $fileId = $photo['file_id'];
        
        $filename = "receipts/tg_" . Str::random(10) . ".jpg";
        $success = $this->telegram->downloadFile($fileId, $filename);

        if ($success) {
            PaymentReceipt::create([
                'tenant_id' => $tenant->id,
                'image_path' => $filename,
                'description' => "Received via Telegram bot.",
            ]);

            $this->telegram->sendMessage($chatId, "Thank you, {$tenant->first_name}! Your payment proof has been received and is being verified by the office. We will notify you once it's approved.");
        } else {
            $this->telegram->sendMessage($chatId, "Sorry, there was an error downloading your receipt. Please try again or upload it through the dashboard.");
        }
    }
}
