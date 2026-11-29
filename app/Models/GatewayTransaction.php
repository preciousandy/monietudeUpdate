<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatewayTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'raw_provider_response' => 'array',
        'raw_provider_webhook' => 'array',
    ];

    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    public function depositSettlement()
    {
        return $this->hasOne(DepositSettlement::class, 'reference', 'reference');
    }

    /**
     * Get Transaction Order No. (PalmPay upstream orderNo / provider order number)
     */
    public function getTransactionOrderNoAttribute(): ?string
    {
        if (!empty($this->palmpay_order_no)) {
            return (string) $this->palmpay_order_no;
        }

        if (!empty($this->provider_reference) && !str_starts_with((string)$this->provider_reference, 'GTW_') && !str_starts_with((string)$this->provider_reference, 'TX_')) {
            return (string) $this->provider_reference;
        }

        if (!empty($this->provider_transaction_id)) {
            return (string) $this->provider_transaction_id;
        }

        if (is_array($this->raw_provider_webhook)) {
            $fromWebhook = $this->raw_provider_webhook['orderNo'] 
                ?? $this->raw_provider_webhook['palmpayOrderNo'] 
                ?? $this->raw_provider_webhook['order_no'] 
                ?? null;
            if (!empty($fromWebhook)) {
                return (string) $fromWebhook;
            }
        }

        if (is_array($this->raw_provider_response)) {
            $fromResp = $this->raw_provider_response['orderNo'] 
                ?? $this->raw_provider_response['data']['orderNo'] 
                ?? $this->raw_provider_response['order']['orderNo'] 
                ?? null;
            if (!empty($fromResp)) {
                return (string) $fromResp;
            }
        }

        return $this->provider_reference ?? null;
    }

    /**
     * Get Order Type description formatted like PalmPay portal
     */
    public function getOrderTypeAttribute(): string
    {
        $method = strtolower($this->method ?? 'transfer');
        if (str_contains($method, 'transfer') || $method === 'bank_transfer') {
            return 'Collection/Pay with Bank Transfer';
        }
        if (str_contains($method, 'card')) {
            return 'Collection/Pay with Card';
        }
        if (str_contains($method, 'ussd')) {
            return 'Collection/Pay with USSD';
        }
        if (str_contains($method, 'virtual') || str_contains($method, 'va')) {
            return 'Collection/Virtual Account Deposit';
        }
        return 'Collection/' . ucfirst($method);
    }

    /**
     * Get Settlement status display
     */
    public function getSettlementStatusAttribute(): string
    {
        $st = strtolower($this->status ?? '');
        if ($this->depositSettlement) {
            $settleSt = strtolower($this->depositSettlement->status ?? '');
            if ($settleSt === 'settled') {
                return 'Success';
            }
            if ($settleSt === 'pending') {
                return 'Pending';
            }
            return ucfirst($settleSt);
        }

        if ($st === 'success' || $st === 'successful') {
            return 'Success';
        }

        if ($st === 'failed' || $st === 'cancelled') {
            return '-';
        }

        return '-';
    }
}


