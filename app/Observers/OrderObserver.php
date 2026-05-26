<?php

namespace App\Observers;

use App\Models\Order;
use App\Traits\TracksHistory;

class OrderObserver
{
    use TracksHistory;

    /**
     * Handle the Order "created" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function created(Order $order)
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function updated(Order $order)
    {
        //dd($order->isDirty());
        //dd($order->getOriginal());
        //dd($order->getAttributes());
        //dd($order->getChanges());
        //$changes = array_diff($order->getOriginal(), $order->getAttributes());
        //dd($changes);

        //History Logs
        //$this->track($order);

        $this->track($order, function ($value, $field) use ($order) {
            if ($field === 'status') {
                $value = getOrderStatus($value);
            } elseif ($field === 'pickup driver id') {
                $field = 'pickup driver';
                $value = $order->pickup_driver->name ?? '-';
            } elseif ($field === 'delivery driver id') {
                $field = 'delivery driver';
                $value = $order->delivery_driver->name ?? '-';
            }

            return [
                'body' => "Updated {$field} to ${value}",
            ];
        });
    }

    /**
     * Handle the Order "deleted" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function deleted(Order $order)
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function restored(Order $order)
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function forceDeleted(Order $order)
    {
        //
    }
}
