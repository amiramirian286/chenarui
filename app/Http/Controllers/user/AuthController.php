<?php

namespace App\Http\Controllers\user;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Cart;
// use App\Models\ProductVarietyDetail;
use App\Models\Review;
use App\Models\User;
use Cryptommer\Smsir\Smsir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Contact;
use Log;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function auth(Request $request)
    {
        // Honeypot
        if ($request->filled('robot_field')) {
            abort(403, 'Access denied');
        }

        // Rate limit for requesting OTP
        // if (rate_limiter()->tooManyAttempts('login:' . $request->ip(), 5)) {
        //     return back()->with('error', 'تعداد تلاش‌های شما زیاد بوده است. لطفاً یک دقیقه دیگر تلاش کنید.');
        // }
        // rate_limiter()->hit('login:' . $request->ip(), 60);

        $request->validate([
            'phone' => 'required|regex:/(09)[0-9]{9}/|digits:11|numeric',
        ]);

        $phone = Helper::convert(preg_replace('/\s+/', '', $request->phone));

        $user = User::where('phone', $phone)->first();

        if (empty($user)) {
            $user = new User;
            $user->phone = $phone;
            $user->save();
        } elseif ($user->has_access == 0) {
            $phoneContact = Contact::where('type', 'phone')->first();
            return redirect()->back()->with(
                'error',
                'دسترسی شما مسدود شده است لطفا با پشتیبانی به شماره ' .
                $phoneContact->name . 'تماس بگیرید.' ?? '0912 344 4547 تماس بگیرید'
            );
        }

        $verification_code = random_int(10000, 99999);

        $user->phone_verify_code = Hash::make($verification_code, [
            'rounds' => 12,
        ]);

        $user->save();

        Session::put('phone', $phone);
        Session::put('verification_code', $user->phone_verify_code);

        if (Helper::send_sms(2, $phone, '200250', ['code', 'shopname'], [$verification_code, 'شرکت برنامه نویسی چنارخیام'])) {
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
        // Honeypot
        if ($request->filled('robot_field')) {
            abort(403, 'Access denied');
        }

        // Rate limit for entering OTP
        // if (rate_limiter()->tooManyAttempts('verify:' . $request->ip(), 5)) {
        //     return back()->with('error', 'تعداد تلاش‌های شما زیاد بوده است. لطفاً یک دقیقه دیگر تلاش کنید.');
        // }
        // rate_limiter()->hit('verify:' . $request->ip(), 60);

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

            $user_key = session()->getId();

            Session::flush();
            Auth::login($user);

            // انتقال سبد خرید
            $carts = Cart::where('user_key', $user_key)->whereNotNull('user_key')->get();
            foreach ($carts as $cart) {
                $cart->user_key = null;
                $cart->user_id = Auth::id();
                $cart->save();
            }

            // انتقال نظرات
            $reviews = Review::where('user_key', $user_key)->whereNotNull('user_key')->get();
            foreach ($reviews as $review) {
                $review->user_key = null;
                $review->user_id = Auth::id();
                $review->save();
            }

            return redirect()->route('user.dashboard');
        }

        return redirect()->back()->with('error', 'کد اشتباه است.');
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
