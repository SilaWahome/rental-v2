<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\WaterGarbage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Model;

class TenantArrearsWidget extends TableWidget
{
    public ?Model $record = null; // Passed from ViewTenant page

    protected static ?string $heading = 'Tenant Arrears & Outstanding Invoices';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $tenant = $this->record ?: auth('tenant')->user();

        if (!$tenant || !$tenant instanceof Tenant) {
            return $table->query(Invoice::query()->whereRaw('1=0'));
        }

        return $table
            ->query(
                Invoice::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['unpaid', 'partial'])
            )
            ->columns([
                TextColumn::make('month')
                    ->label('Month')
                    ->weight('bold'),
                TextColumn::make('year')
                    ->label('Year'),
                TextColumn::make('amount')
                    ->label('Rent Expected')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('utilities_amount')
                    ->label('Utilities')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->getUtilities()?->total_amount ?? 0;
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Expected')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('gray'),
                TextColumn::make('paid')
                    ->label('Paid')
                    ->getStateUsing(fn (Invoice $record) => $record->total_paid)
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('success'),
                TextColumn::make('balance')
                    ->label('Arrears Balance')
                    ->getStateUsing(function (Invoice $record) {
                        $totalPaid = $record->total_paid;
                        $totalDue = $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                        return max(0, $totalDue - $totalPaid);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('danger')
                    ->weight('bold'),
            ])
            ->defaultSort('created_at', 'asc')
            ->paginated(false);
    }
}
