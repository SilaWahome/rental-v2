<?php

namespace App\Filament\Pages;

use App\Models\Location;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;
use UnitEnum;
use BackedEnum;

class LocationReports extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static string | \UnitEnum | null $navigationGroup = 'Financial';
    protected static ?string $navigationLabel = 'Financial Statements & Reports';
    protected static ?string $title = 'Financial Statements & Reports';
    protected static ?string $slug = 'financial-reports';

    protected string $view = 'filament.pages.location-reports';

    public $month;
    public $year;
    public $location_id;
    public $tenant_id;

    public function mount()
    {
        $this->month = now()->format('m');
        $this->year = now()->year;
        
        $this->form->fill([
            'month' => $this->month,
            'year' => $this->year,
            'location_id' => null,
            'tenant_id' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make(4)
                    ->schema([
                        Select::make('month')
                            ->options([
                                '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                                '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                                '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
                            ])
                            ->required(),
                        
                        Select::make('year')
                            ->options(function () {
                                $years = Invoice::distinct()->pluck('year')->sortDesc()->toArray();
                                if (empty($years)) $years = [now()->year];
                                return array_combine($years, $years);
                            })
                            ->required(),

                        Select::make('location_id')
                            ->label('Filter Location')
                            ->options(Location::pluck('name', 'id'))
                            ->placeholder('All Locations'),

                        Select::make('tenant_id')
                            ->label('Filter Tenant')
                            ->options(Tenant::pluck('name', 'id'))
                            ->placeholder('All Tenants')
                            ->searchable(),
                    ])
            ]);
    }

    public function getReportQuery(): Builder
    {
        return Invoice::query()
            ->when($this->month, fn ($q) => $q->where('month', $this->month))
            ->when($this->year, fn ($q) => $q->where('year', $this->year))
            ->when($this->location_id, function ($q) {
                $q->whereHas('tenant', function ($t) {
                    $t->whereHas('house', function ($h) {
                        $h->where('location_id', $this->location_id);
                    });
                });
            })
            ->when($this->tenant_id, fn ($q) => $q->where('tenant_id', $this->tenant_id));
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getReportQuery())
            ->columns([
                TextColumn::make('tenant.name')
                    ->label('Tenant')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tenant.house.location.name')
                    ->label('Location')
                    ->sortable(),
                TextColumn::make('tenant.house.house_number')
                    ->label('House')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Expected (Rent)')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->sortable(),
                TextColumn::make('total_paid')
                    ->label('Actually Paid')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->getStateUsing(fn (Invoice $record) => $record->total_paid),
                TextColumn::make('excess')
                    ->label('Excess / Bal')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->getStateUsing(fn (Invoice $record) => $record->total_paid - $record->amount)
                    ->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')),
                TextColumn::make('notes')
                    ->label('Explanation/Comments')
                    ->limit(50)
                    ->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->headerActions([
                Action::make('tax_report')
                    ->label('Export Tax Report')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action('exportTaxReport'),
            ])
            ->actions([
                Action::make('statement')
                    ->label('Statement')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->action(fn (Invoice $record) => $this->downloadStatement($record)),
            ]);
    }

    public function refreshData()
    {
        $data = $this->form->getState();
        $this->month = $data['month'];
        $this->year = $data['year'];
        $this->location_id = $data['location_id'];
        $this->tenant_id = $data['tenant_id'];
    }

    public function exportTaxReport()
    {
        $records = $this->getReportQuery()->get();
        $settings = Setting::first() ?? new Setting(['tax_type' => 'individual']);
        
        $totalCollected = $records->sum('total_paid');
        $taxType = $settings->tax_type ?? 'individual';
        $taxAmount = 0;
        $expenses = 0;
        $taxableIncome = 0;

        $isKenyan = (strtoupper($settings->currency ?? '') === 'KES');

        if ($isKenyan) {
            if ($taxType === 'individual') {
                $taxableIncome = $totalCollected;
                $taxAmount = $taxableIncome * 0.075;
            } else {
                $expenses = \App\Models\Expense::whereMonth('entry_date', $this->month)
                    ->whereYear('entry_date', $this->year)
                    ->sum('amount');
                $expenseCap = $totalCollected * 0.50;
                $deductibleExpenses = min($expenses, $expenseCap);
                $taxableIncome = max(0, $totalCollected - $deductibleExpenses);
                $taxAmount = $taxableIncome * 0.30;
            }
        } else {
            if ($taxType === 'individual') {
                // Annual threshold: 2,820,000. Monthly: 235,000
                $monthlyThreshold = 2820000 / 12;
                $taxableIncome = max(0, $totalCollected - $monthlyThreshold);
                $taxAmount = $taxableIncome * 0.12;
            } else {
                // Company: 30% tax, expenses capped at 50% of gross
                $expenses = \App\Models\Expense::whereMonth('entry_date', $this->month)
                    ->whereYear('entry_date', $this->year)
                    ->sum('amount');
                $expenseCap = $totalCollected * 0.50;
                $deductibleExpenses = min($expenses, $expenseCap);
                $taxableIncome = max(0, $totalCollected - $deductibleExpenses);
                $taxAmount = max(0, $taxableIncome * 0.30);
            }
        }

        $pdf = Pdf::loadView('pdf.tax-report', [
            'records' => $records,
            'total_collected' => $totalCollected,
            'settings' => $settings,
            'month' => $this->month,
            'year' => $this->year,
            'tax_type' => $taxType,
            'tax_amount' => $taxAmount,
            'expenses' => $expenses,
            'taxable_income' => $taxableIncome,
            'timestamp' => now()->toDateTimeString(),
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "Tax_Report_{$this->month}_{$this->year}.pdf"
        );
    }

    public function downloadStatement(Invoice $record)
    {
        $settings = Setting::first();
        $pdf = Pdf::loadView('pdf.tenant-statement', [
            'invoice' => $record,
            'settings' => $settings,
            'timestamp' => now()->toDateTimeString(),
        ]);

        $tenantName = $record->tenant?->name ?? 'Tenant';
        return response()->streamDownload(
            fn () => print($pdf->output()),
            "Statement_{$tenantName}_{$this->month}_{$this->year}.pdf"
        );
    }
}
