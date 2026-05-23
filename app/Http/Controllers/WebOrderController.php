<?php

namespace App\Http\Controllers;

use App\Models\WebOrder;
use App\Models\WebProduct;
use App\Services\WebOrderService;
use Illuminate\Http\Request;

class WebOrderController extends Controller
{
    protected $webOrderService;

    // تزریق سرویس در سازنده
    public function __construct(WebOrderService $webOrderService)
    {
        $this->webOrderService = $webOrderService;
    }
    public function web_order_checkout(Request $request)
    {
        $product = WebProduct::where('id', $request->id)->firstOrFail();
        return view('order.web-order-checkout', compact('product'));
    }

    // متد شروع پرداخت
    public function pay(Request $request)
    {
        // ۱. اعتبارسنجی ورودی
        $request->validate([
            'web_product_id' => 'required|exists:web_products,id',
            'des' => 'nullable|max:191',
        ]);

        $order = $this->webOrderService->createOrder($request->web_product_id, $request->des);

        return $this->webOrderService->initiatePayment($order);
    }

    public function callback(Request $request)
    {
        $authority = $request->query('Authority');
        $status = $request->query('Status');

        if ($status !== 'OK') {
            return redirect()->route('user.user-orders')->with('error', 'مشکلی در پردازش سفارش شما پیش آمد. لطفا مجدداً تلاش کنید.');
        }

        try {
            $order = WebOrder::where('authority', $authority)->firstOrFail();

            $this->webOrderService->verifyPayment($authority, $order->price);

            return redirect()->route('user.user-orders')->with('success', 'سفارش شما با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            return redirect()->route('user.user-orders')->with('error', 'مشکلی در پردازش سفارش شما پیش آمد. لطفا مجدداً تلاش کنید.');
        }
    }
}
