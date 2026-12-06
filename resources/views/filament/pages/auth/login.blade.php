@include('filament.custom-css')

<x-filament-panels::page.simple>

    <x-slot name="heading">
        @php
            $settings = \App\Models\Setting::first();
            $logoUrl = 'https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=amber&shade=500';
            
            if ($settings) {
                if ($settings->logo) {
                    $logoUrl = asset('storage/' . $settings->logo);
                } elseif ($settings->favicon) {
                    $logoUrl = asset('storage/' . $settings->favicon);
                }
            }
            
            $companyName = $settings->company_name ?? config('app.name');
        @endphp

        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img src="{{ $logoUrl }}" alt="{{ $companyName }}" class="mx-auto h-12 w-auto" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900 dark:text-white">Sign in to your account</h2>
        </div>
    </x-slot>

    <div class="sm:mx-auto sm:w-full sm:max-w-sm mt-10">
        <form wire:submit="authenticate" class="space-y-6">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm/6 font-medium text-gray-900 dark:text-gray-100">Email address</label>
                <div class="mt-2 text-left">
                    <input id="email" wire:model="data.email" type="email" required autocomplete="email" class="block w-full rounded-md bg-gray-50 dark:bg-white/5 px-3 py-1.5 text-base text-gray-900 dark:text-white outline-1 -outline-offset-1 outline-gray-300 dark:outline-white/10 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-[#d4af37] sm:text-sm/6 transition-colors @error('data.email') outline-red-500 @enderror" />
                    @error('data.email')
                        <p class="mt-2 text-xs font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm/6 font-medium text-gray-900 dark:text-gray-100">Password</label>
                    <div class="text-sm">
                        @if (filament()->hasPasswordReset())
                            <a href="{{ filament()->getRequestPasswordResetUrl() }}" class="font-semibold text-[#d4af37] hover:text-[#f3e5ab]">Forgot password?</a>
                        @endif
                    </div>
                </div>
                <div class="mt-2 text-left relative" x-data="{ showPassword: false }">
                    <input id="password" wire:model="data.password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" class="block w-full rounded-md bg-gray-50 dark:bg-white/5 px-3 py-1.5 pr-10 text-base text-gray-900 dark:text-white outline-1 -outline-offset-1 outline-gray-300 dark:outline-white/10 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-[#d4af37] sm:text-sm/6 transition-colors @error('data.password') outline-red-500 @enderror" />
                    <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-[#d4af37] focus:outline-none">
                        <svg x-show="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.106 0 2.15.176 3.125.498M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.125 18.125l2-2m-2 2l-2-2m2 2l2 2m-2-2l-2 2M3 3l18 18" />
                        </svg>
                    </button>
                    @error('data.password')
                        <p class="mt-2 text-xs font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Math Captcha — reads from Livewire component properties (captchaNum1, captchaNum2) -->
            <div>
                <label for="math_captcha" class="block text-sm/6 font-medium text-gray-900 dark:text-gray-100">
                    Security check: What is {{ $captchaNum1 }} + {{ $captchaNum2 }}?
                </label>
                <div class="mt-2 text-left">
                    <input id="math_captcha" wire:model="data.math_captcha" type="number" required autocomplete="off" placeholder="Enter your answer" class="block w-full rounded-md bg-gray-50 dark:bg-white/5 px-3 py-1.5 text-base text-gray-900 dark:text-white outline-1 -outline-offset-1 outline-gray-300 dark:outline-white/10 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-[#d4af37] sm:text-sm/6 transition-colors @error('data.math_captcha') outline-red-500 @enderror" />
                    @error('data.math_captcha')
                        <p class="mt-2 text-xs font-semibold text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit" wire:loading.attr="disabled" class="flex w-full justify-center rounded-md bg-[#d4af37] px-3 py-1.5 text-sm/6 font-semibold text-gray-900 shadow-sm hover:bg-[#f3e5ab] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#d4af37] transition-colors disabled:opacity-50">
                    <span wire:loading.remove wire:target="authenticate">Sign in</span>
                    <span wire:loading wire:target="authenticate">Verifying...</span>
                </button>
            </div>
        </form>
    </div>
</x-filament-panels::page.simple>
