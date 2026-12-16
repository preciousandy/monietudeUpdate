<?php

namespace App\Livewire\Admin;

use App\Models\ApiKey;
use App\Models\MerchantApiKey;
use App\Services\UserActivityService;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ApiKeys extends Component
{
    use LivewireAlert;

    public $apiKeys = [];
    public $values = [];
    public $merchantSearch = '';
    public $merchantStatusFilter = 'all'; // all, active, disabled

    public function mount()
    {
        $this->loadApiKeys();
    }

    public function loadApiKeys()
    {
        // Get all existing API keys from database
        $existingKeys = ApiKey::all()->keyBy('name');

        // Get all available constants
        $constants = ApiKey::getApiKeyConstants();

        $this->apiKeys = [];
        $index = 0;

        foreach ($constants as $key => $displayName) {
            $existingKey = $existingKeys->get($key);

            $this->apiKeys[] = [
                'id' => $existingKey->id ?? null,
                'name' => $key,
                'display_name' => $displayName,
                'value' => $existingKey->value ?? '',
                'description' => $existingKey->description ?? ''
            ];

            $this->values[$index] = [
                'name' => $key,
                'value' => $existingKey->value ?? '',
                'description' => $existingKey->description ?? ''
            ];

            $index++;
        }
    }

    public function updateApiKey($index)
    {
        $this->validate([
            "values.{$index}.value" => 'required|string',
            "values.{$index}.description" => 'nullable|string'
        ], [
            "values.{$index}.value.required" => 'The API key value is required.'
        ]);

        $apiKeyData = $this->values[$index];

        ApiKey::updateOrCreate(
            ['name' => $apiKeyData['name']],
            [
                'value' => $apiKeyData['value'],
                'description' => $apiKeyData['description']
            ]
        );

        $this->alert('success', 'API key updated successfully!');
        $this->loadApiKeys(); // Refresh the data
    }

    public function disableMerchantKey(int $keyId)
    {
        $key = MerchantApiKey::with('user')->find($keyId);
        if (!$key) {
            return $this->alert('error', 'Merchant API key not found.');
        }

        $key->update(['revoked_at' => now()]);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " disabled API key ({$key->token_prefix}...) for " . ($key->user?->email ?? 'User #' . $key->user_id)
        );

        $this->alert('success', 'Merchant API key disabled successfully.');
    }

    public function enableMerchantKey(int $keyId)
    {
        $key = MerchantApiKey::with('user')->find($keyId);
        if (!$key) {
            return $this->alert('error', 'Merchant API key not found.');
        }

        $key->update(['revoked_at' => null]);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " enabled API key ({$key->token_prefix}...) for " . ($key->user?->email ?? 'User #' . $key->user_id)
        );

        $this->alert('success', 'Merchant API key enabled successfully.');
    }

    public function deleteMerchantKey(int $keyId)
    {
        $key = MerchantApiKey::with('user')->find($keyId);
        if (!$key) {
            return $this->alert('error', 'Merchant API key not found.');
        }

        $prefix = $key->token_prefix;
        $email = $key->user?->email ?? 'User #' . $key->user_id;
        $key->delete();

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " deleted API key ({$prefix}...) for {$email}"
        );

        $this->alert('success', 'Merchant API key deleted permanently.');
    }

    public function render()
    {
        $merchantKeysQuery = MerchantApiKey::with('user')
            ->orderByDesc('id');

        if ($this->merchantStatusFilter === 'active') {
            $merchantKeysQuery->whereNull('revoked_at');
        } elseif ($this->merchantStatusFilter === 'disabled') {
            $merchantKeysQuery->whereNotNull('revoked_at');
        }

        if (trim((string) $this->merchantSearch) !== '') {
            $search = trim((string) $this->merchantSearch);
            $merchantKeysQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('token_prefix', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    });
            });
        }

        return view('livewire.admin.api-keys', [
            'merchantKeys' => $merchantKeysQuery->get(),
        ])->extends('layouts.admin');
    }
}
