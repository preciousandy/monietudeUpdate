<?php

namespace App\Livewire\Admin;

use App\Models\GatewayTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class AllPaymentTransactions extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'all';
    public $method = 'all';
    public $provider = 'all';
    public $dateFrom = '';
    public $dateTo = '';

    // Detail Modal State
    public $showDetailModal = false;
    public $selectedTransactionId = null;

    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingMethod()
    {
        $this->resetPage();
    }

    public function updatingProvider()
    {
        $this->resetPage();
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function updatingDateTo()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->status = 'all';
        $this->method = 'all';
        $this->provider = 'all';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    public function openDetail($id)
    {
        $this->selectedTransactionId = $id;
        $this->showDetailModal = true;
    }

    public function closeDetail()
    {
        $this->showDetailModal = false;
        $this->selectedTransactionId = null;
    }

    public function render()
    {
        $query = GatewayTransaction::query()
            ->with(['merchant.merchantKyb', 'depositSettlement'])
            ->orderByDesc('id');

        if (!empty($this->search)) {
            $s = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('reference', 'like', $s)
                  ->orWhere('palmpay_order_no', 'like', $s)
                  ->orWhere('provider_reference', 'like', $s)
                  ->orWhere('provider_transaction_id', 'like', $s)
                  ->orWhere('palmpay_order_id', 'like', $s)
                  ->orWhere('customer_email', 'like', $s)
                  ->orWhere('customer_phone', 'like', $s)
                  ->orWhere('customer_name', 'like', $s)
                  ->orWhere('bank_transfer_account', 'like', $s)
                  ->orWhereHas('merchant', function ($mq) use ($s) {
                      $mq->where('name', 'like', $s)
                        ->orWhere('email', 'like', $s)
                        ->orWhere('first_name', 'like', $s)
                        ->orWhere('last_name', 'like', $s)
                        ->orWhere('username', 'like', $s)
                        ->orWhere('phone', 'like', $s)
                        ->orWhereHas('merchantKyb', function ($kq) use ($s) {
                            $kq->where('business_name', 'like', $s)
                              ->orWhere('business_email', 'like', $s)
                              ->orWhere('business_phone', 'like', $s);
                        });
                  });
            });
        }

        if ($this->status !== 'all') {
            if ($this->status === 'success') {
                $query->where(function ($q) {
                    $q->where('status', 'success')
                      ->orWhere('status', 'successful');
                });
            } else {
                $query->where('status', $this->status);
            }
        }

        if ($this->method !== 'all') {
            $query->where('method', $this->method);
        }

        if ($this->provider !== 'all') {
            $query->where('provider', $this->provider);
        }

        if (!empty($this->dateFrom)) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if (!empty($this->dateTo)) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $transactions = $query->paginate(15);

        // Fetch selected transaction for modal if open
        $selectedTransaction = null;
        if ($this->showDetailModal && $this->selectedTransactionId) {
            $selectedTransaction = GatewayTransaction::with(['merchant.merchantKyb', 'merchant.bankAccounts', 'depositSettlement'])
                ->find($this->selectedTransactionId);
        }

        return view('livewire.admin.all-payment-transactions', [
            'transactions' => $transactions,
            'selectedTransaction' => $selectedTransaction,
        ])->extends('layouts.admin')->title('Payment Transactions');
    }
}
