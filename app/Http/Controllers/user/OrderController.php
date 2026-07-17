<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\WebOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function user_orders()
    {
        $web_orders = WebOrder::where('payment_status', 'paid')->where('user_id', Auth::user()->id)->with('web_product')->orderByDesc('id')->get();
        return view('user.user-orders', compact('web_orders'));
    }
    public function order_detail($id)
    {
        $order = WebOrder::findOrFail($id);
        return view('user.order-detail', compact('id', 'order'));
    }
}
