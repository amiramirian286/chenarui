@extends('layout.header')
@section('page_name')
    سفارش‌های من
@endsection
@section('content')
    <x-breadcrumb title="سفارش‌های من" :category="['سفارش‌های من']" subtitle="" />
    <div class="container">
        <x-msg-handle/>
        <div class="row">
            <x-user-sidebar />
            <div class=" col-lg-8">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>عنوان سایت</th>
                                <th>تاریخ</th>
                                <th>وضعیت</th>
                                <th>لینک</th>
                                <th>مبلغ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($web_orders as $order)
                                <tr>
                                    <td><a class="navi-link" href="#order-details" data-toggle="modal">{{ $order->id }}</a>
                                    </td>
                                    <td><a style="width:70px" href="{{ route('product.detail', ['id' => $order->web_product_id]) }}">{{ $order->web_product?->title }}</a>
                                    </td>
                                    <td>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($order->updated_at)) }}
                                    </td>
                                    <td><span
                                            class="badge p-2 rounded @if ($order->status == 'pending') badge-warning
                                            @elseif($order->status == 'processing')
                                               badge-primary
                                            @elseif($order->status == 'completed')
                                               badge-success @endif
                                              m-0">
                                            @if ($order->status == 'pending')
                                                درانتظار
                                            @elseif($order->status == 'processing')
                                                در حال انجام
                                            @elseif($order->status == 'completed')
                                                تکمیل شده
                                            @endif
                                        </span></td>
                                    <td>
                                        <a href="{{ $order->web_link ?? '#' }}">
                                            {{ $order->web_link ?? '-' }}
                                        </a>
                                    </td>


                                    <td>{{ number_format($order->price) }} تومان</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
