<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\Transaction;
use App\Models\WebOrder;
use App\Models\WebProduct;
use Auth;
use Illuminate\Support\Facades\Log;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;
use Illuminate\Support\Facades\DB;

class WebOrderService
{
    public function createOrder(int $productId, ?string $des = null): WebOrder
    {
        $product = WebProduct::findOrFail($productId);

        return WebOrder::create([
            'user_id' => auth()->id(),
            'web_product_id' => $product->id,
            'price' => $product->price,
            'status' => 'pending',
            'des' => $des,
            'payment_status' => 'pending',
        ]);
    }

    public function initiatePayment(WebOrder $order)
    {
        // ۱. ساخت اینویس
        $invoice = (new Invoice)->amount($order->price);

        // ۲. تعریف آدرس Callback به صورت دستی
        // مسیر 'payment.callback' باید نام روت شما در routes/web.php باشد
        $callbackUrl = route('web.order-payment-callback');

        // ۳. استفاده از متد callbackUrl قبل از pay()
        return Payment::callbackUrl($callbackUrl)
            ->purchase($invoice, function ($driver, $transactionId) use ($order) {
                $order->update(['authority' => $transactionId]);
            })->pay()->render();
    }

    public function verifyPayment(string $authority, int $amount)
    {
        $order = WebOrder::where('authority', $authority)->firstOrFail();

        try {
            // تایید پرداخت با استفاده از فاساد Payment
            $receipt = Payment::amount($amount)->verify();

            $order->update([
                'payment_status' => 'paid',
                'reference_id' => $receipt->getReferenceId(),
                'paid_at' => now(),
            ]);

            Transaction::create([
                'user_id' => Auth::user()->id,
                'price' => $amount,
                'referenceId' => $receipt->getReferenceId(),
                'type' => '3',
                'status' => 100,
                'authority' => $authority
            ]);
            return $order;
        } catch (\Exception $e) {
            // در صورت بروز خطا یا لغو پرداخت
            $order->update(['status' => 'failed']);
            Log::info($e->getMessage());
            throw $e; // خطا را پرتاب کنید تا در کنترلر مدیریت شود
        }
    }
}
