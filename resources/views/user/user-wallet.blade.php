@extends('layout.header')
@section('page_name')
   تراکنش های من
@endsection
@section('content')
    <x-breadcrumb title="تراکنش های من" :category="['تراکنش های من']" subtitle="" />
    
        <div class="container ">
            <div class="row">
                <x-user-sidebar />
                <div class="col-lg-8">
                     <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>مبلغ</th>
                                <th>تاریخ</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td><a class="navi-link" href="#order-details" data-toggle="modal">{{ $transaction->id }}</a>
                                    </td>
                                    <td>{{ number_format($transaction->price) }} تومان</td>
                                    <td>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($transaction->updated_at)) }}
                                    </td>
                                    <td><span
                                            class="badge p-2 rounded  @if($transaction->status != '100')
                                               badge-danger
                                            @elseif($transaction->status == '100')
                                               badge-success @endif
                                              m-0">
                                            @if ($transaction->status != '100')
                                                ناموفق
                                            @elseif($transaction->status == '100')
                                               موفق
                                           
                                            @endif
                                        </span></td>
                                    


                                    
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    
@endsection
