<?php

namespace App\Jobs\Purchase;

use App\Models\Purchase;
use App\Notifications\Purchase\UnpaidPurchaseReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class SendUnpaidPurchaseReminders implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Purchase::unpaid()->shouldRemindNow()
            ->whereHas('leadCapture', fn (Builder $query): Builder => $query->whereNotNull('email'))
            ->get()
            ->filter(fn (Purchase $purchase): bool => filled($purchase->getReminderEmail()))
            ->each(function (Purchase $purchase) {
                if (! $recipient = $purchase->getReminderEmail()) {
                    return;
                }

                $notification = new UnpaidPurchaseReminderNotification($purchase);
                Notification::route('mail', $recipient)->notify($notification);
            });
    }
}
