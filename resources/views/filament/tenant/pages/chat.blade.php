<x-filament-panels::page>
    <div class="max-w-none mx-auto h-[calc(100vh-160px)] min-h-[600px] flex flex-col bg-white dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden" 
         x-data="{ 
            scrollToBottom() { 
                $nextTick(() => {
                    const el = document.getElementById('tenant-chat-scroll');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
         }"
         x-init="scrollToBottom()"
         @scroll-to-bottom.window="scrollToBottom()"
         wire:poll.60s="checkNewMessages">
        
        <!-- Header Container -->
        <div class="h-[64px] px-6 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 flex items-center justify-between">
            <div class="flex flex-col">
                <h2 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Luxe Homes Office</h2>
                <p class="text-[11px] text-green-500 font-medium tracking-wide">Secure Messaging Account</p>
            </div>
        </div>

        <!-- Chat Space -->
        <div id="tenant-chat-scroll" class="flex-1 overflow-y-auto p-6 bg-white dark:bg-gray-900 custom-scrollbar">
            <div class="flex flex-col space-y-4">
                @foreach($this->messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'tenant' ? 'justify-end' : 'justify-start' }}">
                        <div class="relative px-4 py-2 rounded-2xl max-w-[75%] shadow-sm
                            {{ $msg->sender_type === 'tenant' 
                                ? 'bg-green-500 text-white rounded-tr-none' 
                                : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-tl-none' }}">
                            
                            <p class="text-[15px] leading-relaxed">{{ $msg->message }}</p>
                            
                            <span class="block text-[10px] mt-1 text-right {{ $msg->sender_type === 'tenant' ? 'text-green-50' : 'text-gray-500 dark:text-gray-400' }}">
                                {{ $msg->created_at->format('H:i') }}
                                @if($msg->sender_type === 'tenant' && $msg->read_at)
                                    <span class="ml-1">✓✓</span>
                                @endif
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Input Area -->
        <div class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 p-4">
            <form wire:submit.prevent="sendMessage" class="flex items-center space-x-2">
                <input 
                    wire:model="newMessage"
                    placeholder="Type a message" 
                    class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 rounded-full px-5 py-2.5 outline-none border-none focus:ring-2 focus:ring-green-500/30 transition-all text-sm"
                    x-on:keydown.enter.prevent="$wire.sendMessage()"
                />
                <button 
                    type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition-all active:scale-95 disabled:opacity-50"
                    wire:loading.attr="disabled">
                    <x-heroicon-o-paper-airplane class="w-5 h-5 -rotate-45" />
                </button>
            </form>
        </div>

        <style>
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
            .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; }
        </style>
    </div>
</x-filament-panels::page>
