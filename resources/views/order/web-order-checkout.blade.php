@extends('layout.header')
@section('page_name')
    خلاصه سفارش
@endsection

@section('content')
    <x-breadcrumb title="تکمیل سفارش" :category="['فروشگاه سایت آماده', 'تکمیل سفارش']" subtitle="تکمیل سفارش سایت آماده شرکت برنامه نویسی چنارخیام" />
    <x-msg-handle/>
    <div class="container pb-4 mb-2">
        <div class="row">
            <div class="col-xl-12 col-lg-12 pb-5">
                <div class="wizard">
                    <form method="post" action="{{ route('web.order-payment') }}">
                        @csrf
                        <div class="wizard-body">
                            <h3 class="h5 pb-3">کاربر گرامی، لطفا قبل از ثبت نهایی سفارش، آن را به دقت بررسی فرمایید</h3>
                            <div class="cart-item d-md-flex justify-content-between pl-2 box-shadow-none">
                                <div class="px-3 my-3">
                                    <a class="cart-item-product" href="shop-single.html">
                                        <div class="cart-item-product-thumb">
                                            <img src="{{ asset('storage/' . $product->image_path) }}"
                                                alt="{{ $product->title }}">
                                        </div>
                                        <div class="cart-item-product-info">
                                            <h4 class="cart-item-product-title">{{ $product->title }}</h4>
                                            <span><strong>نوع: </strong>
                                                {{ $product->category?->title }}</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-3 my-3 text-center">
                                    <div class="cart-item-label">قابل پرداخت</div><span class="text-xl font-weight-medium">
                                        {{ number_format($product?->price) }} تومان</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <h4 class="h6">سفارش به نام: </h4>
                                    <ul class="list-unstyled">
                                        <li><span class="text-muted">نام: </span>{{ Auth::user()->fname }}</li>
                                        <li><span class="text-muted">نام خانوادگی: </span>{{ Auth::user()->lname ?? '-' }}
                                        </li>
                                        <li><span class="text-muted">آدرس ایمیل: </span>{{ Auth::user()->email ?? '-' }}
                                        </li>
                                        <li><span class="text-muted">شماره تلفن: </span>{{ Auth::user()->phone }}</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <h4 class="h6">روش پرداخت:</h4>
                                    <ul class="list-unstyled">
                                        <li><span class="">درگاه پرداخت زرین پال</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="form-group">
                                <input name="web_product_id" value="{{ $product->id }}" hidden />
                                <label class="" for="checkout-fn">درصورتی که توضیحاتی دارید در این قسمت وارد
                                    کنید</label>
                                <textarea class="form-control" type="text" maxlength="191" id="checkout-fn" name="des"></textarea>
                            </div>
                        </div>
                        <div class="wizard-footer d-flex justify-content-between">
                            <button class="btn btn-primary my-2" type="submit">تکمیل سفارش</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
