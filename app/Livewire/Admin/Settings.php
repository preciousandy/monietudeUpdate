<?php

namespace App\Livewire\Admin;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Settings extends Component
{
    use LivewireAlert;

    public $values = [];
    public $settings;
    public $new_key;
    public $new_value;
    public $enable_flutterwave = true;
    public $enable_palmpay = true;
    public $require_customer_bvn_nin = true;
    public $fallback_bvn = SettingHelper::FALLBACK_BVN;
    public $va_announcement_enabled = true;
    public $va_announcement_title = 'New Update: Virtual Account API';
    public $va_announcement_message = '';
    public $feature_virtual_account = true;
    public $feature_dynamic_checkout = true;
    public $feature_card_payment = true;
    public $feature_ussd_payment = true;

    public function mount()
    {
        // ensure transfer_flat_rate exists
        Setting::firstOrCreate(
            ['key' => SettingHelper::TRANSFER_FLAT_RATE],
            ['value' => 0, 'type' => SettingHelper::TYPE_FIXED]
        );

        // ensure withdrawal charges exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::WITHDRAWAL_FIXED_FEE],
            ['value' => 100, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::WITHDRAWAL_PERCENTAGE_FEE],
            ['value' => 1, 'type' => SettingHelper::TYPE_PERCENTAGE]
        );

        // ensure virtual account charges exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::VIRTUAL_ACCOUNT_FIXED_FEE],
            ['value' => 50, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::VIRTUAL_ACCOUNT_PERCENTAGE_FEE],
            ['value' => 0.5, 'type' => SettingHelper::TYPE_PERCENTAGE]
        );

        // ensure card payment charges exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::CARD_PAYMENT_FIXED_FEE],
            ['value' => 100, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::CARD_PAYMENT_PERCENTAGE_FEE],
            ['value' => 1.5, 'type' => SettingHelper::TYPE_PERCENTAGE]
        );

        // ensure dynamic payment charges exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::DYNAMIC_PAYMENT_FIXED_FEE],
            ['value' => 100, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::DYNAMIC_PAYMENT_PERCENTAGE_FEE],
            ['value' => 1.0, 'type' => SettingHelper::TYPE_PERCENTAGE]
        );

        // ensure gateway payment charges exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::GATEWAY_PAYMENT_FIXED_FEE],
            ['value' => 100, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::GATEWAY_PAYMENT_PERCENTAGE_FEE],
            ['value' => 1.0, 'type' => SettingHelper::TYPE_PERCENTAGE]
        );

        // ensure gateway provider toggles exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::ENABLE_FLUTTERWAVE],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::ENABLE_PALMPAY],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::REQUIRE_CUSTOMER_BVN_NIN],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::FALLBACK_BVN_KEY],
            ['value' => SettingHelper::FALLBACK_BVN, 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_ENABLED],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_TITLE],
            ['value' => 'New Update: Virtual Account API', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_MESSAGE],
            ['value' => 'We have updated our Virtual Account creation endpoint (POST /api/gateway/virtual-accounts) to accept each customer\'s 11-digit BVN or NIN (via nin / personal_nin). Please review the API Documentation and update your integration.', 'type' => SettingHelper::TYPE_FIXED]
        );

        // ensure payment feature toggles exist
        Setting::firstOrCreate(
            ['key' => SettingHelper::FEATURE_VIRTUAL_ACCOUNT],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::FEATURE_DYNAMIC_CHECKOUT],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::FEATURE_CARD_PAYMENT],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::firstOrCreate(
            ['key' => SettingHelper::FEATURE_USSD_PAYMENT],
            ['value' => '1', 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->loadGatewaySettings();
    }

    private function reloadSettings(): void
    {
        $this->settings = Setting::orderBy('key')->get();
        $this->values = $this->settings->toArray();
    }

    private function loadGatewaySettings(): void
    {
        $this->enable_flutterwave = (bool) Setting::where('key', SettingHelper::ENABLE_FLUTTERWAVE)->value('value', '1');
        $this->enable_palmpay = (bool) Setting::where('key', SettingHelper::ENABLE_PALMPAY)->value('value', '1');
        $this->require_customer_bvn_nin = (string) SettingHelper::get(SettingHelper::REQUIRE_CUSTOMER_BVN_NIN, '1') === '1';
        $this->fallback_bvn = SettingHelper::getFallbackBvn();
        $this->va_announcement_enabled = (string) SettingHelper::get(SettingHelper::VA_ANNOUNCEMENT_ENABLED, '1') === '1';
        $this->va_announcement_title = (string) SettingHelper::get(SettingHelper::VA_ANNOUNCEMENT_TITLE, 'New Update: Virtual Account API');
        $this->va_announcement_message = (string) SettingHelper::get(SettingHelper::VA_ANNOUNCEMENT_MESSAGE, '');
        $this->feature_virtual_account = SettingHelper::isPaymentFeatureEnabled(SettingHelper::FEATURE_VIRTUAL_ACCOUNT, true);
        $this->feature_dynamic_checkout = SettingHelper::isPaymentFeatureEnabled(SettingHelper::FEATURE_DYNAMIC_CHECKOUT, true);
        $this->feature_card_payment = SettingHelper::isPaymentFeatureEnabled(SettingHelper::FEATURE_CARD_PAYMENT, true);
        $this->feature_ussd_payment = SettingHelper::isPaymentFeatureEnabled(SettingHelper::FEATURE_USSD_PAYMENT, true);
    }

    public function updatedFeatureVirtualAccount($value): void
    {
        $this->saveSinglePaymentFeature(SettingHelper::FEATURE_VIRTUAL_ACCOUNT, (bool) $value, 'Virtual Account');
    }

    public function updatedFeatureDynamicCheckout($value): void
    {
        $this->saveSinglePaymentFeature(SettingHelper::FEATURE_DYNAMIC_CHECKOUT, (bool) $value, 'Dynamic Checkout (Bank Transfer)');
    }

    public function updatedFeatureCardPayment($value): void
    {
        $this->saveSinglePaymentFeature(SettingHelper::FEATURE_CARD_PAYMENT, (bool) $value, 'Card Payment');
    }

    public function updatedFeatureUssdPayment($value): void
    {
        $this->saveSinglePaymentFeature(SettingHelper::FEATURE_USSD_PAYMENT, (bool) $value, 'USSD Payment');
    }

    private function saveSinglePaymentFeature(string $key, bool $enabled, string $label): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $enabled ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->alert(
            $enabled ? 'success' : 'warning',
            $label . ' has been turned ' . ($enabled ? 'ON' : 'OFF') . '.'
        );
    }

    public function updatedVaAnnouncementEnabled($value): void
    {
        Setting::updateOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_ENABLED],
            ['value' => $value ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->alert(
            'success',
            $value ? 'Virtual Account update banner turned ON.' : 'Virtual Account update banner turned OFF.'
        );
    }

    public function saveVaAnnouncement(): void
    {
        $this->validate([
            'va_announcement_enabled' => 'boolean',
            'va_announcement_title' => 'required|string|max:150',
            'va_announcement_message' => 'required|string|max:1000',
        ]);

        Setting::updateOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_ENABLED],
            ['value' => $this->va_announcement_enabled ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::updateOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_TITLE],
            ['value' => trim((string) $this->va_announcement_title), 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::updateOrCreate(
            ['key' => SettingHelper::VA_ANNOUNCEMENT_MESSAGE],
            ['value' => trim((string) $this->va_announcement_message), 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->loadGatewaySettings();
        $this->alert('success', 'Virtual Account announcement banner saved.');
    }

    public function updatedRequireCustomerBvnNin($value): void
    {
        Setting::updateOrCreate(
            ['key' => SettingHelper::REQUIRE_CUSTOMER_BVN_NIN],
            ['value' => $value ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->alert(
            'success',
            $value
                ? 'Customer BVN / NIN requirement turned ON for Virtual Accounts.'
                : 'Customer BVN / NIN requirement turned OFF (optional fallback enabled).'
        );
    }

    public function addSetting()
    {
        $data = $this->validate([
            'new_key' => 'required|string|max:100',
            'new_value' => 'required|string|max:500',
        ]);

        Setting::updateOrCreate(
            ['key' => trim($data['new_key'])],
            ['value' => $data['new_value']]
        );

        $this->new_key = null;
        $this->new_value = null;

        $this->reloadSettings();
        $this->alert('success', 'Setting added');
    }

    public function saveFallbackBvn(): void
    {
        $this->fallback_bvn = preg_replace('/\D/', '', (string) $this->fallback_bvn);

        $this->validate([
            'fallback_bvn' => 'required|digits:11',
        ], [
            'fallback_bvn.required' => 'Fallback BVN is required.',
            'fallback_bvn.digits' => 'Fallback BVN must be exactly 11 digits.',
        ]);

        Setting::updateOrCreate(
            ['key' => SettingHelper::FALLBACK_BVN_KEY],
            ['value' => $this->fallback_bvn, 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->alert('success', 'Fallback BVN updated to ' . $this->fallback_bvn);
    }

    public function saveGatewaySettings()
    {
        $this->fallback_bvn = preg_replace('/\D/', '', (string) $this->fallback_bvn);

        $this->validate([
            'enable_flutterwave' => 'boolean',
            'enable_palmpay' => 'boolean',
            'require_customer_bvn_nin' => 'boolean',
            'fallback_bvn' => 'required|digits:11',
        ]);

        Setting::updateOrCreate(
            ['key' => SettingHelper::ENABLE_FLUTTERWAVE],
            ['value' => $this->enable_flutterwave ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::updateOrCreate(
            ['key' => SettingHelper::ENABLE_PALMPAY],
            ['value' => $this->enable_palmpay ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::updateOrCreate(
            ['key' => SettingHelper::REQUIRE_CUSTOMER_BVN_NIN],
            ['value' => $this->require_customer_bvn_nin ? '1' : '0', 'type' => SettingHelper::TYPE_FIXED]
        );

        Setting::updateOrCreate(
            ['key' => SettingHelper::FALLBACK_BVN_KEY],
            ['value' => $this->fallback_bvn, 'type' => SettingHelper::TYPE_FIXED]
        );

        $this->reloadSettings();
        $this->loadGatewaySettings();

        $this->alert('success', 'Gateway settings updated');
    }

    public function save()
    {
        $this->validate([
            'values.*.value' => 'required',
        ]);

        foreach ($this->values as $key => $value) {
            $setting = Setting::find($value['id']);
            $setting->update([
                'value' => $value['value'],
            ]);
        }

        $this->flash('success', 'Settings updated successfully', [], route('admin.settings'));
    }


    public function render()
    {
        return view('livewire.admin.settings',)->extends('layouts.admin');
    }
}
