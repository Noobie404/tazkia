<?php

namespace App\Events;

use App\User;
use Illuminate\Queue\SerializesModels;

class PurchaseManagerNotificationCreated
{
    use SerializesModels;

    public $info;

    /**
     * Create a new event instance.
     *
     * @param  Order  $order
     * @return void
     */
    public function __construct($info)
    {
        $this->info = $info;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    // public function broadcastOn()
    // {
    //     return new PrivateChannel('channel-name');
    // }
}
