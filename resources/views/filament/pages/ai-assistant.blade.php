<x-filament-panels::page>
    <div class="flex flex-col h-[calc(100vh-8rem)] max-w-full mx-auto w-full px-4 sm:px-8">
        <!-- Gemini Header Style -->
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <x-filament::icon icon="heroicon-o-sparkles" class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-xl font-black text-gray-900 dark:text-white tracking-tight">AI Assistant</h1>
                    <p class="text-xs text-gray-500 font-medium">Localized Automated Model • Local Data Sync</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="flex h-2 w-2 rounded-full bg-green-500"></span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">System Online</span>
            </div>
        </div>

        <!-- The Main Chat Interface (Inlined for direct Page handling) -->
        <div class="flex-1 bg-white/40 dark:bg-gray-900/40 backdrop-blur-xl rounded-[40px] border border-white/20 dark:border-white/5 shadow-2xl overflow-hidden flex flex-col relative">
            <div class="flex-1 flex flex-col h-full overflow-hidden bg-white dark:bg-gray-950 rounded-2xl border border-gray-100 dark:border-white/5">
                <!-- Premium Header -->
                <div class="px-8 py-6 border-b border-gray-100 dark:border-white/5 bg-white/50 dark:bg-gray-900/50 backdrop-blur-md flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-primary-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-primary-500/20">
                            <x-filament::icon icon="heroicon-o-sparkles" class="w-7 h-7 text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-gray-900 dark:text-white tracking-tight leading-none mb-1">AI Assistant</h2>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">Localized Automated Model</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Area -->
                <div class="flex-1 overflow-y-auto pt-10 pb-32 scroll-smooth bg-white dark:bg-gray-950" id="gemini-chat-container">
                    @if(empty($messages))
                        <div class="h-full flex flex-col items-center justify-center text-center space-y-8 animate-in fade-in zoom-in duration-700">
                            <h2 class="text-4xl font-black text-gray-900 dark:text-white tracking-tight">How can I assist you?</h2>
                            <p class="text-gray-500 dark:text-gray-400 max-w-sm mx-auto text-base">I'm your intelligent assistant, ready to help you manage your rental empire.</p>
                        </div>
                    @endif

                    @foreach($messages as $index => $message)
                        <div class="py-10 border-b border-gray-100 dark:border-white/5 {{ $message['role'] === 'assistant' ? 'bg-gray-50/50 dark:bg-white/[0.02]' : 'bg-transparent' }} animate-in fade-in duration-700">
                            <div class="max-w-full mx-auto px-4 sm:px-8 flex gap-6">
                                <div class="flex-shrink-0">
                                    @if($message['role'] === 'assistant')
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-600 to-indigo-600 flex items-center justify-center shadow-lg">
                                            <x-filament::icon icon="heroicon-o-sparkles" class="w-6 h-6 text-white" />
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-gray-200 dark:bg-gray-800 flex items-center justify-center border border-gray-300 dark:border-white/10">
                                            <x-filament::icon icon="heroicon-s-user" class="w-6 h-6 text-gray-500 dark:text-gray-400" />
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 space-y-4">
                                    <div class="prose prose-xl prose-slate dark:prose-invert max-w-none text-[19px] leading-relaxed">
                                        {!! \Illuminate\Support\Str::markdown($message['content']) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div wire:loading wire:target="submit" class="py-10 bg-gray-50/50 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5">
                        <div class="max-w-full mx-auto px-6 sm:px-12 flex gap-8">
                            <div class="w-2 h-2 rounded-full bg-primary-500 animate-bounce"></div>
                            <div class="w-2 h-2 rounded-full bg-primary-500 animate-bounce"></div>
                            <div class="w-2 h-2 rounded-full bg-primary-500 animate-bounce"></div>
                        </div>
                    </div>
                    <div class="h-32 w-full flex-shrink-0"></div>
                </div>

                <!-- Search Bar -->
                <div class="px-6 sm:px-12 pb-6 pt-4 bg-transparent mt-auto">
                    <form wire:submit="submit" class="max-w-full mx-auto w-full group">
                        <div class="relative flex items-center bg-white/60 dark:bg-gray-800/40 backdrop-blur-3xl rounded-[2.5rem] px-6 py-3 ring-1 ring-inset ring-white/20 dark:ring-white/10 focus-within:ring-2 focus-within:ring-primary-500 transition-all duration-700 shadow-2xl">
                            <input wire:model="prompt" type="text" placeholder="Type a command or ask a question..." class="flex-1 bg-transparent border-0 focus:ring-0 text-gray-900 dark:text-white text-lg py-2 px-6 rounded-2xl outline-none font-medium" autocomplete="off" autofocus>
                            <button type="submit" class="ml-6 p-5 bg-gradient-to-tr from-primary-600 to-indigo-600 text-white rounded-[2rem] hover:scale-105 active:scale-95 transition-all shadow-xl shadow-primary-500/20 disabled:opacity-50" wire:loading.attr="disabled">
                                <x-filament::icon icon="heroicon-s-paper-airplane" class="w-7 h-7" wire:loading.remove wire:target="submit" />
                                <x-filament::icon icon="heroicon-m-arrow-path" class="w-7 h-7 animate-spin" wire:loading wire:target="submit" />
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Background Decorative Gradients -->
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        </div>
        
        <p class="text-[10px] text-center text-gray-400 mt-6 font-medium tracking-wide">
            Your data is processed locally. No external APIs are used. Privacy is guaranteed.
        </p>
    </div>

    @script
    <script>
        $wire.on('message-processed', () => {
            setTimeout(() => {
                const container = document.getElementById('gemini-chat-container');
                if (container) {
                    container.scrollTo({
                        top: container.scrollHeight,
                        behavior: 'smooth'
                    });
                }
            }, 50);
        });
    </script>
    @endscript

    <style>
        #gemini-chat-container {
            scrollbar-width: thin;
            scrollbar-color: rgba(0,0,0,0.1) transparent;
        }
        #gemini-chat-container::-webkit-scrollbar {
            width: 6px;
        }
        #gemini-chat-container::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.1);
            border-radius: 20px;
        }
        .animate-in { animation: fade-in 0.5s ease-out; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
    </style>
</x-filament-panels::page>
