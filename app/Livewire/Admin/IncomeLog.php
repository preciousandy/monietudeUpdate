<?php

namespace App\Livewire\Admin;

use App\Helpers\SettingHelper;
use App\Models\GatewayTransaction;
use App\Models\Setting;
use App\Models\Transfer;
use App\Services\PalmPayService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class IncomeLog extends Component
{
    use LivewireAlert;

    // Period filters
    public $period = 'this_month'; // today, this_week, this_month, last_month, all_time, custom_month
    public $selectedMonth = '';
    public $availableMonths = [];

    // Table filters
    public $direction = 'all'; // all, in, out
    public $outcome = 'all'; // all, gaining, losing, breakeven
    public $search = '';
    public $page = 1;
    public $perPage = 25;

    // Editable PalmPay Tariff Rates
    public $showTariffConfig = false;
    public $palmpayVaPercentage = 0.35;
    public $palmpayVaFixed = 0;
    public $palmpayVaCap = 25;
    public $palmpayCardPercentage = 1.2;
    public $palmpayCardFixed = 0;
    public $palmpayCardCap = 2000;
    public $palmpayPayoutFixed = 10;
    public $palmpayPayoutPercentage = 0;

    public function mount()
    {
        $this->selectedMonth = Carbon::now()->format('Y-m');
        $this->loadTariffSettings();
        $this->loadAvailableMonths();
    }

    private function loadTariffSettings(): void
    {
        $this->palmpayVaPercentage = (float) SettingHelper::get(SettingHelper::PALMPAY_VA_PERCENTAGE_FEE, 0.35);
        $this->palmpayVaFixed = (float) SettingHelper::get(SettingHelper::PALMPAY_VA_FIXED_FEE, 0);
        $this->palmpayVaCap = (float) SettingHelper::get(SettingHelper::PALMPAY_VA_FEE_CAP, 25);
        $this->palmpayCardPercentage = (float) SettingHelper::get(SettingHelper::PALMPAY_CARD_PERCENTAGE_FEE, 1.2);
        $this->palmpayCardFixed = (float) SettingHelper::get(SettingHelper::PALMPAY_CARD_FIXED_FEE, 0);
        $this->palmpayCardCap = (float) SettingHelper::get(SettingHelper::PALMPAY_CARD_FEE_CAP, 2000);
        $this->palmpayPayoutFixed = (float) SettingHelper::get(SettingHelper::PALMPAY_PAYOUT_FIXED_FEE, 10);
        $this->palmpayPayoutPercentage = (float) SettingHelper::get(SettingHelper::PALMPAY_PAYOUT_PERCENTAGE_FEE, 0);
    }

    private function loadAvailableMonths(): void
    {
        $gwMonths = GatewayTransaction::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
            ->whereNotNull('created_at')
            ->distinct()
            ->pluck('ym')
            ->toArray();

        $tfMonths = Transfer::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
            ->whereNotNull('created_at')
            ->distinct()
            ->pluck('ym')
            ->toArray();

        $defaultMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $defaultMonths[] = Carbon::now()->subMonths($i)->format('Y-m');
        }

        $allMonths = array_values(array_unique(array_merge($gwMonths, $tfMonths, $defaultMonths)));
        rsort($allMonths);

        foreach ($allMonths as $ym) {
            try {
                $this->availableMonths[$ym] = Carbon::createFromFormat('Y-m', $ym)->format('F Y');
            } catch (\Throwable $e) {
                $this->availableMonths[$ym] = $ym;
            }
        }
    }

    public function setPeriod(string $preset): void
    {
        $this->period = $preset;
        if ($preset === 'this_month') {
            $this->selectedMonth = Carbon::now()->format('Y-m');
        } elseif ($preset === 'last_month') {
            $this->selectedMonth = Carbon::now()->subMonth()->format('Y-m');
        }
        $this->page = 1;
    }

    public function updatedSelectedMonth(): void
    {
        $this->period = 'custom_month';
        $this->page = 1;
    }

    public function updatedDirection(): void
    {
        $this->page = 1;
    }

    public function updatedOutcome(): void
    {
        $this->page = 1;
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function gotoPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    public function refreshPalmpayBalance(): void
    {
        $bal = (new PalmPayService())->queryMerchantBalance(null, true);
        if (($bal['source'] ?? null) === 'palmpay_api') {
            $this->alert('success', 'PalmPay balance synced: Total ₦' . number_format((float) $bal['total_balance'], 2));
        } else {
            $this->alert('warning', 'PalmPay sync fallback: ' . ($bal['error'] ?? 'Could not reach PalmPay API'));
        }
    }

    public function saveTariffSettings(): void
    {
        $this->validate([
            'palmpayVaPercentage' => 'required|numeric|min:0|max:100',
            'palmpayVaFixed' => 'required|numeric|min:0',
            'palmpayVaCap' => 'required|numeric|min:0',
            'palmpayCardPercentage' => 'required|numeric|min:0|max:100',
            'palmpayCardFixed' => 'required|numeric|min:0',
            'palmpayCardCap' => 'required|numeric|min:0',
            'palmpayPayoutFixed' => 'required|numeric|min:0',
            'palmpayPayoutPercentage' => 'required|numeric|min:0|max:100',
        ]);

        $pairs = [
            SettingHelper::PALMPAY_VA_PERCENTAGE_FEE => [$this->palmpayVaPercentage, SettingHelper::TYPE_PERCENTAGE],
            SettingHelper::PALMPAY_VA_FIXED_FEE => [$this->palmpayVaFixed, SettingHelper::TYPE_FIXED],
            SettingHelper::PALMPAY_VA_FEE_CAP => [$this->palmpayVaCap, SettingHelper::TYPE_FIXED],
            SettingHelper::PALMPAY_CARD_PERCENTAGE_FEE => [$this->palmpayCardPercentage, SettingHelper::TYPE_PERCENTAGE],
            SettingHelper::PALMPAY_CARD_FIXED_FEE => [$this->palmpayCardFixed, SettingHelper::TYPE_FIXED],
            SettingHelper::PALMPAY_CARD_FEE_CAP => [$this->palmpayCardCap, SettingHelper::TYPE_FIXED],
            SettingHelper::PALMPAY_PAYOUT_FIXED_FEE => [$this->palmpayPayoutFixed, SettingHelper::TYPE_FIXED],
            SettingHelper::PALMPAY_PAYOUT_PERCENTAGE_FEE => [$this->palmpayPayoutPercentage, SettingHelper::TYPE_PERCENTAGE],
        ];

        foreach ($pairs as $key => [$val, $type]) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $val, 'type' => $type]
            );
        }

        $this->showTariffConfig = false;
        $this->alert('success', 'PalmPay tariff rates saved and Income Log recalculated.');
    }

    protected function getDateRange(): array
    {
        $now = Carbon::now();
        switch ($this->period) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Today'];
            case 'this_week':
                return [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'This Week'];
            case 'last_month':
                $last = $now->copy()->subMonth();
                return [$last->copy()->startOfMonth(), $last->copy()->endOfMonth(), $last->format('F Y')];
            case 'custom_month':
                try {
                    $m = Carbon::createFromFormat('Y-m', $this->selectedMonth);
                    return [$m->copy()->startOfMonth(), $m->copy()->endOfMonth(), $m->format('F Y')];
                } catch (\Throwable $e) {
                    return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), $now->format('F Y')];
                }
            case 'all_time':
                return [Carbon::create(2020, 1, 1), $now->copy()->endOfDay(), 'All Time'];
            case 'this_month':
            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), $now->format('F Y')];
        }
    }

    /**
     * Extract an exact PalmPay provider fee (in NGN) from webhook/response metadata if present.
     */
    private function extractExactProviderFee(?array $payload, bool $payloadInKobo = true): ?float
    {
        if (!is_array($payload) || empty($payload)) {
            return null;
        }

        $candidates = [
            data_get($payload, 'fee'),
            data_get($payload, 'serviceFee'),
            data_get($payload, 'chargeFee'),
            data_get($payload, 'merchantFee'),
            data_get($payload, 'orderFee'),
            data_get($payload, 'data.fee'),
            data_get($payload, 'data.serviceFee'),
            data_get($payload, 'data.chargeFee'),
            data_get($payload, 'raw.data.fee'),
            data_get($payload, 'webhook.fee'),
            data_get($payload, 'webhook.serviceFee'),
            data_get($payload, 'status_check.raw.data.fee'),
        ];

        foreach ($candidates as $rawFee) {
            if ($rawFee !== null && $rawFee !== '' && is_numeric($rawFee)) {
                $val = (float) $rawFee;
                if ($val >= 0) {
                    return $payloadInKobo ? round($val / 100, 2) : round($val, 2);
                }
            }
        }

        return null;
    }

    private function estimatePalmPayCollectionFee(float $amountNgn, string $method): float
    {
        $isCard = strtolower($method) === 'card';
        $pct = $isCard ? (float) $this->palmpayCardPercentage : (float) $this->palmpayVaPercentage;
        $fixed = $isCard ? (float) $this->palmpayCardFixed : (float) $this->palmpayVaFixed;
        $cap = $isCard ? (float) $this->palmpayCardCap : (float) $this->palmpayVaCap;

        $fee = ($amountNgn * ($pct / 100)) + $fixed;
        if ($cap > 0 && $fee > $cap) {
            $fee = $cap;
        }

        return round(max(0.0, $fee), 2);
    }

    private function estimatePalmPayPayoutFee(float $amountNgn): float
    {
        $fee = ($amountNgn * ((float) $this->palmpayPayoutPercentage / 100)) + (float) $this->palmpayPayoutFixed;
        return round(max(0.0, $fee), 2);
    }

    public function render()
    {
        [$startDate, $endDate, $periodLabel] = $this->getDateRange();

        $entries = collect();

        // 1. MONEY IN: Successful / Paid Gateway Collections
        $collections = GatewayTransaction::with('merchant:id,first_name,last_name,email,company_name')
            ->where(function ($q) {
                $q->where('status', 'success')
                    ->orWhereNotNull('paid_at');
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('id')
            ->get();

        foreach ($collections as $tx) {
            $amountNgn = round(((float) $tx->amount) / 100, 2);
            $ourCharge = round(((float) $tx->fee) / 100, 2);

            $exactFee = $this->extractExactProviderFee($tx->raw_provider_webhook, true)
                ?? $this->extractExactProviderFee($tx->raw_provider_response, true);

            $methodRaw = strtolower((string) ($tx->method ?? 'transfer'));
            $isVa = str_starts_with((string) $tx->reference, 'VA_') || $methodRaw === 'virtual_account';
            $channelLabel = match (true) {
                $isVa => 'Virtual Account',
                $methodRaw === 'card' => 'Card Payment',
                $methodRaw === 'ussd' => 'USSD Payment',
                default => 'Dynamic Transfer',
            };

            if ($exactFee !== null) {
                $palmpayCharge = $exactFee;
                $feeSource = 'Exact';
            } else {
                $palmpayCharge = $this->estimatePalmPayCollectionFee($amountNgn, $methodRaw);
                $feeSource = 'Tariff';
            }

            $netProfit = round($ourCharge - $palmpayCharge, 2);
            $status = $netProfit > 0.005 ? 'gaining' : ($netProfit < -0.005 ? 'losing' : 'breakeven');

            $merchantName = $tx->merchant
                ? trim(($tx->merchant->first_name ?? '') . ' ' . ($tx->merchant->last_name ?? ''))
                : 'Merchant #' . $tx->merchant_id;

            $entries->push([
                'id' => 'IN-' . $tx->id,
                'direction' => 'in',
                'channel' => $channelLabel,
                'provider' => strtoupper((string) ($tx->provider ?: 'PALMPAY')),
                'date' => $tx->paid_at ?? $tx->created_at,
                'timestamp' => ($tx->paid_at ?? $tx->created_at)?->timestamp ?? 0,
                'merchant_id' => $tx->merchant_id,
                'merchant_hash_id' => $tx->merchant?->hash_id ?? $tx->merchant_id,
                'merchant_name' => $merchantName !== '' ? $merchantName : ('User #' . $tx->merchant_id),
                'merchant_email' => $tx->merchant?->email ?? '',
                'business_name' => $tx->merchant?->company_name ?? null,
                'reference' => (string) $tx->reference,
                'provider_ref' => (string) ($tx->palmpay_order_no ?: ($tx->provider_reference ?: '')),
                'amount' => $amountNgn,
                'our_charge' => $ourCharge,
                'palmpay_charge' => $palmpayCharge,
                'fee_source' => $feeSource,
                'net_profit' => $netProfit,
                'status' => $status,
                'charge_mode' => $tx->charge_mode ?? 'merchant',
            ]);
        }

        // 2. MONEY OUT: Successful Bank Transfers / Payouts
        $payouts = Transfer::with('user:id,first_name,last_name,email,company_name')
            ->where('status', Transfer::STATUS_SUCCESS)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('id')
            ->get();

        foreach ($payouts as $tf) {
            $amountNgn = round((float) $tf->amount, 2);
            $ourCharge = round((float) $tf->fee, 2);

            $provider = strtolower((string) data_get($tf->response_data, 'provider', 'palmpay'));
            $exactFee = $this->extractExactProviderFee(is_array($tf->response_data) ? $tf->response_data : null, $provider === 'palmpay');

            if ($exactFee !== null) {
                $palmpayCharge = $exactFee;
                $feeSource = 'Exact';
            } else {
                $palmpayCharge = $this->estimatePalmPayPayoutFee($amountNgn);
                $feeSource = 'Tariff';
            }

            $netProfit = round($ourCharge - $palmpayCharge, 2);
            $status = $netProfit > 0.005 ? 'gaining' : ($netProfit < -0.005 ? 'losing' : 'breakeven');

            $merchantName = $tf->user
                ? trim(($tf->user->first_name ?? '') . ' ' . ($tf->user->last_name ?? ''))
                : 'User #' . $tf->user_id;

            $entries->push([
                'id' => 'OUT-' . $tf->id,
                'direction' => 'out',
                'channel' => 'Bank Payout' . ($tf->bank_name ? ' (' . $tf->bank_name . ')' : ''),
                'provider' => strtoupper($provider ?: 'PALMPAY'),
                'date' => $tf->created_at,
                'timestamp' => $tf->created_at?->timestamp ?? 0,
                'merchant_id' => $tf->user_id,
                'merchant_hash_id' => $tf->user?->hash_id ?? $tf->user_id,
                'merchant_name' => $merchantName !== '' ? $merchantName : ('User #' . $tf->user_id),
                'merchant_email' => $tf->user?->email ?? '',
                'business_name' => $tf->user?->company_name ?? null,
                'reference' => (string) $tf->reference,
                'provider_ref' => (string) ($tf->transfer_id ?: ''),
                'amount' => $amountNgn,
                'our_charge' => $ourCharge,
                'palmpay_charge' => $palmpayCharge,
                'fee_source' => $feeSource,
                'net_profit' => $netProfit,
                'status' => $status,
                'charge_mode' => 'merchant',
            ]);
        }

        // Sort newest first
        $allEntries = $entries->sortByDesc('timestamp')->values();

        // Compute global period summaries (before table search/outcome filters)
        $inEntries = $allEntries->where('direction', 'in');
        $outEntries = $allEntries->where('direction', 'out');

        $summary = [
            'total_count' => $allEntries->count(),
            'in_count' => $inEntries->count(),
            'out_count' => $outEntries->count(),
            'in_volume' => round($inEntries->sum('amount'), 2),
            'out_volume' => round($outEntries->sum('amount'), 2),
            'in_our_charge' => round($inEntries->sum('our_charge'), 2),
            'in_palmpay_charge' => round($inEntries->sum('palmpay_charge'), 2),
            'in_net_profit' => round($inEntries->sum('net_profit'), 2),
            'out_our_charge' => round($outEntries->sum('our_charge'), 2),
            'out_palmpay_charge' => round($outEntries->sum('palmpay_charge'), 2),
            'out_net_profit' => round($outEntries->sum('net_profit'), 2),
            'total_our_charge' => round($allEntries->sum('our_charge'), 2),
            'total_palmpay_charge' => round($allEntries->sum('palmpay_charge'), 2),
            'total_net_profit' => round($allEntries->sum('net_profit'), 2),
            'gaining_count' => $allEntries->where('status', 'gaining')->count(),
            'losing_count' => $allEntries->where('status', 'losing')->count(),
            'breakeven_count' => $allEntries->where('status', 'breakeven')->count(),
            'total_loss_on_losing_txns' => round(abs($allEntries->where('status', 'losing')->sum('net_profit')), 2),
        ];

        $summary['margin_percent'] = $summary['total_our_charge'] > 0
            ? round(($summary['total_net_profit'] / $summary['total_our_charge']) * 100, 1)
            : 0.0;

        // Apply interactive table filters
        $filtered = $allEntries->filter(function (array $row) {
            if ($this->direction !== 'all' && $row['direction'] !== $this->direction) {
                return false;
            }
            if ($this->outcome !== 'all' && $row['status'] !== $this->outcome) {
                return false;
            }
            if (trim((string) $this->search) !== '') {
                $needle = strtolower(trim((string) $this->search));
                $haystack = strtolower(implode(' ', [
                    $row['merchant_name'],
                    $row['merchant_email'],
                    $row['business_name'] ?? '',
                    $row['reference'],
                    $row['provider_ref'],
                    $row['channel'],
                    $row['provider'],
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        })->values();

        // Paginate filtered entries
        $totalFiltered = $filtered->count();
        $totalPages = max(1, (int) ceil($totalFiltered / $this->perPage));
        $currentPage = min(max(1, (int) $this->page), $totalPages);
        $pagedEntries = $filtered->slice(($currentPage - 1) * $this->perPage, $this->perPage)->values();

        $palmpayBalance = (new PalmPayService())->queryMerchantBalance();

        return view('livewire.admin.income-log', [
            'periodLabel' => $periodLabel,
            'summary' => $summary,
            'entries' => $pagedEntries,
            'totalFiltered' => $totalFiltered,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'palmpayBalance' => $palmpayBalance,
        ])->extends('layouts.admin');
    }
}

