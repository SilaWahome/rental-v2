<?php

namespace App\Filament\Pages;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Carbon\Carbon;

class CompanyFinancials extends Page implements HasForms
{
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static string | \UnitEnum | null $navigationGroup = 'Finance';
    protected static ?string $navigationLabel = 'Company Financials';
    protected static ?string $title = 'Company Financials';
    protected static ?string $slug = 'company-financials';

    protected string $view = 'filament.pages.company-financials';

    public $gross_rent_collected = 0;
    public $expenses = 0;
    public $net_profit = 0;
    public $taxable_income = 0;
    public $tax_due = 0;
    public $tax_band_applied = '';
    
    // Filter properties
    public $timeline = 'yearly';
    public $selected_year;
    public $selected_month;
    public $selected_quarter;
    public $selected_half;
    public $data_found = true;
    public $data = [];

    public function mount()
    {
        $this->selected_year = now()->year;
        $this->selected_month = now()->month;
        $this->selected_quarter = ceil(now()->month / 3);
        $this->selected_half = now()->month <= 6 ? 1 : 2;
        
        $this->form->fill([
            'timeline' => $this->timeline,
            'selected_year' => $this->selected_year,
            'selected_month' => $this->selected_month,
            'selected_quarter' => $this->selected_quarter,
            'selected_half' => $this->selected_half,
        ]);

        $this->calculateFinances();
    }

    protected function getAvailableYears(): array
    {
        $paymentYears = Payment::selectRaw('YEAR(created_at) as year')->pluck('year')->toArray();
        $expenseYears = Expense::selectRaw('YEAR(entry_date) as year')->pluck('year')->toArray();
        $years = array_unique(array_merge($paymentYears, $expenseYears, [now()->year]));
        rsort($years);
        return array_combine($years, $years);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Grid::make(4)
                    ->schema([
                        Select::make('timeline')
                            ->options([
                                'monthly' => 'Monthly',
                                'quarterly' => 'Quarterly',
                                'bi-annually' => 'Bi-annually',
                                'yearly' => 'Yearly',
                                'all_time' => 'All-time',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn () => $this->calculateFinances()),
                        
                        Select::make('selected_year')
                            ->label('Year')
                            ->options($this->getAvailableYears())
                            ->required(fn ($get) => $get('timeline') !== 'all_time')
                            ->visible(fn ($get) => $get('timeline') !== 'all_time')
                            ->live()
                            ->afterStateUpdated(fn () => $this->calculateFinances()),

                        Select::make('selected_month')
                            ->label('Month')
                            ->options([
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                            ])
                            ->visible(fn ($get) => $get('timeline') === 'monthly')
                            ->required(fn ($get) => $get('timeline') === 'monthly')
                            ->live()
                            ->afterStateUpdated(fn () => $this->calculateFinances()),

                        Select::make('selected_quarter')
                            ->label('Quarter')
                            ->options([
                                1 => 'Q1 (Jan - Mar)',
                                2 => 'Q2 (Apr - Jun)',
                                3 => 'Q3 (Jul - Sep)',
                                4 => 'Q4 (Oct - Dec)',
                            ])
                            ->visible(fn ($get) => $get('timeline') === 'quarterly')
                            ->required(fn ($get) => $get('timeline') === 'quarterly')
                            ->live()
                            ->afterStateUpdated(fn () => $this->calculateFinances()),

                        Select::make('selected_half')
                            ->label('Half')
                            ->options([
                                1 => 'H1 (Jan - Jun)',
                                2 => 'H2 (Jul - Dec)',
                            ])
                            ->visible(fn ($get) => $get('timeline') === 'bi-annually')
                            ->required(fn ($get) => $get('timeline') === 'bi-annually')
                            ->live()
                            ->afterStateUpdated(fn () => $this->calculateFinances()),
                    ])
            ]);
    }

    public function calculateFinances()
    {
        $data = $this->form->getState();
        $this->timeline = $data['timeline'];
        
        if ($this->timeline === 'all_time') {
            $startDate = Carbon::create(1900, 1, 1)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } else {
            $this->selected_year = $data['selected_year'];
            $startDate = Carbon::createFromDate($this->selected_year, 1, 1)->startOfDay();
            $endDate = Carbon::createFromDate($this->selected_year, 12, 31)->endOfDay();

            if ($this->timeline === 'monthly') {
                $this->selected_month = $data['selected_month'];
                $startDate = Carbon::createFromDate($this->selected_year, $this->selected_month, 1)->startOfMonth();
                $endDate = $startDate->copy()->endOfMonth();
            } elseif ($this->timeline === 'quarterly') {
                $this->selected_quarter = $data['selected_quarter'];
                $month = ($this->selected_quarter - 1) * 3 + 1;
                $startDate = Carbon::createFromDate($this->selected_year, $month, 1)->startOfMonth();
                $endDate = $startDate->copy()->addMonths(2)->endOfMonth();
            } elseif ($this->timeline === 'bi-annually') {
                $this->selected_half = $data['selected_half'];
                $month = ($this->selected_half - 1) * 6 + 1;
                $startDate = Carbon::createFromDate($this->selected_year, $month, 1)->startOfMonth();
                $endDate = $startDate->copy()->addMonths(5)->endOfMonth();
            }
        }

        $this->gross_rent_collected = Payment::whereBetween('created_at', [$startDate, $endDate])->sum('amount');
        $this->expenses = Expense::whereBetween('entry_date', [$startDate, $endDate])->sum('amount');
        
        $this->data_found = ($this->gross_rent_collected > 0 || $this->expenses > 0);
        
        $this->net_profit = $this->gross_rent_collected - $this->expenses;
        
        $settings = Setting::first() ?? new Setting(['tax_type' => 'individual', 'currency' => 'UGX']);
        $taxType = $settings->tax_type ?? 'individual';
        $isKenyan = (strtoupper($settings->currency ?? '') === 'KES');

        if ($isKenyan) {
            if ($taxType === 'individual') {
                $this->taxable_income = $this->gross_rent_collected;
                $this->tax_due = $this->taxable_income * 0.075;
                $this->tax_band_applied = "7.5% MRI (Kenyan Residential Rental Income Tax)";
            } else {
                $expenseCap = $this->gross_rent_collected * 0.50;
                $deductibleExpenses = min($this->expenses, $expenseCap);
                $this->taxable_income = max(0, $this->gross_rent_collected - $deductibleExpenses);
                $this->tax_due = $this->taxable_income * 0.30;
                $this->tax_band_applied = "30% Company Tax (50% expense cap)";
            }
        } else {
            if ($taxType === 'individual') {
                $threshold = 2820000;
                $this->taxable_income = max(0, $this->gross_rent_collected - $threshold);
                $this->tax_due = $this->taxable_income * 0.12;
                if ($this->gross_rent_collected <= $threshold) {
                    $this->tax_band_applied = "0% (below threshold)";
                } else {
                    $this->tax_band_applied = "12% (above USh 2,820,000)";
                }
            } else {
                $expenseCap = $this->gross_rent_collected * 0.50;
                $deductibleExpenses = min($this->expenses, $expenseCap);
                $this->taxable_income = max(0, $this->gross_rent_collected - $deductibleExpenses);
                $this->tax_due = $this->taxable_income * 0.30;
                $this->tax_band_applied = "30% Company Tax (50% expense cap)";
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_pdf')
                ->label('Export as PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->action('exportPdf'),
        ];
    }

    public function exportPdf()
    {
        $setting = Setting::first();
        $periodLabel = match($this->timeline) {
            'monthly' => Carbon::createFromDate($this->selected_year, $this->selected_month, 1)->format('F Y'),
            'quarterly' => "Q{$this->selected_quarter} {$this->selected_year}",
            'bi-annually' => "H{$this->selected_half} {$this->selected_year}",
            'all_time' => 'All-time Record',
            default => "Year {$this->selected_year}",
        };

        $data = [
            'gross_rent_collected' => $this->gross_rent_collected,
            'expenses' => $this->expenses,
            'net_profit' => $this->net_profit,
            'taxable_income' => $this->taxable_income,
            'tax_due' => $this->tax_due,
            'tax_band_applied' => $this->tax_band_applied,
            'year' => $this->selected_year,
            'period_label' => $periodLabel,
            'setting' => $setting,
        ];

        $pdf = Pdf::loadView('pdf.finance-report', $data);
        return response()->streamDownload(fn () => print($pdf->output()), "Finance_Report_{$periodLabel}.pdf");
    }
}
