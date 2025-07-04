<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Cart;
use App\Models\Contact;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductVarietyDetail;
use App\Models\Send;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment as zarinPay;
use Illuminate\Support\Str;

class OrderController extends Controller
{


    public function order_payment_gateway()
    {
        $total_price = $this->pre_order();
        if ($total_price instanceof \Illuminate\Http\RedirectResponse) {
            return $total_price; // اگر مقدار redirect باشد، همان را برگردان.
        }


        $domain = config('app.url');
        $transactionId = time() . rand(100, 99) . Auth::id();
        $invoice = (new Invoice)->amount($total_price);

        $send_id = Session::get('final_order_data.send_id');
        $address_id = Session::get('final_order_data.address_id');
        if (!$send_id || !$address_id) {
            return redirect()->route('cart.show')->with('error', 'خطایی در اطلاعات پرداخت رخ داده است. لطفاً مجدداً تلاش کنید.');
        }

        $callbackUrl = $domain . '/cart/callback-order?' . http_build_query([
            'price' => $total_price,
            'transactionId' => $transactionId,
            'send_id' => $send_id,
            'address_id' => $address_id
        ]);
        return zarinPay::callbackUrl($callbackUrl)
            ->purchase($invoice, function ($driver, $transactionId) {})
            ->pay()
            ->render();
    }


    public function order_payment_wallet()
    {
        $total_price = $this->pre_order();
        if ($total_price instanceof \Illuminate\Http\RedirectResponse) {
            return $total_price; // اگر مقدار redirect باشد، همان را برگردان.
        }

        $user = Auth::user();
        if ($user->wallet < $total_price) {
            return redirect()->route('cart.show')->with('error', 'موجودی کیف‌پول شما کافی نمی‌باشد.');
        }

        $send_id = Session::get('final_order_data.send_id');
        $address_id = Session::get('final_order_data.address_id');

        DB::beginTransaction();
        try {

            if (!$this->final_order($total_price, '2', $send_id, $address_id)) {
                DB::rollBack(); // حتماً قبل از return اجرا شود
                return redirect()->route('user.user-orders')->with('error', 'در ثبت سفارش شما خطایی رخ داده است لطفا با پشتیبانی تماس بگیرید.');
            }

            $user->wallet -= $total_price;
            $user->save();

            Cart::where('user_id', Auth::id())->delete();
            DB::commit();

            return redirect()->route('user.user-orders')->with('success', 'سفارش شما با موفقیت ثبت شد.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('user.user-orders')->with('error', 'مشکلی در پردازش سفارش شما پیش آمد. لطفا مجدداً تلاش کنید.');
        }
    }



    public function pre_order()
    {
        Cart::whereDoesntHave('productVariety')->delete();

        if (!Session::has('address_cart')) {
            return redirect()->route('address.show')->with('error', 'آدرس تحویل گیرنده انتخاب نشده است.');
        }
        if (!Session::has('send_cart')) {
            return redirect()->route('cart.show')->with('error', 'روش ارسال انتخاب نشده است.');
        }

        $send_id = Session::get('send_cart');
        $send = Send::find($send_id);
        if (!$send) {
            return redirect()->route('cart.show')->with('error', 'روش ارسال انتخاب شده معتبر نیست.');
        }

        $carts = Cart::where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'سبد خرید شما خالی است.');
        }

        foreach ($carts as $cart) {
            //// stock check
            if (!$cart->productVariety || $cart->productVariety->stock < $cart->quantity) {
                $productName = $cart->productVariety ? $cart->productVariety->product->fa_name : 'محصول نامشخص';
                $varietyName = $cart->productVariety ? $cart->productVariety->variety_detail->title : 'مشخصه نامشخص';

                return redirect()->route('cart.show')->with('error', 'موجودی کالا « ' . $productName . ' | ' . $varietyName . ' » کافی نمی‌باشد. لطفا سبد‌خرید خود را وایرایش کنید.');
            }
        }

        $paymentPrice = Cart::PaymentPrice();
        if ($paymentPrice == 0) {
            return redirect()->route('cart.show')->with('error', 'خطایی رخ داد . لطفا مجددا تلاش نمائید.');
        }

        Session::put('final_order_data', [
            'send_id' => $send_id,
            'address_id' => Session::get('address_cart'),
        ]);


        return $paymentPrice + $send->price;
    }



    public function callback_order(Request $request)
    {
        $request->validate([
            'Status' => 'required|string',
            'price' => 'required|numeric',
            'send_id' => 'required|integer',
            'address_id' => 'required|integer',
            'transactionId' => 'required|string'
        ]);

        if (!$request->has('Status') || $request->Status == 'OK') {
            if ($this->final_order($request->price, '3', $request->send_id, $request->address_id)) {
                Cart::where('user_id', Auth::id())->delete();
                return redirect()->route('user.user-orders')->with('success', 'سفارش شما با موفقیت ثبت شد.');
            } else {
                return redirect()->route('user.user-orders')->with('error', 'در ثبت سفارش شما خطایی رخ داده است لطفا با پشتیبانی تماس بگیرید.');
            }
        } else {
            Helper::insert_transaction(Auth::id(), null, $request->price, 3, '-200', $request->transactionId);
            return redirect()->route('cart.show')->with('error', 'در پرداخت سفارش شما خطایی رخ داده است لطفا دوباره امتحان کنید.');
        }
    }

    public function final_order($price, $type, $send_id, $address_id)
    {

        $send = Send::find($send_id);
        if (!$send) {
            return false;
        }
        $order = new Order;
        $order->user_id = Auth::id();
        $order->address_id = $address_id;
        $order->send_id = $send_id;
        $order->send_price = $send->price;
        $order->price = $price;
        $order->save();

        $carts = Cart::where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) {
            return false;
            // return redirect()->route('cart.show')->with('error', 'سبد خرید شما خالی است.');
        }
        foreach ($carts as $cart) {
            $order_detail = new OrderDetail;
            $order_detail->order_id = $order->id;
            $order_detail->product_id = $cart->product_id;
            $order_detail->variety_detail_id = $cart->variety_detail_id;
            $order_detail->quantity = $cart->quantity;
            $order_detail->price = $cart->quantity * $cart->price;
            if ($cart->discounted_price) {
                $order_detail->discounted_price = $cart->quantity * $cart->discounted_price;
            } else {
                $order_detail->discounted_price = $cart->quantity * $cart->price;
            }
            $order_detail->save();

            $product_variety = $cart->productVariety;
            if (!$product_variety) {
                return false; 
                // return redirect()->route('cart.show')->with('error', 'سبد خرید شما خالی است.');
            }
            $product_variety->stock -= $cart->quantity;
            $product_variety->save();
        }

        if (Str::contains(Auth::user()->fname, 'کاربرعزیز')) {
            $user_name = Auth::user()->fname;
        }else{
            $user_name = Auth::user()->fname . ' ' . Auth::user()->lname.' عزیز';
        }
        Helper::insert_transaction(Auth::id(), $order->id, $price, $type, '100', time() . rand(100, 99) . Auth::id());
        Helper::send_sms(2, Auth::user()->phone, 168616, ['fname', 'id'], [$user_name, $order->id]);

        $contact_sms = Contact::where('type', 'sms')->first();
        if ($contact_sms) {
            Helper::send_sms(2, $contact_sms->name, 489178, ['SHOPNAME', 'ID'], [config('app.shop_name'), $order->id]);
        }

        if (isset($order_detail) && isset($order->id)) {
            return true;
        }
        return false;
    }
}
