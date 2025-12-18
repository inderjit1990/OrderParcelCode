<?php

namespace App\Listeners;

use App\Events\ChangeOrderStatusEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class OrderStatusListner
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ChangeOrderStatusEvent $event): void
    {
        \Log::info('call event and listener on change status');
    }
}
