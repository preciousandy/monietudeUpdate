<?php

namespace App\Http\Controllers\Api\Gateway;

use App\Helpers\SettingHelper;
use App\Http\Controllers\Controller;
use App\Models\UserVirtualAccount;
use App\Models\VirtualAccount;
use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VirtualAccountController extends Controller
{
    use ApiResponseTrait;

    public const FALLBACK_BVN = SettingHelper::FALLBACK_BVN;

    public function create(Request $request, UserService $userService)
    {
        if (!\App\Helpers\SettingHelper::isPaymentFeatureEnabled(\App\Helpers\SettingHelper::FEATURE_VIRTUAL_ACCOUNT, true)) {
            return $this->error('Virtual Account feature is currently disabled by administrator.', 503);
        }

        $input = $request->all();

        // Support personal_nin or identity_type + license_number aliases cleanly
        if (empty($input['nin']) && !empty($input['personal_nin'])) {
            $input['nin'] = $input['personal_nin'];
        }
        if (!empty($input['license_number'])) {
            $idType = strtolower((string) ($input['identity_type'] ?? ''));
            if (in_array($idType, ['nin', 'personal_nin'], true) && empty($input['nin'])) {
                $input['nin'] = $input['license_number'];
            } elseif (empty($input['bvn']) && empty($input['nin'])) {
                $input['bvn'] = $input['license_number'];
            }
        }

        // Strip spaces/dashes from BVN/NIN if any
        if (!empty($input['bvn'])) {
            $input['bvn'] = preg_replace('/\D/', '', (string) $input['bvn']);
        }
        if (!empty($input['nin'])) {
            $input['nin'] = preg_replace('/\D/', '', (string) $input['nin']);
        }

        $requireCustomerKyc = (string) \App\Helpers\SettingHelper::get(
            \App\Helpers\SettingHelper::REQUIRE_CUSTOMER_BVN_NIN,
            '1'
        ) === '1';

        $rules = [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email|max:100',
            'provider' => 'nullable|string|in:flutterwave,palmpay',
            'bvn' => $requireCustomerKyc ? 'nullable|digits:11|required_without:nin' : 'nullable|digits:11',
            'nin' => $requireCustomerKyc ? 'nullable|digits:11|required_without:bvn' : 'nullable|digits:11',
            'identity_type' => 'nullable|string|in:bvn,nin,personal,personal_nin',
        ];

        $validator = Validator::make($input, $rules, [
            'bvn.required_without' => 'Customer BVN or NIN (via nin / personal_nin) is required to create a virtual account.',
            'nin.required_without' => 'Customer BVN or NIN (via nin / personal_nin) is required to create a virtual account.',
            'bvn.digits' => 'Customer BVN must be exactly 11 digits.',
            'nin.digits' => 'Customer NIN must be exactly 11 digits.',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        $user = $request->user();
        $provider = strtolower($input['provider'] ?? \App\Helpers\SettingHelper::get('gateway_provider', 'palmpay'));
        $phone = $input['phone'];
        $merchantRef = $phone; // Use phone as the unique reference for the merchant's customer

        $customerBvn = !empty($input['bvn']) ? (string) $input['bvn'] : null;
        $customerNin = !empty($input['nin']) ? (string) $input['nin'] : null;

        // When the admin toggle is OFF and no customer BVN/NIN was provided, fall back to merchant/configurable fallback BVN
        if (!$requireCustomerKyc && !$customerBvn && !$customerNin) {
            $customerBvn = $user->bvn ?? ($user->merchantKyb->bvn ?? null) ?? SettingHelper::getFallbackBvn();
        }

        if ($provider === 'flutterwave' && !$customerBvn) {
            return $this->error('Customer BVN (11 digits) is required for Flutterwave virtual accounts.', 422);
        }

        // Check if this phone number already has an account for this specific provider & merchant
        $existing = VirtualAccount::where('user_id', $user->id)
            ->where('customer_phone', $phone)
            ->where('provider', $provider)
            ->first();

        if ($existing) {
            return $this->success([
                'account_number' => $existing->account_number,
                'bank_name' => $existing->bank_name,
                'bank_code' => $existing->bank_code,
                'account_name' => $existing->account_name,
                'provider' => $existing->provider,
                'phone' => $existing->customer_phone,
            ], 'Existing virtual account retrieved');
        }

        // Determine identityType & licenseNumber for PalmPay:
        // Use BVN ('personal') when BVN is provided, or NIN ('personal_nin') when NIN is provided
        $identityType = $customerBvn ? 'personal' : 'personal_nin';
        $licenseNumber = $customerBvn ?? $customerNin;

        $customerDetails = [
            'name' => $input['name'],
            'email' => $input['email'] ?? $user->email, // fallback to merchant email if not provided
            'phone' => $phone,
            'merchant_ref' => $merchantRef,
            'bvn' => $customerBvn,
            'nin' => $customerNin,
            'identity_type' => $identityType,
            'license_number' => $licenseNumber,
        ];

        try {
            if ($provider === 'flutterwave') {
                $res = $userService->generateAccountNumber($user, $customerBvn, $customerDetails);
            } else {
                $res = $userService->generatePalmPayVirtualAccount($user, $customerBvn, $customerDetails);
            }

            if (($res['status'] ?? null) !== 'success') {
                return $this->error($res['message'] ?? 'Unable to generate virtual account', 400);
            }

            $data = $res['data'] ?? [];
            $accountNumber = $data['account_number'] ?? $data['accountNo'] ?? $data['accountnumber'] ?? $data['virtualAccountNo'] ?? null;
            $bankName = $data['bank_name'] ?? $data['bankName'] ?? ($data['bank']['name'] ?? null) ?? 'PalmPay';
            $bankCode = $data['bank_code'] ?? $data['bankCode'] ?? ($data['bank']['code'] ?? null);
            
            if (!is_string($bankCode) || trim($bankCode) === '') {
                $bankCode = '000000';
            }

            if (!is_string($accountNumber) || $accountNumber === '' || !is_string($bankName) || $bankName === '') {
                return $this->error('Virtual account response from provider is missing required fields', 500);
            }

            $abbr = getCompanyAbbreviation();
            $fallbackName = $customerDetails['name'] ?? ($user->first_name . ' ' . $user->last_name);
            if (!str_starts_with($fallbackName, $abbr)) {
                $fallbackName = $abbr . " " . $fallbackName;
            }

            $virtualAccount = VirtualAccount::create([
                'user_id' => $user->id,
                'customer_email' => $customerDetails['email'],
                'customer_phone' => $customerDetails['phone'],
                'account_number' => $accountNumber,
                'bank_name' => $bankName,
                'bank_code' => $bankCode,
                'account_name' => $data['account_name'] ?? $data['virtualAccountName'] ?? $fallbackName,
                'account_reference' => $data['accountReference'] ?? $data['order_ref'] ?? $data['tx_ref'] ?? $merchantRef,
                'provider' => $provider,
                'merchant_ref' => $merchantRef,
            ]);

            return $this->success([
                'account_number' => $virtualAccount->account_number,
                'bank_name' => $virtualAccount->bank_name,
                'bank_code' => $virtualAccount->bank_code,
                'account_name' => $virtualAccount->account_name,
                'provider' => $provider,
                'phone' => $phone,
            ], 'Virtual account created successfully');

        } catch (\Throwable $th) {
            return $this->error($th->getMessage(), 500);
        }
    }

    public function show(Request $request)
    {
        $user = $request->user();
        $phone = $request->query('phone');
        $provider = $request->query('provider');

        $query = VirtualAccount::where('user_id', $user->id);

        if ($provider) {
            $query->where('provider', strtolower($provider));
        }

        if ($phone) {
            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
            $query->where(function ($q) use ($phone, $cleanPhone) {
                $q->where('customer_phone', $phone);
                if ($cleanPhone !== '') {
                    $q->orWhere('customer_phone', 'LIKE', '%' . substr($cleanPhone, -10));
                }
            });
        }

        $virtualAccount = $query->latest('id')->first();

        if (!$virtualAccount && !$phone) {
            $virtualAccount = $user->virtualAccount;
        }

        if (!$virtualAccount) {
            return $this->error('No virtual account found for the specified criteria', 404);
        }

        return $this->success([
            'account_number' => $virtualAccount->account_number,
            'bank_name' => $virtualAccount->bank_name,
            'bank_code' => $virtualAccount->bank_code,
            'account_name' => $virtualAccount->account_name,
            'provider' => $virtualAccount->provider ?? ($provider ?: 'palmpay'),
            'phone' => $virtualAccount->customer_phone ?? null,
        ], 'Virtual account retrieved successfully');
    }

    public function index(Request $request)
    {
        $provider = $request->query('provider');
        $query = VirtualAccount::where('user_id', $request->user()->id);

        if ($provider) {
            $query->where('provider', strtolower($provider));
        }

        $accounts = $query->latest('id')->paginate(20);

        return $this->success($accounts, 'Virtual accounts retrieved successfully');
    }
}
