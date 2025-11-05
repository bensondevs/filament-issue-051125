<?php

namespace App\Notifications\Purchase;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UnpaidPurchaseReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Purchase $purchase)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Unpaid Purchase Reminder')
            ->greeting('Hello!')
            ->line('You have an unpaid purchase on our application.')
            ->line('Please pay the purchase before the payment link is expired.')
            ->action('Pay', $this->purchase->midtrans_redirect_url)
            ->line('Thank you for using our application!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
