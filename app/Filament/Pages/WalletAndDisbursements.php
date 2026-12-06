<?php

namespace App\Filament\Pages;

use App\Models\Client;
use App\Models\Disbursement;
use App\Models\IotechTransaction;
use App\Services\IotechService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletAndDisbursements extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-wallet';
    protected static ?string $navigationLabel = 'Wallet & Withdrawals';
    protected static ?string $title = 'Wallet & Mobile Money Withdrawals';
    protected string $view = 'filament.pages.wallet-and-disbursements';

    public string $recipient_phone = '';
    public string $recipient_name = '';
    public string $amount = '';
    public string $notes = '';

    public function mount(): void
    {
        $client = Filament::getTenant();
        if ($client instanceof Client) {
            $this->recipient_phone = (string) ($client->mobile_money_number ?? '');
            $this->recipient_name = (string) ($client->name ?? '');
        }
    }

    public function getFinancialsProperty(): array
    {
        $client = Filament::getTenant();
        $clientId = $client instanceof Client ? $client->id : null;

        $txQuery = IotechTransaction::where('status', 'completed');
        $disbQuery = Disbursement::whereIn('status', ['pending', 'completed']);

        if ($clientId) {
            $txQuery->where('client_id', $clientId);
            $disbQuery->where('client_id', $clientId);
        }

        $grossCollected = (float) $txQuery->sum('gross_amount');
        $platformFees = (float) $txQuery->sum('platform_fee');
        $netEarned = (float) $txQuery->sum('net_amount');
        $totalDisbursed = (float) $disbQuery->sum('amount');
        $withdrawable = max(0, round($netEarned - $totalDisbursed, 2));

        return [
            'gross_collected' => $grossCollected,
            'platform_fees' => $platformFees,
            'net_earned' => $netEarned,
            'total_disbursed' => $totalDisbursed,
            'withdrawable' => $withdrawable,
        ];
    }

    public function getRecentDisbursementsProperty()
    {
        $client = Filament::getTenant();
        $query = Disbursement::latest()->take(10);
        if ($client instanceof Client) {
            $query->where('client_id', $client->id);
        }
        return $query->get();
    }

    public function withdraw(IotechService $iotech): void
    {
        $this->validate([
            'recipient_phone' => 'required|string|min:9|max:20',
            'recipient_name' => 'required|string|max:120',
            'amount' => 'required|numeric|min:1000',
            'notes' => 'nullable|string|max:255',
        ]);

        $client = Filament::getTenant();
        $clientId = $client instanceof Client ? $client->id : null;
        $requestedAmount = round((float) $this->amount, 2);

        $disbursement = null;
        $error = null;

        DB::transaction(function () use ($clientId, $requestedAmount, &$disbursement, &$error) {
            $txQuery = IotechTransaction::where('status', 'completed')->lockForUpdate();
            $disbQuery = Disbursement::whereIn('status', ['pending', 'completed'])->lockForUpdate();

            if ($clientId) {
                $txQuery->where('client_id', $clientId);
                $disbQuery->where('client_id', $clientId);
            }

            $netEarned = (float) $txQuery->sum('net_amount');
            $totalDisbursed = (float) $disbQuery->sum('amount');
            $withdrawable = max(0, round($netEarned - $totalDisbursed, 2));

            if ($requestedAmount > $withdrawable) {
                $error = "Requested amount (UGX " . number_format($requestedAmount, 2) . ") exceeds your withdrawable balance of UGX " . number_format($withdrawable, 2) . " (after 10% platform fee).";
                return;
            }

            $disbursement = Disbursement::create([
                'reference' => 'DISB-' . Str::upper(Str::random(10)),
                'client_id' => $clientId,
                'user_id' => Auth::id(),
                'recipient_phone' => $this->recipient_phone,
                'recipient_name' => $this->recipient_name,
                'amount' => $requestedAmount,
                'currency' => 'UGX',
                'status' => 'pending',
                'notes' => $this->notes ?: 'Landlord Mobile Money Withdrawal',
            ]);
        });

        if ($error || !$disbursement) {
            Notification::make()->title('Withdrawal Denied')->body($error ?? 'Unable to create withdrawal.')->danger()->send();
            return;
        }

        $res = $iotech->disburse([
            'amount' => $requestedAmount,
            'currency' => 'UGX',
            'reference' => $disbursement->reference,
            'phone' => $this->recipient_phone,
            'name' => $this->recipient_name,
            'note' => $disbursement->notes,
        ]);

        if (!$res['success']) {
            $disbursement->update(['status' => 'failed', 'raw_response' => $res]);
            Notification::make()->title('Disbursement Failed')->body($res['message'] ?? 'ioTec rejected disbursement.')->danger()->send();
            return;
        }

        $disbursement->update([
            'iotech_transaction_id' => $res['transaction_id'] ?? null,
            'status' => $res['status'] ?? 'pending',
            'raw_response' => $res['raw'] ?? null,
        ]);

        if ($client instanceof Client) {
            $client->update([
                'mobile_money_number' => $this->recipient_phone,
            ]);
        }

        $this->amount = '';
        $this->notes = '';

        Notification::make()
            ->title('Disbursement Initiated')
            ->body("UGX " . number_format($requestedAmount, 2) . " sent to {$this->recipient_phone} (Ref: {$disbursement->reference}).")
            ->success()
            ->send();
    }
}
