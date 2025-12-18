<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    //
    protected $fillable = ['name','amount','status','user_id'];


    public function checkOrderStatusForUD($order)
    {
        return  $order->statusList()->count();
    }

    // public function checkOrderStatus($orderId,$userId)
    // {
    //     return  $this->statusList()->where('order_id',$orderId)->where('user_id','!=',$userId)->count();
    // }

    public function statusList()
    {
        return $this->hasOne(OrderStatus::class,'order_id');
    }

}
