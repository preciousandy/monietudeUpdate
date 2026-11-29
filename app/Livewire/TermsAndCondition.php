<?php

namespace App\Livewire;

use App\Models\Page;
use Livewire\Component;

class TermsAndCondition extends Component
{
    private function defaultTermsHtml(): string
    {
        $name = e(config('app.name'));
        $appHost = parse_url(config('app.url'), PHP_URL_HOST) ?: 'monietude.com';
        $websiteUrl = e(config('app.url'));
        $supportEmail = e('support@' . $appHost);
        $partnerEmail = e('partner@' . $appHost);
        $location = e('Ikeja, Lagos, Lagos State');
        $effectiveDate = e(now()->format('F j, Y'));

        return <<<HTML
<div class="prose prose-slate max-w-none">
    <p><strong>Effective date:</strong> {$effectiveDate}</p>

    <h3>1. Acceptance of these Terms</h3>
    <p>By accessing or using {$name} (the “Service”), you agree to these Terms and Conditions. If you do not agree, do not use the Service.</p>

    <h3>2. The Service</h3>
    <p>{$name} provides a payment gateway platform that enables merchants to:</p>
    <ul>
        <li>Accept payments via card, bank transfer, and USSD (where available).</li>
        <li>Generate virtual bank accounts for collections (where available).</li>
        <li>View transaction history and reports.</li>
        <li>Receive event notifications through webhooks and manage webhook delivery.</li>
        <li>Withdraw available balances to a verified settlement bank account.</li>
    </ul>

    <h3>3. Eligibility and Merchant Verification (KYB)</h3>
    <p>To use merchant features, you must complete our onboarding and business verification (KYB). We may request documents and additional information to comply with regulatory requirements and our partners’ requirements.</p>

    <h3>4. Account Security and API Keys</h3>
    <ul>
        <li>You are responsible for maintaining the confidentiality of your login credentials and API keys.</li>
        <li>You must not share your API keys publicly or embed secret keys in client-side applications.</li>
        <li>You are responsible for all activities performed through your account and API keys.</li>
    </ul>

    <h3>5. Payments, Settlement, and Fees</h3>
    <ul>
        <li>Transaction processing may involve third-party providers. Payment status may be <em>pending</em>, <em>successful</em>, or <em>failed</em> depending on provider confirmation.</li>
        <li>Fees (if applicable) may be deducted from transactions or charged separately as displayed in the Service.</li>
        <li>Withdrawals are permitted only to your verified settlement account. We may delay or hold settlements for compliance checks, risk reviews, disputes, or suspected fraud.</li>
    </ul>

    <h3>6. Refunds, Chargebacks, and Disputes</h3>
    <p>You are responsible for providing support to your customers and handling disputes related to your goods or services. Chargebacks and disputes may lead to reversals, negative balances, or account limitations.</p>

    <h3>7. Webhooks and Notifications</h3>
    <ul>
        <li>If you configure a webhook URL, we will attempt to send payment events to your endpoint.</li>
        <li>Webhook delivery is best-effort. Network failures and downtime can occur. You are responsible for securely receiving, validating, and processing webhook events.</li>
    </ul>

    <h3>8. Prohibited Activities</h3>
    <p>You may not use the Service for illegal activities, fraudulent transactions, or prohibited business categories under applicable law or network rules.</p>

    <h3>9. Termination and Suspension</h3>
    <p>We may suspend or terminate your account or API keys at any time if we suspect fraudulent activity, breach of these Terms, or risk to our system or partners.</p>

    <h3>10. Limitation of Liability</h3>
    <p>To the maximum extent permitted by law, {$name} and its operators shall not be liable for indirect, incidental, or consequential damages arising from your use of the Service.</p>

    <h3>11. Contact Us</h3>
    <p>If you have questions about these Terms, contact us at:</p>
    <ul>
        <li><strong>Support:</strong> <a href="mailto:{$supportEmail}">{$supportEmail}</a></li>
        <li><strong>Partnership:</strong> <a href="mailto:{$partnerEmail}">{$partnerEmail}</a></li>
        <li><strong>Location:</strong> {$location}</li>
        <li><strong>Website:</strong> <a href="{$websiteUrl}">{$websiteUrl}</a></li>
    </ul>
</div>
HTML;
    }


    public function render()
    {
        $page = Page::where('code', Page::TERMS_AND_CONDITIONS)->first();
        $terms = $page?->content;

        $isLegacy = false;
        if (is_string($terms)) {
            $lower = strtolower($terms);
            $isLegacy = str_contains($lower, 'ajo')
                || str_contains($lower, 'crypto')
                || str_contains($lower, 'gift card')
                || str_contains($lower, 'international transfer')
                || str_contains($lower, 'virtual card')
                || str_contains($lower, 'payzenter')
                || str_contains($lower, 'fitpay');
        }

        if (!is_string($terms) || trim($terms) === '' || $isLegacy) {
            $terms = $this->defaultTermsHtml();
        } else {
            $appName = config('app.name');
            $appHost = parse_url(config('app.url'), PHP_URL_HOST) ?: 'monietude.com';
            $terms = str_replace(['Payzenter', 'payzenter'], [$appName, strtolower($appName)], $terms);
            $terms = str_replace(
                ['support@payzenter.com', 'partner@payzenter.com', 'https://payzenter.com', 'payzenter.com'],
                ['support@' . $appHost, 'partner@' . $appHost, config('app.url'), $appHost],
                $terms
            );
        }

        return view('livewire.terms-and-condition', [
            'terms' => $terms,
        ])->extends('layouts.guest')->title('Terms and Conditions');
    }
}
