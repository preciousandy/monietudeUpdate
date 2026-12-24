<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
  const TYPE_FIXED = 'fixed';
  const TYPE_PERCENTAGE = 'percentage';


  const REFERRAL_BONUS = 'referral_bonus';
  const TRANSFER_FEE = 'transfer_fee';
  const SAVE_HOLDINGS_FEE = 'save_holdings_fee';
  const HOLDINGS_PERCENTAGE_FEE = 'holdings_percentage_fee';
  const INVESTMENT_FEE = 'investment_fee';
  const INVESTMENT_PERCENTAGE_FEE = "investment_percentage_fee";
  const BUREAU_DA_CHANGE_BUY_FEE = "bureau_da_change_buy_fee";
  const BUREAU_DA_CHANGE_SELL_FEE = "bureau_da_change_sell_fee";
  const BUY_CRYPTO_FEE = "buy_crypto_fee";
  const SELL_CRYPTO_FEE = "sell_crypto_fee";
  const BUY_GIFT_CARD_FEE = "buy_gift_card_fee";
  const LOCKED_SAVINGS_INTEREST = 'locked_savings_interest';
  const UNLOCKED_SAVINGS_INTEREST = 'unlocked_savings_interest';
  const BREAKING_LOCKED_SAVINGS_FEE = 'breaking_locked_savings_fee';
  const AJO_SAVINGS_FEE = 'ajo_savings_fee';
  const AJO_SAVINGS_PERCENTAGE = 'ajo_savings_percentage';
  const AJO_SAVINGS_EARLY_CLOSE_FEE = 'ajo_savings_early_close_fee';
  const AJO_SAVINGS_REFERRAL_BONUS = 'ajo_savings_referral_bonus';
  const AJO_CONTRIBUTION_FEE = 'ajo_contribution_fee';
  const AJO_CONTRIBUTION_PERCENTAGE = 'ajo_contribution_percentage';
  const AJO_CONTRIBUTION_REFERRAL_BONUS = 'ajo_contribution_referral_bonus';
  const AIRTIME_CASHBACK_FIXED = 'airtime_cashback_fixed';
  const AIRTIME_CASHBACK_PERCENTAGE = 'airtime_cashback_percentage';
  const DATA_CARD_CASHBACK_FIXED = 'data_card_cashback_fixed';
  const DATA_CARD_CASHBACK_PERCENTAGE = 'data_card_cashback_percentage';
  const INTERNATIONAL_TRANFER_FEE_FIXED = 'international_transfer_fee_fixed';
  const INTERNATIONAL_TRANFER_FEE_PERCENTAGE = 'international_transfer_fee_percentage';
  const CREATE_INTEREST_SAVINGS_FEE = 'create_interest_savings_fee';
  const CLOSE_UNLOCKED_SAVINGS_FEE = 'close_unlocked_savings_fee';
  const CLOSE_LOCKED_SAVINGS_FEE = 'close_locked_savings_fee';
  const FIXED_TRANSFER_FEE = 'fixed_transfer_fee';
  const TRANSFER_FLAT_RATE = 'transfer_flat_rate';
  const GROUP_SAVINGS_WITHDRAWAL_FEE = 'group_savings_withdrawal_fee';
  const MULTIPLE_TRANSFER_FIXED_FEE = 'multiple_transfer_fixed_fee';
  const FUND_BETTING_FIXED_FEE = 'fund_betting_fixed_fee';
  const FUND_BETTING_PERCENTAGE_FEE = 'fund_betting_percentage_fee';
  const WITHDRAWAL_FIXED_FEE = 'withdrawal_fixed_fee';
  const WITHDRAWAL_PERCENTAGE_FEE = 'withdrawal_percentage_fee';
  const VIRTUAL_ACCOUNT_FIXED_FEE = 'virtual_account_fixed_fee';
  const VIRTUAL_ACCOUNT_PERCENTAGE_FEE = 'virtual_account_percentage_fee';
  const CARD_PAYMENT_FIXED_FEE = 'card_payment_fixed_fee';
  const CARD_PAYMENT_PERCENTAGE_FEE = 'card_payment_percentage_fee';
  const DYNAMIC_PAYMENT_FIXED_FEE = 'dynamic_payment_fixed_fee';
  const DYNAMIC_PAYMENT_PERCENTAGE_FEE = 'dynamic_payment_percentage_fee';
  const GATEWAY_PAYMENT_FIXED_FEE = 'gateway_payment_fixed_fee';
  const GATEWAY_PAYMENT_PERCENTAGE_FEE = 'gateway_payment_percentage_fee';
  const ENABLE_FLUTTERWAVE = 'enable_flutterwave';
  const ENABLE_PALMPAY = 'enable_palmpay';
  const AUTO_DEBIT_FAILED_BALANCES = 'auto_debit_failed_balances';
  const REQUIRE_CUSTOMER_BVN_NIN = 'require_customer_bvn_nin';
  const VA_ANNOUNCEMENT_ENABLED = 'va_announcement_enabled';
  const VA_ANNOUNCEMENT_TITLE = 'va_announcement_title';
  const VA_ANNOUNCEMENT_MESSAGE = 'va_announcement_message';
  const FEATURE_VIRTUAL_ACCOUNT = 'feature_virtual_account';
  const FEATURE_DYNAMIC_CHECKOUT = 'feature_dynamic_checkout';
  const FEATURE_CARD_PAYMENT = 'feature_card_payment';
  const FEATURE_USSD_PAYMENT = 'feature_ussd_payment';
  const PALMPAY_VA_PERCENTAGE_FEE = 'palmpay_va_percentage_fee';
  const PALMPAY_VA_FIXED_FEE = 'palmpay_va_fixed_fee';
  const PALMPAY_VA_FEE_CAP = 'palmpay_va_fee_cap';
  const PALMPAY_CARD_PERCENTAGE_FEE = 'palmpay_card_percentage_fee';
  const PALMPAY_CARD_FIXED_FEE = 'palmpay_card_fixed_fee';
  const PALMPAY_CARD_FEE_CAP = 'palmpay_card_fee_cap';
  const PALMPAY_PAYOUT_FIXED_FEE = 'palmpay_payout_fixed_fee';
  const PALMPAY_PAYOUT_PERCENTAGE_FEE = 'palmpay_payout_percentage_fee';
  const PALMPAY_MERCHANT_ID = 'palmpay_merchant_id';
  const PALMPAY_MANUAL_SETTLED_BALANCE = 'palmpay_manual_settled_balance';
  const PALMPAY_MANUAL_UNSETTLED_BALANCE = 'palmpay_manual_unsettled_balance';
  const FALLBACK_BVN_KEY = 'fallback_bvn';
  public const FALLBACK_BVN = '22325148306';

  const RELOADLY_ACCESS_TOKEN = 'reload_access_token';


  public static function get($key, $default = null)
  {
    $setting = Setting::where('key', $key)->first();
    return $setting ? $setting->value : $default;
  }

  public static function getFallbackBvn(): string
  {
    $val = preg_replace('/\D/', '', (string) self::get(self::FALLBACK_BVN_KEY, self::FALLBACK_BVN));
    return strlen($val) === 11 ? $val : self::FALLBACK_BVN;
  }

  public static function isPaymentFeatureEnabled(string $key, bool $default = true): bool
  {
    $value = self::get($key, $default ? '1' : '0');
    return in_array(strtolower((string) $value), ['1', 'true', 'on', 'yes'], true);
  }

  public static function set($key, $value)
  {
    return Setting::updateOrCreate(
      ['key' => $key],
      ['value' => $value]
    );
  }
}
