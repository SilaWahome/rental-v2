<x-filament-panels::page>
    <div class="space-y-6">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <form wire:submit.prevent="refreshData" class="space-y-4">
                {{ $this->form }}
                
                <div class="flex justify-end">
                    <x-filament::button type="submit" icon="heroicon-o-check-circle" color="primary">
                        Filter Report (Okay)
                    </x-filament::button>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            {{ $this->table }}
        </div>
        
        <div class="p-5 bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500 rounded-r-lg">
            <div class="flex items-center gap-3">
                <x-heroicon-o-document-text class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                <div>
                    <h4 class="font-bold text-primary-900 dark:text-primary-100 italic">Statement Note</h4>
                    <p class="text-sm text-primary-700 dark:text-primary-300">
                        This report allows you to filter by specific location or tenant. Advance payments are highlighted in <span class="text-success-600 font-bold italic">green</span>, while outstanding balances are in <span class="text-danger-600 font-bold italic">red</span>. Use the "Statement" button to generate a detailed PDF for individual tenants.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
