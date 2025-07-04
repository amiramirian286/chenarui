<?php

namespace App\Http\Controllers\user;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductVarietyDetail;
use App\Models\Review;
use App\Models\User;
use Cryptommer\Smsir\Smsir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Contact;

class AuthController extends Controller
{
    
    public function login()
    {
        return view('auth.login');
    }


    public function auth(Request $request)
    {
        $request->validate([
            'phone' => 'required|regex:/(09)[0-9]{9}/|digits:11|numeric',
        ]);

        $phone = Helper::convert(preg_replace('/\s+/', '', $request->phone));
        // if (!$phone) {
        //     $phone = Session::get('phone');
        // }

        $user = User::where('phone', $phone)->first();

        if (empty($user)) {
            $user = new User;
            $user->phone = $phone;
            $user->save();
        }elseif($user->has_access == 0){
            $phoneContact = Contact::where('type', 'phone')->first();
            return redirect()->back()->with('error', 'دسترسی شما مسدود شده است لطفا با پشتیبانی به شماره '.
            $phoneContact->name.'تماس بگیرید.' ?? '0912 344 4547 تماس بگیرید'
            );
        }
        
        $verification_code = random_int(10000, 99999);

        $user->phone_verify_code = Hash::make($verification_code, [
            'rounds' => 12,
        ]);
        
        $user->save();

        Session::put('phone', $phone);
        Session::put('verification_code', $user->phone_verify_code);

        if (Helper::send_sms(2, $phone, '986111', ['code', 'shopname'], [$verification_code, config('app.shop_name')])) {
            return redirect()->route('user.verification');
        } else {
            return redirect()->back()->with('error', 'رمز یکبار مصرف ارسال نشد.');
        }
    }

    public function verification()
    {
        return view('auth.verification');
    }
    

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|regex:/[0-9]{5}/|digits:5|numeric',
        ]);

        $code = Helper::convert(preg_replace('/\s+/', '', $request->code));

        $phone = Session::get('phone');
        $verification_code = Session::get('verification_code');

        $user = User::where('phone', $phone)->first();
        if ($user && Hash::check($code, $verification_code)) {
            $user->phone_verified_at = now();
            $user->phone_verify_code = null;
            $user->save();

            ////// Cart
            $user_key = Session::get('user_key');

            Session::flush();
            Auth::login($user);

            $carts = Cart::where('user_key', $user_key)->whereNotNull('user_key')->get();
            if ($carts->count() > 0) {
                foreach ($carts as $cart) {
                    
                    $check = Cart::where('user_id', Auth::id())->where('product_id', $cart->product_id)->where('variety_detail_id', $cart->variety_detail_id)->first();
                    // ***********************dd($product_variety_detail->stock);
                    if ($check && $check->productVariety->stock < $cart->quantity + $check->quantity) {
                        return redirect()->route('cart.show')->with('error', 'موجودی کالا کافی نمی‌باشد.');
                    }
                    if ($check && $check->productVariety->max < $cart->quantity + $check->quantity) {
                        return redirect()->route('cart.show')->with('error', 'حداکثر میزان سفارش این محصول رعایت نشده است.');
                    }
                    if ($check && $check->productVariety->min > $cart->quantity + $check->quantity) {
                        return redirect()->route('cart.show')->with('error', 'حداقل میزان سفارش این محصول رعایت نشده است.');
                    }

                  
                    if ($check) {
                        $check->quantity  = $check->quantity + $check->quantity;
                        $check->price  = $check->productVariety->price;
                        $check->discounted_price  = $check->productVariety->discounted_price;
                        $check->save();
                    } else {
                        $cart->user_key = null;
                        $cart->user_id = Auth::id();
                        $cart->save();
                    }
                }
                return redirect()->route('cart.show');
            }

            $reviews = Review::where('user_key', $user_key)->whereNotNull('user_key')->get();
            if ($reviews->count() > 0) {
                foreach ($reviews as $review) {
                    $review->user_key = null;
                    $review->user_id = Auth::id();
                    $review->save();
                }
            }




            return redirect()->route('user.dashboard');
        } else {
            return redirect()->back()->with('error', 'کد اشتباه است.');
        }
    }


    public function dashboard()
    {
        return view('user.dashboard');
    }
    

    public function logout()
    {
        Auth::logout();
        return redirect()->route('index');
    }
}
