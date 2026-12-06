@php
    $setting = \App\Models\Setting::first();
    $currency = $setting?->currency ?? 'USh';
    $isKenyan = strtoupper($currency) === 'KES';
    $taxType = $setting?->tax_type ?? 'individual';
@endphp
<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::card>
            {{ $this->form }}
        </x-filament::card>

        @if(!$data_found)
            <div class="p-4 bg-warning-50 border-l-4 border-warning-400 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400 rounded-md">
                <div class="flex items-center">
                    <x-heroicon-m-exclamation-triangle class="w-5 h-5 mr-3" />
                    <span>No financial records found for the selected timeline.</span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-filament::card>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Gross Rent Collected</span>
                    <span class="text-2xl font-bold text-success-600">{{ $currency }} {{ number_format($gross_rent_collected, 2) }}</span>
                    <span class="text-xs text-gray-400 mt-1">Period Total</span>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Total Expenses</span>
                    <span class="text-2xl font-bold text-danger-600">{{ $currency }} {{ number_format($expenses, 2) }}</span>
                    <span class="text-xs text-gray-400 mt-1">Period Total</span>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Net Profit</span>
                    <span class="text-2xl font-bold text-primary-600">{{ $currency }} {{ number_format($net_profit, 2) }}</span>
                    <span class="text-xs text-gray-400 mt-1">Before Tax</span>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Tax Due ({{ $isKenyan ? ($taxType === 'individual' ? '7.5%' : '30%') : ($taxType === 'individual' ? '12%' : '30%') }})</span>
                    <span class="text-2xl font-bold text-warning-600">{{ $currency }} {{ number_format($tax_due, 2) }}</span>
                    <span class="text-xs text-gray-400 mt-1">{{ $isKenyan ? 'MRI / Company Tax' : 'Above threshold' }}</span>
                </div>
            </x-filament::card>
        </div>

        <x-filament::section>
            <x-slot name="heading">
                Finance Calculation Criteria
            </x-slot>

            <div class="prose dark:prose-invert max-w-none">
                <p>The following rules and criteria are used to calculate the financial status and rental tax liability:</p>
                
                <ul class="list-disc pl-5 space-y-2">
                    <li><strong>Gross Rent Collected:</strong> The sum of all payments received from tenants within the selected period.</li>
                    @if($isKenyan)
                        @if($taxType === 'individual')
                            <li><strong>Taxable Income:</strong> 100% of gross rental income (no expenses are deductible).</li>
                            <li><strong>Tax Rate:</strong> Charged at a flat rate of <strong>7.5%</strong> MRI (Residential Rental Income Tax).</li>
                        @else
                            <li><strong>Taxable Income:</strong> Gross rental income less deductible expenses (expenses capped at 50% of gross rent).</li>
                            <li><strong>Tax Rate:</strong> Charged at a corporate rate of <strong>30%</strong>.</li>
                        @endif
                    @else
                        @if($taxType === 'individual')
                            <li><strong>Expenses:</strong> For individual tax purposes, <em>expenses are NOT deductible</em>.</li>
                            <li><strong>Taxable Income:</strong> The amount of gross rental income that exceeds the tax-free threshold.</li>
                            <li><strong>Tax-Free Threshold:</strong> The first <strong>USh 2,820,000</strong> of annual rental income is tax-free.</li>
                            <li><strong>Tax Rate:</strong> Any amount above the threshold is taxed at a flat rate of <strong>12%</strong>.</li>
                        @else
                            <li><strong>Taxable Income:</strong> Gross rental income less actual expenses (corporate status).</li>
                            <li><strong>Tax Rate:</strong> Charged at a corporate rate of <strong>30%</strong>.</li>
                        @endif
                    @endif
                    <li><strong>Net Profit:</strong> Calculated as <code>Gross Rent - Expenses</code> for reporting purposes only.</li>
                </ul>

                <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <h4 class="text-sm font-bold mb-2">Selected Period Calculation:</h4>
                    <p class="text-sm">
                        Total Rent: <strong>{{ $currency }} {{ number_format($gross_rent_collected, 2) }}</strong><br>
                        @if(!$isKenyan && $taxType === 'individual')
                            Threshold: <strong>USh 2,820,000.00</strong><br>
                        @elseif($isKenyan && $taxType === 'corporate')
                            Expense Cap (50%): <strong>{{ $currency }} {{ number_format($gross_rent_collected * 0.5, 2) }}</strong><br>
                        @endif
                        Taxable: <strong>{{ $currency }} {{ number_format($taxable_income, 2) }}</strong><br>
                        Tax: <strong>{{ $currency }} {{ number_format($tax_due, 2) }}</strong>
                    </p>
                </div>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
