@extends('layout.header')
@section('page_name')
    کارت ویزیت‌های من
@endsection
@section('content')
    <x-breadcrumb title="کارت ویزیت‌های من" :category="['کارت ویزیت‌های من']" subtitle="" />
    <div class="container">
        <x-msg-handle/>
        <div class="row">
            <x-user-sidebar />
            <div class=" col-lg-8">
                <a href="{{ route("cards.create") }}" class="btn btn-primary mb-2" >ایجاد کارت ویزیت جدید</a>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>عنوان</th>
                                <th>تاریخ</th>
                                <th>لینک صفحه</th> 
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cards as $card)
                                <tr>
                                    <td><a class="navi-link" href="#order-details" data-toggle="modal">{{ $card->id }}</a>
                                    </td>
                                    <td>{{ $card?->title }}
                                    </td>
                                    <td>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($card->updated_at)) }}
                                    </td>
                                    <td><a href="{{route("digital_business_card_detail", ['id'=>$card->id]) }}    ">
                                    {{route("digital_business_card_detail", ['id'=>$card->id]) }}    
                                    </a></td>  
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
