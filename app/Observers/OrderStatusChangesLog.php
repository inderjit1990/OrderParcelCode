<?php

namespace App\Observers;

use App\Models\Order;

class OrderStatusChangesLog
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
            \Log::info("New order is created");

    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        //
        if($order->wasChanged('status'))
        {
            \Log::info("status has changed and checked by observer");
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
