<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WalletPrice;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Shetabit\Payment\Facade\Payment as zarinPay;
use Shetabit\Multipay\Invoice;

class WalletController extends Controller
{

    public function user_withdraw()
    {
        return view('user.user-withdraw');
    }

    public function user_wallet()
    {
        $wallet_price = WalletPrice::all();
        $transactions = Transaction::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('user.user-wallet', compact('wallet_price', 'transactions'));
    }

    public function wallet_charge_request(Request $request)
    {
        // dd($request->wallet);
        $wallet = $request->wallet;
        $user_id = Auth::user()->id;

        if ($wallet >= 5000) {

            if ($wallet < 5000) {
                return redirect()->back()->with('error', 'پرداخت از طریق درگاه برای مبالغ زیر 5,000 تومان مجاز نمی‌باشد.');
            }

            if ($wallet > 99000000) {
                return redirect()->back()->with('error', 'پرداخت از طریق درگاه برای مبالغ بالای 99,000,000 تومان مجاز نمی‌باشد.');
            }
            $transaction_id = time() . rand(100, 99) . $user_id;
            $invoice = (new Invoice)->amount($wallet)->transactionId($transaction_id);
            $domain = config('app.url');
            $transactionId = $invoice->getTransactionId();
            return zarinPay::callbackUrl($domain . '/profile/wallet-charge-callback?wallet=' . $wallet . '&user_id=' . $user_id . '&transactionId=' . $transactionId)->purchase($invoice, function ($driver, $transactionId) {})->pay()->render();
        } else {
            return redirect()->back()->with('error', 'حداقل مبلغ جهت شارژ کیف پول 5000 تومان می‌باشد.');
        }
    }
    public function wallet_charge_callback(Request $request)
    {

        if ($request->Status == 'OK') {
            $user_id = $request->user_id;
            $wallet = $request->wallet;

            $model = User::find($user_id);
            $model->wallet += $wallet;
            $model->save();

            $transaction = new Transaction;

            $transaction->user_id = $user_id;
            $transaction->price = $wallet;
            $transaction->referenceId = $request->transactionId;
            $transaction->type = 1;
            $transaction->status = 100;

            $transaction->save();

            return redirect()->route('user.user-wallet')->with('success', 'کیف پول با موفقیت شارژ شد.');
        } else {
            $user_id = $request->user_id;
            $wallet = $request->wallet;

            // $model = User::find($user_id);
            // $model->wallet += $wallet;
            // $model->save();

            $transaction = new Transaction;

            $transaction->user_id = $user_id;
            $transaction->price = $wallet;
            $transaction->type = 1;
            $transaction->status = -200;
            $transaction->referenceId = $request->transactionId;
            $transaction->save();
            return redirect()->route('user.user-wallet')->with('error', 'شارژ کیف‌پول شما با خطا مواجه شد لطفا دوباره امتحان کنید.');
        }
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'price' => 'required|numeric|min:50000',
        ], [
            'price.min' => 'مبلغ درخواستی نمی تواند کمتر از ۵۰.۰۰۰ تومان باشد.',
            'price.required' => 'مبلغ درخواستی را وارد نکرده اید.',
            'price.numeric' => 'مبلغ درخواستی فقط باید با ارقام انگلیسی وارد شود.',
        ]);
        $user_id = Auth::user()->id;
        if (Auth::user()->wallet < $request->price) {
            return redirect()->back()->with('error', 'موجودی کیف پول شما از مقدار درخواستی کمتر است.');
        } else {
            $check_withdraw = Withdrawal::where('user_id', $user_id)->where('status', 0)->get();
            if (count($check_withdraw) > 0) {
                return redirect()->back()->with('error', 'شما یک درخواست دردست بررسی دارید و نمی توانید درخواست جدیدی ثبت کنید.');
            } else {
                $withdrawal = new Withdrawal;
                $withdrawal->user_id = $user_id;
                $withdrawal->price = $request->price;
                $withdrawal->wallet = Auth::user()->wallet;
                $withdrawal->save();
                return redirect()->back()->with('success', 'درخواست شما با موفقیت ثبت شد.');
            }
        }
    }
}
