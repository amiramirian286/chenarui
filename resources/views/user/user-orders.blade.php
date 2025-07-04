@extends('layout.header')
@section('page_name')
    سفارش‌های من
@endsection
@section('content')
    <x-breadcrumb title="سفارش‌های من" :category="['سفارش‌های من']" />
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
                                        <h2>لیست سفارش‌های من</h2>
                                    </div>
                                    <x-msg-handle />
                                    <div class="table-responsive dashboard-bg-box">
                                        @if (count(Auth::user()->orders) > 0)
                                            <table class="table product-table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">شناسه سفارش</th>
                                                        <th scope="col">تاریخ ثبت</th>
                                                        <th scope="col">وضعیت</th>
                                                        <th scope="col">پرداختی</th>
                                                        <th scope="col">سود شما از این خرید</th>
                                                        <th scope="col">هزینه ارسال</th>
                                                        <th scope="col">جزئيات</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach (Auth::user()->orders->sortByDesc('id') as $item)
                                                        <tr>
                                                            <td class="product-image">
                                                                {{ $item->id }}
                                                            </td>
                                                            <td>
                                                                <h6>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($item->created_at)) }}
                                                                </h6>
                                                            </td>
                                                            <td class="efit-delete">
                                                                <label >{{ $item->status_id ? $item->status->title : 'در دست بررسی' }}</label>
                                                            </td>
                                                            <td>
                                                                <h6>
                                                                    {{ number_format($item->price) }}
                                                                    تومان

                                                                   
                                                                    @if ($item->orginal_prices()-$item->price+$item->send_price)
                                                                        <br>
                                                                        <del style="font-size:13px">
                                                                            {{ number_format($item->orginal_prices()+$item->send_price) }}
                                                                            تومان
                                                                        </del>
                                                                    @endif
                                                                    
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <h6>
                                                                    {{-- //سود --}}
                                                                    @if($item->orginal_prices()-$item->price+$item->send_price)
                                                                        {{ number_format($item->orginal_prices()-$item->price+$item->send_price) }}
                                                                        تومان
                                                                    @else
                                                                        بدون تخفیف  
                                                                    @endif
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <h6>
                                                                    {{ $item->send->title }}
                                                                    <br>
                                                                    @if($item->send_price)
                                                                        {{ number_format($item->send_price) }} تومان
                                                                    @else
                                                                        رایگان
                                                                    @endif

                                                            </td>
                                                            <td>
                                                                <a href="{{ route('user.order-detail', $item->id) }}">
                                                                    <button
                                                                        class="btn btn-danger"
                                                                        style="background: #fac22d;padding: 3px 15px;font-size: 15px;margin: auto;">مشاهده
                                                                        جزئیات
                                                                    </button>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            شما سفارشی ثبت نکرده اید.
                                        @endif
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
