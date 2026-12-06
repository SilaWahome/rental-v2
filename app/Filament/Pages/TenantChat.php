<?php

namespace App\Filament\Pages;

use App\Models\ChatMessage;
use App\Models\Tenant;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class TenantChat extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected string $view = 'filament.pages.tenant-chat';
    protected static ?string $navigationLabel = 'Tenant Messages';
    protected static ?string $title = 'Tenant Chat';

    public ?string $activeLocation = null;
    public ?string $activeTenantId = null;
    public string $newMessage = '';
    public int $lastUnreadTotal = 0;

    public function mount()
    {
        $this->activeTenantId = request()->query('tenant') ?? null;
        if ($this->activeTenantId) {
            $tenant = Tenant::with('house.location')->find($this->activeTenantId);
            $this->activeLocation = $tenant->house->location->name ?? 'Unassigned';
        }
        $this->lastUnreadTotal = ChatMessage::where('sender_type', 'tenant')->unread()->count();
    }

    public function getLocationsProperty(): Collection
    {
        return Tenant::with(['house.location'])
            ->get()
            ->groupBy(fn ($tenant) => $tenant->house->location->name ?? 'Unassigned')
            ->map(function ($tenants, $name) {
                return (object) [
                    'name' => $name,
                    'tenant_count' => $tenants->count(),
                    'unread_count' => ChatMessage::whereIn('tenant_id', $tenants->pluck('id'))
                        ->unread()
                        ->where('sender_type', 'tenant')
                        ->count(),
                ];
            });
    }

    public function getTenantsByLocationProperty(): Collection
    {
        return Tenant::with(['house.location'])
            ->get()
            ->groupBy(fn ($tenant) => $tenant->house->location->name ?? 'Unassigned');
    }

    public function getTenantsProperty(): Collection
    {
        if (!$this->activeLocation) {
            return collect();
        }

        return Tenant::with(['house.location'])
            ->get()
            ->filter(fn ($tenant) => ($tenant->house->location->name ?? 'Unassigned') === $this->activeLocation);
    }

    public function selectLocation($location)
    {
        $this->activeLocation = $location;
        // Optionally clear active tenant if not in this location
        if ($this->activeTenantId) {
            $tenant = Tenant::find($this->activeTenantId);
            if (($tenant->house->location->name ?? 'Unassigned') !== $this->activeLocation) {
                $this->activeTenantId = null;
            }
        }
    }

    public function getMessagesProperty(): Collection
    {
        if (!$this->activeTenantId) {
            return collect();
        }

        // Mark as read when viewing
        ChatMessage::where('tenant_id', $this->activeTenantId)
            ->where('sender_type', 'tenant')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        
        // Update unread total after marking active as read
        $this->lastUnreadTotal = ChatMessage::where('sender_type', 'tenant')->unread()->count();

        return ChatMessage::where('tenant_id', $this->activeTenantId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function selectTenant($tenantId)
    {
        $this->activeTenantId = $tenantId;
        $this->dispatch('scroll-to-bottom');
        $this->dispatch('refresh-messages'); // Trigger refresh to mark as read
    }

    public function sendMessage()
    {
        if (blank($this->newMessage) || !$this->activeTenantId) {
            return;
        }

        ChatMessage::create([
            'tenant_id' => $this->activeTenantId,
            'user_id' => Auth::id(),
            'sender_type' => 'user',
            'message' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->dispatch('scroll-to-bottom');
    }

    public function checkNewMessages()
    {
        $currentUnreadTotal = ChatMessage::where('sender_type', 'tenant')->unread()->count();

        if ($currentUnreadTotal > $this->lastUnreadTotal) {
            $this->dispatch('pop-sound');
        }

        $this->lastUnreadTotal = $currentUnreadTotal;
    }
}
