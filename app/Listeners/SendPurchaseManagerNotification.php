<?php

namespace App\Listeners;
use App\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PurchasemanagerNotification;

class SendPurchaseManagerNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $purchase_man = User::whereHas('roles', function ($query) {
            $query->where('id', 3);
        })->get();
        foreach ($event->info as $key => $value) {
            Notification::send($purchase_man, new PurchasemanagerNotification($value));
        }
    }
}
