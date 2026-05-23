@extends('layout.header')
@section('page_name')
خلاصه سفارش
@endsection

@section('content')
    <x-breadcrumb title="خلاصه سفارش" :category="['خدمات', 'خلاصه سفارش']" />

    <section class="checkout-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row g-sm-4 g-3">

                <x-msg-handle />
                <x-checkout-sidebar />

                <div class="col-xxl-9 col-lg-8">
                    <div class="tab-content" id="progressBar">
                        <div class="tab-pane active" id="p-options" role="tabpanel" aria-labelledby="payment-option">
                            <h2 class="tab-title">گزینه های پرداخت</h2>
                            <div class="row g-sm-4 g-2">
                                <div class="col-xxl-7 col-lg-12 col-md-5 order-xxl-2 order-lg-1 order-md-2 mb-5">
                                    <div class="summery-box">
                                        <div class="summery-header bg-white">
                                            <h3>خلاصه سفارش</h3>
                                        </div>
                                        <ul class="summery-contain bg-white custom-height">

                                            @foreach ($carts as $cart)
                                                <li>
                                                    <div>
                                                        <h4 style="padding-left: 25px;text-align: right;text-align-last: justify;">
                                                        {{ $cart->product->fa_name }} 
                                                            <span> - تعداد:
                                                                {{ $cart->quantity }}
                                                            </span>
                                                        </h4>
                                                        @if(!is_null($cart->product_variant_id))
                                                            @php
                                                            $product_variant = $cart->product_variant;
                                                            @endphp
                                                            @foreach ($product_variant->product_variant_details as $product_variant_detail)
                                                            
                                                                <span>
                                                                    {{ $product_variant_detail?->product_variety_detail?->variety_detail?->title }} @if($loop->iteration < count($product_variant->product_variant_details)) - @endif
                                                                </span>
                                                            @endforeach
                                                        @endif

                                                    </div>

                                                    <h4 class="price">
                                                        @if ($cart->discounted_price)
                                                            {{ $cart->quantity.' × '.number_format($cart->discounted_price) }}
                                                        @else
                                                            {{ $cart->quantity.' × '.number_format($cart->price)}}
                                                        @endif
                                                        تومان
                                                    </h4>
                                                </li>
                                            @endforeach
                                        </ul>

                                        <ul class="summery-total bg-white">
                                            <li>
                                                <h4>جمع</h4>
                                                <h4 class="price"> {{ number_format(App\Models\Cart::TotalPrice()) }} تومان
                                                </h4>
                                            </li>

                                            <li>
                                                <h4>هزینه ارسال</h4>
                                                <h4 class="price">
                                                    @if($send_price)
                                                    {{ number_format($send_price) }} تومان
                                                    @else
                                                        رایگان
                                                    @endif

                                                </h4>
                                            </li>
                                            <li class="list-total">
                                                <h4>جمع کل (تومان)</h4>
                                                <h4 class="price">
                                                    {{ number_format($send_price + App\Models\Cart::TotalPrice()) }}</h4>
                                            </li>
                                        </ul>
                                    </div>
                                </div>


                                <div class="col-xxl-5 col-lg-12 col-md-5 order-xxl-2 order-lg-1 order-md-2 mt-5">

                                    <div class="summery-box">
                                        <div class="summery-header bg-white">
                                            <h3>پرداخت درگاه بانکی</h3>
                                        </div>

                                        <ul class="summery-total bg-white">

                                            <li>
                                                <h4>درگاه</h4>
                                                <h4 class="price">زرین پال</h4>
                                            </li>


                                            <li class="list-total">
                                                <form method="POST" action="{{ route('order.payment.gateway') }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-animation">تایید و پرداخت
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="summery-box mt-4">
                                        <div class="summery-header bg-white">
                                            <h3>پرداخت از کیف پول</h3>
                                        </div>

                                        <ul class="summery-total bg-white">

                                            <li>
                                                <h4>موجودی کیف پول شما</h4>
                                                <h4 class="price">{{ number_format(Auth::user()->wallet) }} تومان</h4>
                                            </li>

                                            @if(Auth::user()->wallet>($send_price + App\Models\Cart::TotalPrice()))
                                            <li class="list-total">
                                                <form method="POST" action="{{ route('order.payment.wallet') }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-animation">تایید و پرداخت
                                                    </button>
                                                </form>
                                            </li>
                                            @else
                                            <li class="list-total">
                                                <button type="button" disabled class="btn btn-animation" style="    background: #818181 !important;">عدم موجودی
                                                </button>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>


            </div>
        </div>
    </section>
@endsection
