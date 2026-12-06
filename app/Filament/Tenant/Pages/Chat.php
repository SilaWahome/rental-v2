<?php

namespace App\Filament\Tenant\Pages;

use App\Models\ChatMessage;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Chat extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected string $view = 'filament.tenant.pages.chat';
    protected static ?string $navigationLabel = 'Chat with Office';
    protected static ?string $title = 'Chat';

    public string $newMessage = '';
    
    public function getMessagesProperty(): Collection
    {
        $tenantId = Auth::guard('tenant')->id();

        // Mark admin messages as read when tenant views them
        ChatMessage::where('tenant_id', $tenantId)
            ->where('sender_type', 'user')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return ChatMessage::where('tenant_id', $tenantId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function sendMessage()
    {
        if (blank($this->newMessage)) {
            return;
        }

        ChatMessage::create([
            'tenant_id' => Auth::guard('tenant')->id(),
            'sender_type' => 'tenant',
            'message' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->dispatch('scroll-to-bottom');
    }

    public function checkNewMessages()
    {
        // Called by wire:poll
    }
}
