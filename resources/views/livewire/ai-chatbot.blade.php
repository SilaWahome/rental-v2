<div>
@if(auth()->user()?->isAdmin())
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
        <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-emerald-50 dark:bg-emerald-500/10 rounded-full border border-emerald-100 dark:border-emerald-500/20">
            <span class="text-[10px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-tighter">System Online</span>
        </div>
    </div>

    <!-- Messages Area (Premium Flow) -->
    <div 
        class="flex-1 overflow-y-auto pt-10 pb-32 scroll-smooth bg-white dark:bg-gray-950" 
        id="gemini-chat-container"
    >
        @if(empty($messages))
            <div class="h-full flex flex-col items-center justify-center text-center space-y-8 animate-in fade-in zoom-in duration-700">
                <div class="space-y-3">
                    <h2 class="text-4xl font-black text-gray-900 dark:text-white tracking-tight">How can I assist you?</h2>
                    <p class="text-gray-500 dark:text-gray-400 max-w-sm mx-auto text-base leading-relaxed">
                        I'm your intelligent assistant, ready to help you manage your rental empire with precision.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl w-full px-4">
                    <button wire:click="$set('prompt', 'Please analyze the system health')" class="group p-6 bg-white/60 dark:bg-white/5 backdrop-blur-xl rounded-3xl border border-white dark:border-white/10 text-left hover:border-primary-500 dark:hover:border-primary-400 transition-all shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 dark:bg-primary-500/10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <x-filament::icon icon="heroicon-o-chart-bar" class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                        </div>
                        <span class="block text-sm font-bold text-gray-900 dark:text-white mb-1">System Audit</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400 leading-tight">Comprehensive analysis of current occupancy and revenue.</span>
                    </button>
                    
                    <button wire:click="$set('prompt', 'Find a tenant by name')" class="group p-6 bg-white/60 dark:bg-white/5 backdrop-blur-xl rounded-3xl border border-white dark:border-white/10 text-left hover:border-indigo-500 dark:hover:border-indigo-400 transition-all shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <x-filament::icon icon="heroicon-o-magnifying-glass" class="w-6 h-6 text-indigo-600 dark:text-indigo-400" />
                        </div>
                        <span class="block text-sm font-bold text-gray-900 dark:text-white mb-1">Tenant Discovery</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400 leading-tight">Instantly locate any tenant across your entire portfolio.</span>
                    </button>
                </div>
            </div>
        @endif

        @foreach($messages as $index => $message)
            <div 
                class="py-10 border-b border-gray-100 dark:border-white/5 {{ $message['role'] === 'assistant' ? 'bg-gray-50/50 dark:bg-white/[0.02]' : 'bg-transparent' }} animate-in fade-in duration-700"
            >
                <div class="max-w-full mx-auto px-4 sm:px-8 flex gap-6">
                    <!-- Avatar Area -->
                    <div class="flex-shrink-0">
                        @if($message['role'] === 'assistant')
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-600 to-indigo-600 flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform">
                                <x-filament::icon icon="heroicon-o-sparkles" class="w-6 h-6 text-white" />
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gray-200 dark:bg-gray-800 flex items-center justify-center shadow-sm border border-gray-300 dark:border-white/10">
                                <x-filament::icon icon="heroicon-s-user" class="w-6 h-6 text-gray-500 dark:text-gray-400" />
                            </div>
                        @endif
                    </div>

                    <!-- Content Area -->
                    <div class="flex-1 space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-400 dark:text-gray-500">
                                {{ $message['role'] === 'assistant' ? 'Intelligence Core' : 'Authorized User' }}
                            </span>
                        </div>
                        
                        <div class="prose prose-xl prose-slate dark:prose-invert max-w-none text-[19px] leading-relaxed 
                            {{ $message['role'] === 'assistant' ? 'text-gray-800 dark:text-gray-200' : 'text-gray-900 dark:text-white font-medium' }}"
                            x-data="{
                                content: @js(\Illuminate\Support\Str::markdown($message['content'])),
                                isLatest: @js($index === count($messages) - 1 && $message['role'] === 'assistant'),
                                displayedContent: '',
                                init() {
                                    if (!this.isLatest) {
                                        this.displayedContent = this.content;
                                        return;
                                    }
                                    let i = 0;
                                    const interval = setInterval(() => {
                                        this.displayedContent = this.content.substring(0, i++);
                                        if (i > this.content.length) clearInterval(interval);
                                    }, 5);
                                }
                            }"
                        >
                            <div x-html="displayedContent"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Loading Indicator -->
        <div wire:loading wire:target="submit" class="py-10 bg-gray-50/50 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5 animate-fade-in">
            <div class="max-w-full mx-auto px-6 sm:px-12 flex gap-8">
                <div class="w-10 h-10 rounded-xl bg-primary-600/10 flex items-center justify-center">
                    <x-filament::icon icon="heroicon-o-sparkles" class="w-6 h-6 text-primary-500 animate-pulse" />
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-[bounce_1s_infinite_0ms]"></span>
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-[bounce_1s_infinite_200ms]"></span>
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-[bounce_1s_infinite_400ms]"></span>
                </div>
            </div>
        </div>

        <!-- Visibility Spacer -->
        <div class="h-32 w-full flex-shrink-0"></div>
    </div>

    <!-- Enhanced Search Bar (Larger & Glass Effect) -->
    <div class="px-6 sm:px-12 pb-6 pt-4 bg-transparent mt-auto">
        <form wire:submit="submit" class="max-w-full mx-auto w-full group">
            <div class="relative flex items-center bg-white/60 dark:bg-gray-800/40 backdrop-blur-3xl rounded-[2.5rem] px-6 py-3 ring-1 ring-inset ring-white/20 dark:ring-white/10 focus-within:ring-2 focus-within:ring-primary-500 focus-within:shadow-[0_0_60px_-10px_rgba(var(--primary-600),0.3)] transition-all duration-700 shadow-2xl">
                <!-- Inner Glow -->
                <div class="absolute inset-0 bg-gradient-to-tr from-primary-500/5 to-indigo-500/5 pointer-events-none rounded-[3rem]"></div>
                
                <!-- Action Tools -->
                <div class="hidden sm:flex items-center gap-2 mr-6">
                    <x-filament::icon-button
                        icon="heroicon-m-plus-circle"
                        color="primary"
                        label="New Task"
                        tooltip="Create New Record"
                        size="lg"
                    />
                    <x-filament::icon-button
                        icon="heroicon-m-microphone"
                        color="gray"
                        label="Voice Input"
                        tooltip="Voice Command"
                        size="lg"
                    />
                    <div class="h-8 w-px bg-gray-200 dark:bg-white/10 mx-2"></div>
                </div>

                <!-- Main Text Input -->
                <input 
                    wire:model="prompt" 
                    type="text" 
                    placeholder="Type a command or ask a question..."
                    class="flex-1 bg-white/50 dark:bg-white/5 border-0 focus:ring-0 text-gray-900 dark:text-white text-lg py-2 px-6 rounded-2xl placeholder:text-gray-400 dark:placeholder:text-gray-500 outline-none font-medium"
                    autocomplete="off"
                    autofocus
                >

                <!-- Send Button -->
                <button 
                    type="submit" 
                    class="ml-6 p-5 bg-gradient-to-tr from-primary-600 to-indigo-600 text-white rounded-[2rem] hover:scale-105 active:scale-95 transition-all shadow-xl shadow-primary-500/20 disabled:opacity-50"
                    wire:loading.attr="disabled"
                >
                    <x-filament::icon icon="heroicon-s-paper-airplane" class="w-7 h-7" wire:loading.remove wire:target="submit" />
                    <x-filament::icon icon="heroicon-m-arrow-path" class="w-7 h-7 animate-spin" wire:loading wire:target="submit" />
                </button>
            </div>
            
            <!-- Privacy Footer -->
            <div class="flex items-center justify-center mt-6 gap-6 px-4">
                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] flex items-center gap-2">
                    <x-filament::icon icon="heroicon-s-shield-check" class="w-4 h-4 text-emerald-500" />
                    Your data is processed locally. No external APIs are used. Privacy is guaranteed.
                </span>
            </div>
        </form>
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
        .dark #gemini-chat-container {
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }
        #gemini-chat-container::-webkit-scrollbar {
            width: 6px;
        }
        #gemini-chat-container::-webkit-scrollbar-track {
            background: transparent;
        }
        #gemini-chat-container::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.1);
            border-radius: 20px;
            transition: background 0.3s ease;
        }
        #gemini-chat-container:hover::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.2);
        }
        .dark #gemini-chat-container::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
        }
        .dark #gemini-chat-container:hover::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
        }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slide-in-from-bottom-8 { from { transform: translateY(2rem); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes zoom-in { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .animate-in { animation: fade-in 0.5s ease-out, slide-in-from-bottom-8 0.5s ease-out; }

        /* Premium Table Styling */
        .prose table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-radius: 0.75rem;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .dark .prose table {
            border-color: rgba(255, 255, 255, 0.05);
        }
        .prose th {
            background-color: rgba(0, 0, 0, 0.02);
            padding: 0.75rem 1rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .dark .prose th {
            background-color: rgba(255, 255, 255, 0.02);
            border-color: rgba(255, 255, 255, 0.05);
        }
        .prose td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        }
        .dark .prose td {
            border-color: rgba(255, 255, 255, 0.03);
        }
        .prose tr:last-child td {
            border-bottom: none;
        }
        .prose p {
            margin-top: 0.75rem;
            margin-bottom: 0.75rem;
            line-height: 1.8;
        }
        .prose strong {
            color: inherit;
            font-weight: 700;
        }
    </style>
</div>
@endif
</div>
