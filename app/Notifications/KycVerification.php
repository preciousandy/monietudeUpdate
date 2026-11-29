<?php

namespace App\Notifications;

use App\Models\Kyc;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KycVerification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $kyc, public $reason = '')
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $status = strtolower((string) ($this->kyc->user->kyc_status ?? $notifiable->kyc_status ?? ''));

        if ($status === Kyc::STATUS_VERIFIED) {
            return (new MailMessage)
                ->subject('KYC Verification Approved')
                ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
                ->line('This is to inform you that your KYB/KYC verification was successful and you now have full access to use ' . config('app.name') . '.')
                ->action('Visit ' . config('app.name'), config('app.url'))
                ->line('Have a great day ahead!');
        }

        if ($status === Kyc::STATUS_INCOMPLETE) {
            return (new MailMessage)
                ->subject('KYB/KYC Review Not Complete — Action Required')
                ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
                ->line('We reviewed your merchant onboarding (KYB/KYC) submission, and your review is not yet complete due to the following issue(s):')
                ->line($this->reason ?: 'Please check your onboarding details and upload any missing documents or information.')
                ->action('Complete Your KYB Now', url('/onboarding'))
                ->line('Once updated, our compliance team will complete your verification right away.');
        }

        return (new MailMessage)
            ->subject('KYC Verification Update')
            ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
            ->line('Sorry to inform you that your KYB/KYC verification was rejected due to the reason below:')
            ->line($this->reason ?: 'Verification requirements were not met.')
            ->action('Update & Retry KYC', url('/onboarding'))
            ->line('Have a great day ahead!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $status = strtolower((string) ($this->kyc->user->kyc_status ?? $notifiable->kyc_status ?? ''));

        if ($status === Kyc::STATUS_VERIFIED) {
            return [
                'topic' => 'kyc_verification',
                'status' => Kyc::STATUS_VERIFIED,
                'message' => 'Your KYB/KYC verification was approved! You now have full merchant access on ' . config('app.name') . '.',
                'link' => url('/dashboard'),
            ];
        }

        if ($status === Kyc::STATUS_INCOMPLETE) {
            return [
                'topic' => 'kyc_verification',
                'status' => Kyc::STATUS_INCOMPLETE,
                'reason' => $this->reason,
                'message' => 'KYB Review Not Complete: ' . ($this->reason ?: 'Please update your onboarding details.'),
                'link' => url('/onboarding'),
            ];
        }

        return [
            'topic' => 'kyc_verification',
            'status' => Kyc::STATUS_REJECTED,
            'reason' => $this->reason,
            'message' => 'KYC Rejected: ' . ($this->reason ?: 'Please review and resubmit your KYC details.'),
            'link' => url('/onboarding'),
        ];
    }
}
