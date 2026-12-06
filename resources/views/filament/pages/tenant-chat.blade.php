<x-filament-panels::page>
    <div class="flex h-[calc(100vh-160px)] min-h-[650px] overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-[#030712] shadow-2xl"
         x-data="{ 
            activeTenantId: @entangle('activeTenantId'),
            activeLocation: @entangle('activeLocation'),
            scrollToBottom() { 
                $nextTick(() => {
                    const el = document.getElementById('chat-scroll-container');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
         }"
         x-init="scrollToBottom()"
         @scroll-to-bottom.window="scrollToBottom()"
         wire:poll.60s="checkNewMessages">
        
        <!-- Column 1: Locations (Buildings) Sidebar (18%) -->
        <div class="w-[18%] border-r border-gray-200 dark:border-gray-800 flex flex-col bg-gray-50/50 dark:bg-[#030712]">
            <div class="h-[64px] px-4 flex items-center border-b border-gray-200 dark:border-gray-800">
                <h2 class="font-black text-xs uppercase tracking-widest text-gray-400">Buildings</h2>
            </div>
            <div class="flex-1 overflow-y-auto py-2">
                @foreach($this->locations as $loc)
                    <button 
                        wire:click="selectLocation('{{ $loc->name }}')"
                        class="w-full px-4 py-3 flex items-center group transition-all relative
                        {{ $activeLocation === $loc->name ? 'bg-white dark:bg-gray-800' : 'hover:bg-gray-100/50 dark:hover:bg-gray-800/30' }}">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-950/30 flex items-center justify-center mr-3 transition-transform group-hover:scale-110">
                            <x-heroicon-s-building-office-2 class="h-4 w-4 text-orange-600 dark:text-orange-400" />
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <p class="text-xs font-bold truncate {{ $activeLocation === $loc->name ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">
                                {{ $loc->name }}
                            </p>
                            <p class="text-[10px] text-gray-400">{{ $loc->tenant_count }} Tenants</p>
                        </div>
                        @if($loc->unread_count > 0)
                            <span class="absolute right-3 top-3 w-2 h-2 bg-orange-600 rounded-full ring-2 ring-white dark:ring-gray-900"></span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Column 2: Tenants in Location (27%) -->
        <div class="w-[27%] border-r border-gray-200 dark:border-gray-800 flex flex-col bg-white dark:bg-[#030712]">
            <div class="h-[64px] px-6 flex items-center border-b border-gray-200 dark:border-gray-800 bg-white/50 backdrop-blur-xl">
                <h2 class="font-bold text-sm text-gray-900 dark:text-white truncate">
                   {{ $activeLocation ?? 'Select Building' }}
                </h2>
            </div>

            <div class="flex-1 overflow-y-auto custom-scrollbar">
                @if($activeLocation)
                    @forelse($this->tenants as $tenant)
                        @php
                            $lastMsg = \App\Models\ChatMessage::where('tenant_id', $tenant->id)->latest()->first();
                            $unreadCount = \App\Models\ChatMessage::where('tenant_id', $tenant->id)->unread()->where('sender_type', 'tenant')->count();
                        @endphp
                        <button 
                            wire:click="selectTenant('{{ $tenant->id }}')"
                            class="w-full px-6 py-4 flex items-center space-x-4 transition-all hover:bg-gray-50/80 dark:hover:bg-gray-800/50 border-b border-gray-50 dark:border-gray-800/20 {{ $activeTenantId === $tenant->id ? 'bg-gray-50 dark:bg-gray-800' : '' }}">
                            
                            <div class="flex-shrink-0 relative">
                                <div class="w-12 h-12 rounded-full ring-2 ring-white dark:ring-gray-800 overflow-hidden bg-gray-100 dark:bg-gray-700 shadow-sm">
                                    @if($tenant->photo_url)
                                        <img src="{{ $tenant->photo_url }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 font-bold text-sm">
                                            {{ substr($tenant->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                @if($unreadCount > 0)
                                    <div class="absolute -top-1 -right-1 bg-orange-600 text-[9px] font-black text-white w-5 h-5 rounded-full flex items-center justify-center ring-2 ring-white dark:ring-gray-900 shadow-lg">
                                        {{ $unreadCount }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0 text-left">
                                <div class="flex justify-between items-baseline mb-0.5">
                                    <h3 class="text-sm font-bold text-gray-900 dark:text-gray-100 truncate">{{ $tenant->name }}</h3>
                                    <span class="text-[10px] text-gray-400 font-medium">{{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}</span>
                                </div>
                                <p class="text-[12px] font-medium text-gray-500 dark:text-gray-400 truncate pr-2">
                                    @if($lastMsg && $lastMsg->sender_type === 'user')
                                        <span class="text-orange-600 dark:text-orange-400">Me:</span>
                                    @endif
                                    {{ $lastMsg ? $lastMsg->message : 'No messages' }}
                                </p>
                            </div>
                        </button>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-gray-400 text-sm">No tenants in this building</p>
                        </div>
                    @endforelse
                @else
                    <div class="h-full flex flex-col items-center justify-center p-8 text-center bg-gray-50/30 dark:bg-transparent">
                        <div class="w-16 h-16 bg-white dark:bg-gray-800 rounded-2xl flex items-center justify-center mb-4 shadow-sm">
                             <x-heroicon-o-building-office class="h-8 w-8 text-gray-200" />
                        </div>
                        <p class="text-xs text-gray-400 uppercase tracking-widest font-black">Select Building</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Column 3: Chat View (55%) -->
        <div class="flex-1 flex flex-col bg-white dark:bg-[#030712]">
            @if($activeTenantId)
                @php $activeTenant = \App\Models\Tenant::find($activeTenantId); @endphp
                <!-- Header -->
                <div class="h-[64px] px-8 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between bg-white/50 backdrop-blur-xl z-20">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border dark:border-gray-700">
                             @if($activeTenant->photo_url)
                                <img src="{{ $activeTenant->photo_url }}" class="w-full h-full object-cover">
                             @endif
                        </div>
                        <div>
                            <h2 class="font-bold text-md text-gray-900 dark:text-white">{{ $activeTenant->name }}</h2>
                            <p class="text-[11px] text-green-500 font-black uppercase tracking-wider">Active Conversation</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button class="text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors p-2">
                            <x-heroicon-o-phone class="w-5 h-5" />
                        </button>
                        <button class="text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors p-2">
                            <x-heroicon-o-ellipsis-vertical class="w-6 h-6" />
                        </button>
                    </div>
                </div>

                <!-- Messaging Space -->
                <div id="chat-scroll-container" class="flex-1 overflow-y-auto p-10 bg-white dark:bg-[#030712] custom-scrollbar">
                    <div class="w-full flex flex-col space-y-6">
                        @foreach($this->messages as $msg)
                            <div class="flex {{ $msg->sender_type === 'user' ? 'justify-end' : 'justify-start' }}">
                                <div class="relative px-5 py-3 rounded-2xl max-w-[80%] shadow-lg border dark:border-gray-800
                                    {{ $msg->sender_type === 'user' 
                                        ? 'bg-green-600 text-white rounded-tr-none border-green-700' 
                                        : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-tl-none' }}">
                                    
                                    <p class="text-[16px] leading-relaxed font-medium">{{ $msg->message }}</p>
                                    
                                    <span class="block text-[10px] mt-2 text-right font-black tracking-widest uppercase {{ $msg->sender_type === 'user' ? 'text-green-100' : 'text-gray-400' }}">
                                        {{ $msg->created_at->format('H:i') }}
                                        @if($msg->sender_type === 'user' && $msg->read_at)
                                            <span class="ml-1 opacity-70">Read</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Expanded Input Area -->
                <div class="p-6 bg-white dark:bg-[#030712] border-t border-gray-200 dark:border-gray-800">
                    <form wire:submit.prevent="sendMessage" class="flex items-center space-x-3 bg-gray-50 dark:bg-gray-900/50 rounded-2xl p-2 pr-4 border dark:border-gray-800 focus-within:ring-4 focus-within:ring-green-500/10 transition-all">
                        <div class="flex items-center px-2 space-x-1">
                             <button type="button" class="text-gray-400 hover:text-gray-900 p-2"><x-heroicon-o-face-smile class="w-5 h-5" /></button>
                             <button type="button" class="text-gray-400 hover:text-gray-900 p-2"><x-heroicon-o-paper-clip class="w-5 h-5" /></button>
                        </div>
                        <input 
                            wire:model="newMessage"
                            placeholder="Draft a message to {{ $activeTenant->name }}..."
                            class="flex-1 bg-transparent text-gray-900 dark:text-white placeholder-gray-400 rounded-xl px-2 py-3 outline-none border-none focus:ring-0 text-md font-medium"
                            x-on:keydown.enter.prevent="$wire.sendMessage()"
                        />
                        <button 
                            type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl font-black text-xs uppercase tracking-widest shadow-xl shadow-green-500/20 transition-all active:scale-95 disabled:opacity-50"
                            wire:loading.attr="disabled">
                            Send
                        </button>
                    </form>
                </div>
            @else
                <!-- Empty State -->
                <div class="h-full flex flex-col items-center justify-center space-y-6 text-center bg-gray-50/10 dark:bg-transparent">
                    <div class="relative">
                        <div class="w-24 h-24 bg-white dark:bg-gray-800 rounded-[2rem] flex items-center justify-center shadow-2xl relative z-10">
                            <x-heroicon-o-chat-bubble-left-right class="w-12 h-12 text-gray-200 dark:text-gray-700" />
                        </div>
                        <div class="absolute inset-0 bg-orange-100 dark:bg-orange-950/20 blur-3xl opacity-50 -z-0"></div>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-gray-900 dark:text-white uppercase tracking-[0.2em] mb-2">Workspace</h2>
                        <p class="text-sm text-gray-400 font-medium max-w-[280px]">Select a building and a tenant to manage real-time property communications.</p>
                    </div>
                </div>
            @endif
        </div>

        <style>
            .custom-scrollbar::-webkit-scrollbar { width: 5px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.05); border-radius: 10px; }
            .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.05); }
        </style>
        
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('pop-sound', () => {
                    const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2358/2358-preview.mp3');
                    audio.play().catch(e => console.log('Audio notification skipped'));
                });
            });
        </script>
    </div>
</x-filament-panels::page>
