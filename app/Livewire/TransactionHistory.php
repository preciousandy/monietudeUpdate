<?php

namespace App\Livewire;

use App\Models\GatewayTransaction;
use App\Models\UserTransaction;
use Livewire\Attributes\Url;
use Livewire\Component;

class TransactionHistory extends Component
{
    public $perPage = 20;

    #[Url]
    public $source = '';

    #[Url]
    public $order = '';

    #[Url]
    public $amount = '';

    public $sources = [
        'virtual_account',
        'checkout',
        'card_payment',
        'bank_transfer',
        'gateway_charge',
        'wallet_funded',
    ];

    public $showFilterBySourceModal = false;
    public $showSortModal = false;

    public function loadMore()
    {
        $this->perPage += 10;
    }

    public function filterBySource($source)
    {
        $this->source = $source;
        $this->showFilterBySourceModal = false;
    }

    public function sortByDate($value)
    {
        $this->amount = '';
        $this->order = $value;
        $this->showSortModal = false;
    }

    public function sortByAmount($value)
    {
        $this->order = '';
        $this->amount = $value;
        $this->showSortModal = false;
    }

    public function render()
    {
        $userId = auth()->id();

        $transactions = UserTransaction::query()
            ->where('user_id', $userId)
            ->when($this->source, function ($query) use ($userId) {
                switch ($this->source) {
                    case 'virtual_account':
                        return $query->where(function ($q) {
                            $q->where('source', 'virtual_account')
                              ->orWhere('reference', 'like', 'VA_TX_%')
                              ->orWhere('message', 'like', '%virtual account%')
                              ->orWhere('message', 'like', '%credited to your wallet from%');
                        });

                    case 'card_payment':
                        $cardRefs = GatewayTransaction::where('merchant_id', $userId)
                            ->where('method', 'card')
                            ->pluck('reference');

                        return $query->where(function ($q) use ($cardRefs) {
                            $q->where('source', 'card_payment')
                              ->orWhere('message', 'like', '%card%');
                            if ($cardRefs->isNotEmpty()) {
                                $q->orWhereIn('reference', $cardRefs);
                            }
                        });

                    case 'checkout':
                        $checkoutRefs = GatewayTransaction::where('merchant_id', $userId)
                            ->where('reference', 'not like', 'VA_TX_%')
                            ->pluck('reference');

                        return $query->where(function ($q) use ($checkoutRefs) {
                            $q->where('source', 'checkout')
                              ->orWhere(function ($sub) {
                                  $sub->where('message', 'like', 'Gateway payment received%')
                                      ->where(function ($r) {
                                          $r->whereNull('reference')
                                            ->orWhere('reference', 'not like', 'VA_TX_%');
                                      });
                              });
                            if ($checkoutRefs->isNotEmpty()) {
                                $q->orWhereIn('reference', $checkoutRefs);
                            }
                        });

                    case 'gateway_charge':
                        return $query->where(function ($q) {
                            $q->where('source', 'gateway_charge')
                              ->orWhere('message', 'like', '%charge%');
                        });

                    case 'bank_transfer':
                        return $query->where('source', 'bank_transfer')
                            ->where('message', 'not like', 'Gateway payment%')
                            ->where('message', 'not like', '%virtual account%')
                            ->where(function ($q) {
                                $q->whereNull('reference')
                                  ->orWhere('reference', 'not like', 'VA_TX_%');
                            });

                    default:
                        return $query->where('source', $this->source);
                }
            })
            ->when($this->amount, function ($query) {
                return $query->orderBy('amount', $this->amount);
            })
            ->when($this->order, function ($query) {
                return $query->orderBy('created_at', $this->order);
            }, function ($query) {
                return $query->latest();
            })
            ->paginate($this->perPage);

        return view('livewire.transaction-history', [
            'transactions' => $transactions,
        ])->title('Transaction History');
    }
}
