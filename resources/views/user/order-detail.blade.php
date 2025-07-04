@extends('layout.header')
@section('page_name')
    جزئيات سفارش #{{ $id }}
@endsection
@section('content')
    <x-breadcrumb title="جزئيات سفارش #{{ $id }}" :category="['سفارش‌های من', 'جزئیات سفارش #' . $id]" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-product" role="tabpanel"
                                aria-labelledby="pills-product-tab">
                                <div class="product-tab">
                                    <div class="title">
                                        <h2>جزئيات سفارش #{{ $id }}</h2>
                                    </div>
                                    <x-msg-handle />
                                    <div class="order-tab dashboard-bg-box">
                                        <h5 class="mb-3" style="font-weight:bold">تاریخ:
                                            {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($order->created_at)) }}
                                        </h5>
                                        <hr>
                                        <div class="row">
                                            <div class="col-lg-6">

                                                <p> <span style="font-weight:bold"> مجموع مبلغ سفارش: </span>
                                                    {{ number_format($order->total_price()) }} تومان
                                                </p>


                                                @if($order->orginal_prices()-$order->price+$order->send_price)
                                                    <p> <span style="font-weight:bold"> مجموع مبلغ تخفیف شما در این خرید:
                                                        </span>
                                                        {{ number_format($order->orginal_prices()-$order->price+$order->send_price) }} تومان
                                                    </p>
                                                @endif

                                                <p> <span style="font-weight:bold"> هزینه ارسال : </span>
                                                    {{ number_format($order->send->price) }} تومان
                                                </p>

                                                <p> <span style="font-weight:bold">مبلغ قابل پرداخت سفارش: </span>
                                                {{ number_format($order->price) }} تومان
                                                </p>

                                                <p> <span style="font-weight:bold"> نحوه ارسال : </span>
                                                    {{ $order->send->title }}
                                                </p>

                                              

                                            </div>
                                            <div class="col-lg-6">

                                                <p> <span style="font-weight:bold"> نام تحویل گیرنده : </span>
                                                    {{ $order->address->fname.' '.$order->address->lname }}
                                                </p>

                                                <p> <span style="font-weight:bold"> شماره تحویل گیرنده : </span>
                                                    {{ $order->address->name }}
                                                </p>

                                                <p> <span style="font-weight:bold"> عنوان آدرس محل تحویل : </span>
                                                    {{ $order->address->phone }}
                                                </p>


                                                <p> <span style="font-weight:bold"> آدرس محل تحویل: </span>
                                                {{ $order->address->province->title.' | '.$order->address->city->title.' | '.$order->address->neighbourhood->title.' - '.$order->address->address }}
                                                </p>


                                                <p> <span style="font-weight:bold"> کدپستی : </span>
                                                {{ $order->address->postcode }}
                                                </p>


                                                <p> <span style="font-weight:bold"> پلاک : </span>
                                                {{ $order->address->number }} - واحد : </span>
                                                {{ $order->address->unit }}
                                                </p>

                                                <p> <span style="font-weight:bold">وضعیت فعلی سفارش: </span>
                                                {{ $order->status ? $order->status->title : 'درحال بررسی' }}
                                                </p>

                                            </div>


                                        </div>

                                       @foreach($order->order_details as $detail)
                                       @php
                                       $product = $detail->product;
                                       @endphp
                                        <hr>
                                        <div class="row">

                                            <div class="col-lg-3">
                                                <img src="{{ asset('storage/'. $product->image_path) }}"
                                                    style="max-width:150px" />
                                            </div>

                                            <div class="col-lg-5">

                                                <a href="{{ route('product.detail',$product->id) }}">
                                                    <p> <span style="font-weight:bold"> {{ $product->fa_name }} </span>
                                                        <br>
                                                        {{ $product->en_name }}
                                                    </p>
                                                </a>
                                                @if(is_null($detail->discounted_price-$detail->price) || empty($detail->discounted_price-$detail->price) || $detail->discounted_price-$detail->price==0)
                                                    
                                                    <p> <span style="font-weight:bold"> قیمت : </span>
                                                        <?= number_format($detail->price) ?> تومان
                                                    </p>

                                                @else

                                                    <p> <span style="font-weight:bold"> قیمت اصلی : </span>
                                                        <?= number_format($detail->price/$detail->quantity) ?> تومان
                                                    </p>
                                                
                                                    <p> <span style="font-weight:bold"> قیمت با تخفیف : </span>
                                                        <?= number_format($detail->discounted_price/$detail->quantity) ?> تومان
                                                    </p>
                                                   
                                                @endif
                                            </div>

                                            <div class="col-lg-4">

                                                <p> <span style="font-weight:bold">{{ $detail->variety_detail->variety->title }} : </span>
                                                    {{ $detail->variety_detail->title }}
                                                </p>

                                                <p> <span style="font-weight:bold"> تعداد : </span>
                                                    {{$detail->quantity}}
                                                </p>


                                                <p> <span style="font-weight:bold"> مجموع : </span>
                                                    {{ number_format($detail->discounted_price)}} تومان
                                                </p>


                                            </div>
                                        </div>
                                        @endforeach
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
