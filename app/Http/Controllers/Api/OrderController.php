<?php

namespace App\Http\Controllers\Api;

use App\Events\ChangeOrderStatusEvent;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeStatusOrderFormRequest;
use App\Http\Requests\CreateOrderFormRequest;
use App\Http\Requests\DeleteOrderFormRequest;
use App\Http\Requests\updateOrderFormRequest;
use App\Http\Resources\OrderApiResponse;
use App\Models\OrderStatus;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function createOrder(CreateOrderFormRequest $request)
    {
        
        $data = $request->validated();
        $order = Order::create([
            'name'=>$data['name'],
            'amount'=>$data['amount'],
            'user_id'=>auth()->id()
        ]);
        return new OrderApiResponse($order);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(updateOrderFormRequest $request)
    {
        
        $data = $request->validated();
        $user = auth()->user();
        $order = Order::where(['id'=>$data['order_id'],'user_id'=>$user->id])->first();
        if(!$order)
        {
            return response()->json([
                'Message'=>"Order Is not belongs to you"
            ],401);
        }

      if($order->status != 1)
        {
            return response()->json([
                'Message'=>"Can not be update the order. Order is in dispatch status"
            ],401);
        }

        $order->update([
            'name'=>$data['name'],
            'amount'=>$data['amount'],
        ]);
        return new OrderApiResponse($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteOrderFormRequest $request)
    {
        $data = $request->validated();
        $user = auth()->user();
        $order = Order::where(['id'=>$data['order_id'],'user_id'=>$user->id])->first();        
        if(!$order)
        {
            return response()->json([
                'Message'=>"This Order Is not belongs to you."
            ],401);
        }

        if($order->status != 1)
        {
            return response()->json([
                'Message'=>"Can not delete the order. Order is in dispatch status"
            ],401);
        }

        $order->delete();
        return response()->json([
            'message'=>"Order has been deleted."
        ]);
    }

     public function changeOrderStatus(ChangeStatusOrderFormRequest $request)
    {
        
        $data = $request->validated();
        $user = auth()->user();
        $order = Order::where(['id'=>$data['order_id'],'user_id'=>$user->id])->first();
        if(!$order)
        {
            return response()->json([
                'Message'=>"Order Is not belongs to you"
            ],401);
        }

        $shipStatus =  OrderStatus::where('order_id',$order->id)->where('user_id','!=',$user->id)->count();
        if($shipStatus)
        {
            return response()->json([
                'Message'=>"Can not be change the order status. Order is already in dispatch status"
            ],401);
        }elseif($order->status < 1)
        {
            return response()->json([
                'Message'=>"Wrong Order status"
            ],401);
        }elseif($order->status == $data['order_status'])
        {
            return response()->json([
                'Message'=>"Order is already in same status"
            ]);
        }elseif($order->status > $data['order_status'])
        {
            return response()->json([
                'Message'=>"Order can not move to previous status"
            ]);
        }elseif($data['order_status'] == 3 &&  $order->status ==1)
        {
            return response()->json([
                'Message'=>"Order can not move direct to shiped status need to be paid"
            ]);
        }

        $orderDetail = $order;
        $order->update([
            'status'=>$data['order_status'],
        ]);
        
        event(new ChangeOrderStatusEvent($orderDetail));

        return response()->json([
            'message'=>"Status Change successfuly.",
            'current_status'=>(($data['order_status']==2)?"Paid":"Shiped")
        ]);
    }

}
