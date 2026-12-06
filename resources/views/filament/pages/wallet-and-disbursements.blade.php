<x-filament-panels::page>
    @php($f = $this->financials)

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="p-5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-gray-500">Gross Collected (ioTec)</p>
            <p class="text-2xl font-bold mt-1">UGX {{ number_format($f['gross_collected'], 2) }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-gray-500">Platform Fee Retained (10%)</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">UGX {{ number_format($f['platform_fees'], 2) }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-gray-500">Withdrawn / Pending</p>
            <p class="text-2xl font-bold mt-1">UGX {{ number_format($f['total_disbursed'], 2) }}</p>
        </div>
        <div class="p-5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-800 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-emerald-700 dark:text-emerald-300 font-semibold">Withdrawable Balance (90%)</p>
            <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300 mt-1">UGX {{ number_format($f['withdrawable'], 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="p-6 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <h3 class="text-lg font-semibold mb-4">Withdraw to Mobile Money (ioTec Pay)</h3>
            <form wire:submit.prevent="withdraw" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Mobile Money Number</label>
                    <input type="text" wire:model="recipient_phone" placeholder="e.g. 0772123456 or 256772123456" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required>
                    @error('recipient_phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Recipient Name</label>
                    <input type="text" wire:model="recipient_name" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required>
                    @error('recipient_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Amount (UGX)</label>
                    <input type="number" step="100" min="1000" max="{{ $f['withdrawable'] }}" wire:model="amount" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required>
                    <p class="text-xs text-gray-500 mt-1">Max withdrawable: UGX {{ number_format($f['withdrawable'], 2) }}</p>
                    @error('amount') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Notes (optional)</label>
                    <input type="text" wire:model="notes" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                </div>
                <x-filament::button type="submit" color="success">
                    Disburse to Mobile Money
                </x-filament::button>
            </form>
        </div>

        <div class="p-6 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <h3 class="text-lg font-semibold mb-4">Recent Disbursements</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-gray-500 border-b dark:border-gray-800">
                        <tr>
                            <th class="py-2">Reference</th>
                            <th class="py-2">Phone</th>
                            <th class="py-2">Amount</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-800">
                        @forelse($this->recentDisbursements as $item)
                            <tr>
                                <td class="py-2 font-mono text-xs">{{ $item->reference }}</td>
                                <td class="py-2">{{ $item->recipient_phone }}</td>
                                <td class="py-2 font-semibold">UGX {{ number_format($item->amount, 2) }}</td>
                                <td class="py-2 uppercase text-xs">{{ $item->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500">No disbursements yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
