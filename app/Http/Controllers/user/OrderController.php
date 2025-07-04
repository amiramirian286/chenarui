<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function user_orders()
    {
        return view('user.user-orders');
    }
    public function order_detail($id)
    {
        $order = Order::findOrFail($id);
        // dd($order->order_details[1]->discounted_price);
        return view('user.order-detail', compact('id', 'order'));
    }
}
