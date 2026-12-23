<?php

namespace App\Livewire\Admin;

use App\Models\AjoContribution;
use App\Models\AjoContributionMember;
use App\Models\AjoContributionRound;
use App\Models\AjoSavings;
use App\Models\BuyFxOrder;
use App\Models\GroupSavings;
use App\Models\GroupSavingsMembers;
use App\Models\Holdings;
use App\Models\InternationalTransfer;
use App\Models\Kyc;
use App\Models\MultipleTransfer;
use App\Models\Savings;
use App\Models\SellFxOrder;
use App\Models\User;
use App\Models\UserTransaction;
use App\Services\MerchantReconciliationService;
use App\Services\PalmPayService;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalUsers;
    public $usersThisMonth;
    public $usersThisWeek;
    public $totalWalletBalance;
    public $OtpVerifiedUsers;
    public $kycVerifiedUsers;
    public $usersOnWeb;
    public $usersOnMobile;

    public $totalTransactions;
    public $totalTransactionsVolume;
    public $totalUsersThatMadeTransaction;
    public $transactionsThisMonth;
    public $transactionsThisWeek;
    public $transactionDates = [];
    public $dailyTransactions = [];
    public $dailyTransactionsVolume = [];



    public $totalBankTransfers;
    public $totalBankTransfersVolume;
    public $totalBankTransfersUsers;


    public $totalMonietudeTransfers;
    public $monietudeTransfersVolume;
    public $monietudeTransfersUsers;

    public $totalBillsTransactions;
    public $totalBillsTransactionsVolume;
    public $totalBillsTransactionsUsers;
    public $billsCategories = [
        UserTransaction::SOURCE_AIRTIME,
        UserTransaction::SOURCE_DATA,
        UserTransaction::SOURCE_CABLE,
        UserTransaction::SOURCE_ELECTRICITY,
    ];


    public  $totalInternationTransfers;
    public $totalInternationTransfersVolume;
    public $totalInternationTransfersUsers;

    // multiple transfers
    public $totalMultipleTransfers;
    public $totalMultipleTransfersVolume;
    public $totalMultipleTransfersUsers;

    // interest savings
    public $totalSavings;
    public $totalSavingsBalance;
    public $totalSavingsUsers;


    // group savings
    public $totalGroupSavings;
    public $totalGroupSavingsBalance;
    public $totalGroupSavingsMembers;

    // ajo savings
    public $totalAjoSavings;
    public $totalAjoSavingsBalance;
    public $totalAjoSavingsUsers;

    // ajo contributions
    public $totalAjoContributions;
    public $totalAjoContributionsBalance;
    public $totalAjoContributionsMembers;

    // holdings
    public $totalHoldings;
    public $totalHoldingsVolume;
    public $totalHoldingsUsers;

    // bureau de change buy orders
    public $totalBudaChangeBuyOrders;
    public $totalBudaChangeBuyVolume;
    public $totalBudaChangeBuyUsers;

    // bureau de change sell orders
    public $totalBudaChangeSellOrders;
    public $totalBudaChangeSellVolume;
    public $totalBudaChangeSellUsers;

    // Internal fees - successful
    public $todays_fees;
    public $this_weeks_fees;
    public $this_months_fees;
    public $all_time_fees;

    // Internal fees - failed
    public $todays_failed_fees;
    public $this_weeks_failed_fees;
    public $this_months_failed_fees;
    public $all_time_failed_fees;

    // Gateway fees - successful
    public $todays_gateway_fees;
    public $this_weeks_gateway_fees;
    public $this_months_gateway_fees;
    public $all_time_gateway_fees;

    // Gateway fees - failed
    public $todays_failed_gateway_fees;
    public $this_weeks_failed_gateway_fees;
    public $this_months_failed_gateway_fees;
    public $all_time_failed_gateway_fees;

    // Monthly Fee & Profit Filter Properties
    public $filterMonth;
    public $availableMonths = [];
    public $filteredMonthLabel = '';
    public $filteredMonthVolume = 0;
    public $filteredMonthTxCount = 0;
    public $filteredMonthSuccessfulFees = 0;
    public $filteredMonthFailedFees = 0;
    public $filteredMonthGatewayFees = 0;
    public $filteredMonthFailedGatewayFees = 0;
    public $filteredMonthTotalNetProfit = 0;
    public $monthlyHistoricalSummary = [];

    // Cash Flow, PalmPay Settlement & Wallet Balance Properties
    public $totalWithdrawableBalance = 0;
    public $totalLockedBalance = 0;
    public $palmpayPendingSettlementCount = 0;
    public $palmpayPendingSettlementAmount = 0;
    public $filteredMonthMoneyInVolume = 0;
    public $filteredMonthMoneyInCount = 0;
    public $filteredMonthMoneyOutVolume = 0;
    public $filteredMonthMoneyOutCount = 0;
    public $filteredMonthNetCashFlow = 0;
    public $filteredMonthEstimatedCost = 0;
    public $filteredMonthRealizedProfit = 0;
    public $filteredMonthFailedCount = 0;
    public $filteredMonthFailedVolume = 0;

    public function mount()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();


        $this->totalUsers = User::count();
        $this->usersThisWeek = User::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $this->usersThisMonth = User::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $this->totalWalletBalance = (float) User::sum('wallet_balance');
        $this->totalWithdrawableBalance = (float) User::sum('withdrawable_balance');
        $this->totalLockedBalance = max(0, $this->totalWalletBalance - $this->totalWithdrawableBalance);
        $this->palmpayPendingSettlementCount = \App\Models\DepositSettlement::where('status', 'pending')->count();
        $this->palmpayPendingSettlementAmount = (float) \App\Models\DepositSettlement::where('status', 'pending')->sum('amount');
        $this->OtpVerifiedUsers = User::where('is_otp_verified', true)->count();
        $this->kycVerifiedUsers = User::where('kyc_status', Kyc::STATUS_VERIFIED)->count();
        $this->usersOnWeb = User::where('platform', User::PLATFORM_WEB)->count();
        $this->usersOnMobile = User::where('platform', User::PLATFORM_MOBILE)->count();


        $this->totalTransactions = UserTransaction::count();
        $this->totalTransactionsVolume = UserTransaction::sum('amount');
        UserTransaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $this->totalUsersThatMadeTransaction = UserTransaction::distinct('user_id')->count();

        $this->transactionDates = UserTransaction::selectRaw('date(created_at) as date')->distinct()->get()->pluck('date')->toArray();

        $this->dailyTransactions = UserTransaction::selectRaw('date(created_at) as date, count(*) as count')
            ->groupBy('date')
            ->get()
            ->pluck('count')
            ->toArray();

        $this->dailyTransactionsVolume = UserTransaction::selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('total')
            ->toArray();

        // dd($this->dailyTransactions, $this->dailyTransactionsVolume);



        $this->totalBankTransfers = UserTransaction::where('source', UserTransaction::SOURCE_BANK_TRANSFER)->count();
        $this->totalBankTransfersVolume =
            UserTransaction::where('source', UserTransaction::SOURCE_BANK_TRANSFER)->sum('amount');
        $this->totalBankTransfersUsers =
            UserTransaction::where('source', UserTransaction::SOURCE_BANK_TRANSFER)->distinct('user_id')->count();


        $this->totalMonietudeTransfers = UserTransaction::where('source', UserTransaction::SOURCE_SWIFTPAY_TRANSFER)->count();
        $this->monietudeTransfersVolume =
            UserTransaction::where('source', UserTransaction::SOURCE_SWIFTPAY_TRANSFER)->sum('amount');
        $this->monietudeTransfersUsers = UserTransaction::where('source', UserTransaction::SOURCE_SWIFTPAY_TRANSFER)->distinct('user_id')->count();

        $this->totalBillsTransactions = UserTransaction::whereIn('source', $this->billsCategories)->count();
        $this->totalBillsTransactionsVolume = UserTransaction::whereIn('source', $this->billsCategories)->sum('amount');
        $this->totalBillsTransactionsUsers = UserTransaction::whereIn('source', $this->billsCategories)->distinct('user_id')->count();

        $this->totalInternationTransfers = InternationalTransfer::count();
        $this->totalInternationTransfersVolume = InternationalTransfer::sum('amount_deducted_in_local_currency');
        $this->totalInternationTransfersUsers = InternationalTransfer::distinct('user_id')->count();

        $this->totalMultipleTransfers = MultipleTransfer::count();
        $this->totalMultipleTransfersVolume = MultipleTransfer::sum('total_amount');
        $this->totalMultipleTransfersUsers = MultipleTransfer::distinct('user_id')->count();


        $this->totalSavings = Savings::count();
        $this->totalSavingsBalance = Savings::sum('balance');
        $this->totalSavingsUsers = Savings::distinct('user_id')->count();

        $this->totalGroupSavings = GroupSavings::count();
        $this->totalGroupSavingsBalance = GroupSavings::sum('balance');
        $this->totalGroupSavingsMembers = GroupSavingsMembers::count();

        $this->totalAjoSavings = AjoSavings::count();
        $this->totalAjoSavingsBalance = AjoSavings::sum('balance');
        $this->totalAjoSavingsUsers = AjoSavings::distinct('user_id')->count();

        $this->totalAjoContributions = AjoContribution::count();
        $this->totalAjoContributionsBalance = AjoContributionRound::sum('balance');
        $this->totalAjoContributionsMembers = AjoContributionMember::count();


        $this->totalHoldings = Holdings::count();
        $this->totalHoldingsVolume = Holdings::sum('amount');
        $this->totalHoldingsUsers = Holdings::distinct('user_id')->count();

        $this->totalBudaChangeBuyOrders = BuyFxOrder::count();
        $this->totalBudaChangeBuyVolume = BuyFxOrder::sum('naira_amount');
        $this->totalBudaChangeBuyUsers = BuyFxOrder::distinct('user_id')->count();

        $this->totalBudaChangeSellOrders = SellFxOrder::count();
        $this->totalBudaChangeSellVolume = SellFxOrder::sum('naira_amount');
        $this->totalBudaChangeSellUsers = SellFxOrder::distinct('user_id')->count();


        // Internal transaction fees - successful
        $this->todays_fees = UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)->whereDate('created_at', Carbon::today())->sum('fee');
        $this->this_weeks_fees = UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)->whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('fee');
        $this->this_months_fees = UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('fee');
        $this->all_time_fees = UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)->sum('fee');

        // Internal transaction fees - failed
        $this->todays_failed_fees = UserTransaction::where('status', UserTransaction::STATUS_FAILED)->whereDate('created_at', Carbon::today())->sum('fee');
        $this->this_weeks_failed_fees = UserTransaction::where('status', UserTransaction::STATUS_FAILED)->whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('fee');
        $this->this_months_failed_fees = UserTransaction::where('status', UserTransaction::STATUS_FAILED)->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('fee');
        $this->all_time_failed_fees = UserTransaction::where('status', UserTransaction::STATUS_FAILED)->sum('fee');

        // Payment gateway fees - successful
        $this->todays_gateway_fees = \App\Models\GatewayTransaction::where('status', 'success')->whereDate('created_at', Carbon::today())->sum('fee') / 100;
        $this->this_weeks_gateway_fees = \App\Models\GatewayTransaction::where('status', 'success')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('fee') / 100;
        $this->this_months_gateway_fees = \App\Models\GatewayTransaction::where('status', 'success')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('fee') / 100;
        $this->all_time_gateway_fees = \App\Models\GatewayTransaction::where('status', 'success')->sum('fee') / 100;

        // Payment gateway fees - failed
        $this->todays_failed_gateway_fees = \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])->whereDate('created_at', Carbon::today())->sum('fee') / 100;
        $this->this_weeks_failed_gateway_fees = \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])->whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('fee') / 100;
        $this->this_months_failed_gateway_fees = \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('fee') / 100;
        $this->all_time_failed_gateway_fees = \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])->sum('fee') / 100;

        // Initialize Monthly Profit Filter & Historical Summary
        $dbMonths = UserTransaction::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
            ->whereNotNull('created_at')
            ->distinct()
            ->orderBy('ym', 'desc')
            ->pluck('ym')
            ->toArray();

        $defaultMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $defaultMonths[] = Carbon::now()->subMonths($i)->format('Y-m');
        }

        $allMonths = array_values(array_unique(array_merge($dbMonths, $defaultMonths)));
        rsort($allMonths);

        $this->availableMonths = [];
        foreach ($allMonths as $ym) {
            try {
                $this->availableMonths[$ym] = Carbon::createFromFormat('Y-m', $ym)->format('F Y');
            } catch (\Throwable $e) {
                $this->availableMonths[$ym] = $ym;
            }
        }

        if (!empty($dbMonths)) {
            $this->filterMonth = in_array(Carbon::now()->format('Y-m'), $dbMonths) ? Carbon::now()->format('Y-m') : $dbMonths[0];
        } else {
            $this->filterMonth = Carbon::now()->format('Y-m');
        }

        $this->computeMonthlyFilteredMetrics();

        // Build 6-month historical summary table
        $this->monthlyHistoricalSummary = [];
        $monthsToSummarize = array_slice($allMonths, 0, 6);
        foreach ($monthsToSummarize as $ym) {
            try {
                $parsed = Carbon::createFromFormat('Y-m', $ym);
                $mStart = $parsed->copy()->startOfMonth();
                $mEnd = $parsed->copy()->endOfMonth();

                $sInternal = (float) UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('fee');

                $fInternal = (float) UserTransaction::where('status', UserTransaction::STATUS_FAILED)
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('fee');

                $sGateway = (float) \App\Models\GatewayTransaction::where('status', 'success')
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('fee') / 100;

                $fGateway = (float) \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('fee') / 100;

                $mIn = (float) UserTransaction::where('type', UserTransaction::TYPE_CREDIT)
                    ->where('status', UserTransaction::STATUS_SUCCESSFUL)
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('amount');

                $mOut = (float) UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
                    ->where('status', UserTransaction::STATUS_SUCCESSFUL)
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('amount');

                $this->monthlyHistoricalSummary[] = [
                    'ym' => $ym,
                    'label' => $parsed->format('F Y'),
                    'tx_count' => UserTransaction::whereBetween('created_at', [$mStart, $mEnd])->count(),
                    'volume' => (float) UserTransaction::whereBetween('created_at', [$mStart, $mEnd])->sum('amount'),
                    'inflow' => $mIn,
                    'outflow' => $mOut,
                    'success_internal' => $sInternal,
                    'failed_internal' => $fInternal,
                    'success_gateway' => $sGateway,
                    'failed_gateway' => $fGateway,
                    'total_net_profit' => $sInternal + $sGateway,
                ];
            } catch (\Throwable $e) {
                // skip invalid format
            }
        }
    }

    public function updatedFilterMonth()
    {
        $this->computeMonthlyFilteredMetrics();
    }

    public function selectMonth($ym)
    {
        $this->filterMonth = $ym;
        $this->computeMonthlyFilteredMetrics();
    }

    public function setQuickMonth($preset)
    {
        if ($preset === 'this_month') {
            $this->filterMonth = Carbon::now()->format('Y-m');
        } elseif ($preset === 'last_month') {
            $this->filterMonth = Carbon::now()->subMonth()->format('Y-m');
        }
        $this->computeMonthlyFilteredMetrics();
    }

    public function computeMonthlyFilteredMetrics()
    {
        if (empty($this->filterMonth)) {
            $this->filterMonth = Carbon::now()->format('Y-m');
        }

        try {
            $date = Carbon::createFromFormat('Y-m', $this->filterMonth);
        } catch (\Throwable $e) {
            $date = Carbon::now();
            $this->filterMonth = $date->format('Y-m');
        }

        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();
        $this->filteredMonthLabel = $date->format('F Y');

        $this->filteredMonthTxCount = UserTransaction::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $this->filteredMonthVolume = (float) UserTransaction::whereBetween('created_at', [$monthStart, $monthEnd])->sum('amount');

        $this->filteredMonthSuccessfulFees = (float) UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('fee');

        $this->filteredMonthFailedFees = (float) UserTransaction::where('status', UserTransaction::STATUS_FAILED)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('fee');

        $this->filteredMonthGatewayFees = (float) \App\Models\GatewayTransaction::where('status', 'success')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('fee') / 100;

        $this->filteredMonthFailedGatewayFees = (float) \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('fee') / 100;

        $this->filteredMonthTotalNetProfit = $this->filteredMonthSuccessfulFees + $this->filteredMonthGatewayFees;

        // Money In (Credits)
        $this->filteredMonthMoneyInVolume = (float) UserTransaction::where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');
        $this->filteredMonthMoneyInCount = UserTransaction::where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        // Money Out (Debits)
        $this->filteredMonthMoneyOutVolume = (float) UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');
        $this->filteredMonthMoneyOutCount = UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        // Net Cash Flow
        $this->filteredMonthNetCashFlow = $this->filteredMonthMoneyInVolume - $this->filteredMonthMoneyOutVolume;

        // Estimated Provider Cost (PalmPay collection & payout)
        $gatewayCount = \App\Models\GatewayTransaction::where('status', 'success')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();
        $payoutCount = UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
            ->where('source', UserTransaction::SOURCE_BANK_TRANSFER)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();
        $this->filteredMonthEstimatedCost = ($gatewayCount * 15.0) + ($payoutCount * 10.0);
        $this->filteredMonthRealizedProfit = max(0, $this->filteredMonthTotalNetProfit - $this->filteredMonthEstimatedCost);

        // Failed Payment stats
        $failedGatewayCount = \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();
        $failedGatewayVol = (float) \App\Models\GatewayTransaction::whereIn('status', ['failed', 'cancelled'])
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount') / 100;
        $failedInternalCount = UserTransaction::where('status', UserTransaction::STATUS_FAILED)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();
        $failedInternalVol = (float) UserTransaction::where('status', UserTransaction::STATUS_FAILED)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');

        $this->filteredMonthFailedCount = $failedGatewayCount + $failedInternalCount;
        $this->filteredMonthFailedVolume = $failedGatewayVol + $failedInternalVol;
    }

    public function refreshPalmpayBalance()
    {
        (new PalmPayService())->queryMerchantBalance(null, true);
    }

    public function render()
    {
        $audit = (new MerchantReconciliationService())->auditAllMerchants(null, 'flagged');
        $palmpayBalance = (new PalmPayService())->queryMerchantBalance();

        return view('livewire.admin.dashboard', [
            'leakageAuditSummary' => $audit['summary'],
            'flaggedMerchantsPreview' => $audit['rows']->take(5),
            'palmpayBalance' => $palmpayBalance,
        ])->extends('layouts.admin');
    }
}
