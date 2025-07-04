<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\City;
use App\Models\Neighbourhood;
use App\Models\Product;
use App\Models\ProductVarietyDetail;
use App\Models\Province;
use App\Models\Send;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function cart_show()
    {
        Cart::whereDoesntHave('productVariety')->delete();
        
        if (Auth::check()) {
            $user_id = Auth::id();
            $carts = Cart::where('user_id', $user_id)->get();
        } else {
            $user_key = Session::get('user_key');
            $carts = Cart::where('user_key', $user_key)->whereNotNull('user_key')->get();
        }
        return view('order.cart', compact('carts'));
    }


    public function cart_update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'sub_variety_id' => 'required|integer|exists:variety_details,id',
            'quantity' => 'required|integer',
        ]);

        Cart::whereDoesntHave('productVariety')->delete();

        $product_variety_detail = ProductVarietyDetail::where('variety_detail_id', $request->sub_variety_id)->where('product_id', $request->product_id)->first();
        $user_id = null;
        $user_key = null;
        if (Auth::check()) {
            $user_id = Auth::id();
            $check = Cart::where('user_id', $user_id)
                ->where('product_id', $request->product_id)
                ->where('variety_detail_id', $request->sub_variety_id)->first();
        } else {
            if (!Session::has('user_key')) {
                Session::put('user_key', Str::uuid()->toString());
            }
            $user_key = Session::get('user_key');
            $check = Cart::where('user_key', $user_key)
                ->whereNotNull('user_key')
                ->where('product_id', $request->product_id)
                ->where('variety_detail_id', $request->sub_variety_id)->first();
        }

        if (!$product_variety_detail) {
            return redirect()->back()->with('error', 'شناسه کالا صحیح نمی‌باشد.');
        }
        // ***********************dd($product_variety_detail->stock);
        if ($check && $product_variety_detail->stock < $request->quantity) {
            return redirect()->back()->with('error', 'موجودی کالا کافی نمی‌باشد.');
        }
        if ($check && $product_variety_detail->max < $request->quantity + $check->quantity) {
            return redirect()->back()->with('error', 'حداکثر میزان سفارش این محصول رعایت نشده است.');
        }
        if ($check && $product_variety_detail->min > $request->quantity + $check->quantity) {
            return redirect()->back()->with('error', 'حداقل میزان سفارش این محصول رعایت نشده است.');
        }

        DB::transaction(function () use ($request, $user_id, $user_key, $check, $product_variety_detail) {
            if ($check) {
                if ($request->quantity > 0) {
                    $check->quantity  = $check->quantity + $request->quantity;
                    $check->price  = $product_variety_detail->price;
                    if ($product_variety_detail->discounted_price) {
                        $check->discounted_price  = $product_variety_detail->discounted_price;
                    }
                    $check->save();
                } else {
                    $check->delete();
                }
            } else {
                $new_cart = new Cart;
                if (Auth::check()) {
                    $new_cart->user_id = $user_id;
                } else {
                    $new_cart->user_key = $user_key;
                }
                $new_cart->product_variety_detail_id = $product_variety_detail->id;
                $new_cart->product_id = $request->product_id;
                $new_cart->variety_detail_id = $request->sub_variety_id;
                $new_cart->quantity = $request->quantity;
                $new_cart->price = $product_variety_detail->price;
                if ($product_variety_detail->discounted_price) {
                    $new_cart->discounted_price = $product_variety_detail->discounted_price;
                }
                $new_cart->save();
            }
        });

        return redirect()->back()->with('success', 'کالا با موفقیت به سبد شما اضافه شد.');
    }


    public function cartUpdate(Request $request)
    {
        $stock = [];
        $max = [];
        $min = [];

        Cart::whereDoesntHave('productVariety')->delete();
        
        foreach ($request->cart_id as $key => $cart_id) {

            $product_variety_detail = ProductVarietyDetail::where('variety_detail_id', $request->variety_detail_id[$key])->where('product_id', $request->product_id[$key])->first();

            $check = Cart::findOrFail($cart_id);

            if (!$product_variety_detail) {
                return redirect()->back()->with('error', 'شناسه کالا صحیح نمی‌باشد.');
            }
            if ($product_variety_detail->stock < $request->quantity[$key]) {
                $stock[] = 'موجودی محصول «' . $check->product->fa_name . ' | ' . $product_variety_detail->variety_detail->variety->title . ' : ' . $product_variety_detail->variety_detail->title . '»  کافی نمی‌باشد ';
                continue;
                // return redirect()->back()->with('error', 'موجودی کالا کافی نمی‌باشد.');
            }
            if ($check && $product_variety_detail->max < $request->quantity[$key]) {
                $max[] = 'حداکثر میزان سفارش محصول «' . $check->product->fa_name . ' | ' . $product_variety_detail->variety_detail->variety->title . ' : ' . $product_variety_detail->variety_detail->title . '» رعایت نشده است. ';
                continue;
                // return redirect()->back()->with('error', 'حداکثر میزان سفارش این محصول رعایت نشده است.');
            }
            if ($check && $product_variety_detail->min > $request->quantity[$key]) {
                $min[] = 'حداقل میزان سفارش محصول «' . $check->product->fa_name . ' | ' . $product_variety_detail->variety_detail->variety->title . ' : ' . $product_variety_detail->variety_detail->title . '» رعایت نشده است. ';
                continue;
                // return redirect()->back()->with('error', 'حداقل میزان سفارش این محصول رعایت نشده است.');
            }

            if ($check) {
                if ($request->quantity[$key] > 0) {
                    $check->quantity  = $request->quantity[$key];
                    $check->price  = $product_variety_detail->price;
                    if ($product_variety_detail->discounted_price) {
                        $check->discounted_price  = $product_variety_detail->discounted_price;
                    }
                    $check->save();
                } else {
                    $check->delete();
                }
            }
        }

        if (count($stock) > 0 || count($max) > 0 || count($min) > 0) {
            // dd('**', $stock, $max, $min);
            return redirect()->route('cart.show')
                ->with('stock', $stock)
                ->with('max', $max)
                ->with('min', $min);
        }

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return redirect()->route('cart.show')->with('success', 'سبد خرید با موفقیت بروزرسانی شد.');
    }


    public function cart_delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:carts,id',
        ]);
        Cart::findOrFail($request->id)->delete();
        return redirect()->back()->with('success', 'کالا با موفقیت از سبد خرید شما حذف شد.');
    }


    public function address_show()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        $provinces = Province::all();
        $cities = City::all();
        $neighbourhoods = Neighbourhood::all();
        return view('order.address', compact('addresses', 'provinces', 'cities', 'neighbourhoods'));
    }

    public function send_show(Request $request)
    {
        if (Session::has('address_cart')) {
            Session::forget('address_cart');
        }
        Session::put('address_cart', $request->address);

        $sends = Send::all();
        return view('order.send', compact('sends'));
    }


    public function checkout_show(Request $request)
    {
        if (Session::has('send_cart')) {
            Session::forget('send_cart');
        }
        Session::put('send_cart', $request->sendMethod);

        $carts = Cart::where('user_id', Auth::id())->get();
        $send_price = Send::findOrFail($request->sendMethod)->price;
        return view('order.checkout', compact('carts', 'send_price'));
    }
}
