@extends('layout.header')
@section('page_name')
    طراحی گرافیک حرفه‌ای، انیمیشن و موشن گرافیک | چنار خیام
@endsection
@section('meta')
    {!! $graphic_service?->meta !!}
@endsection

@section('content')
    <section class="bg-center-top bg-no-repeat py-5"
        style="background-image: url({{ asset('storage/' . $graphic_service?->main_banner) }}); background-color: #fffbfb;">
        <div class="container-fluid pt-4 pt-lg-5 pb-5 my-lg-5">
            <div class="row align-items-center pb-lg-5">
                <div class="col-lg-6 pt-lg-5 pt-xl-0 pb-lg-5 mb-lg-5">
                    <div class="mx-auto mr-lg-auto ml-lg-0 text-center text-lg-right" style="max-width: 555px;">
                        <h2 class="text-white">
                            با تیم گرافیک حرفه ای در کنارتان هستیم
                            <br>
                            <span class='font-weight-normal'>

                                خیره کننده ظاهر شوید!

                            </span>
                        </h2>
                        <p class="text-white opacity-80 pb-4">
                            تیم گرافیگ چنار خیام با نیروهای خلاق آماده است تا جلوه‌ای خیره‌کننده به کسب و کارتان بدهد. با ما
                            در بازار بدرخشید.<br>
                            انواع خدمات طراحی لوگو، کاتالوگ، موشن‌گرافیک، و انیمیشن را برایتان انجام می‌دهیم.
                        </p><a class="scroll-to btn btn-style-4 btn-light btn-icon-right mb-3 ml-3" href="#info">بیشتر
                            بدانید<i class="fe-icon-arrow-down"></i></a>
                        <a class="btn btn-style-4 btn-warning mb-3" href="{{ route('contact') }}">تماس با ما</a>
                    </div>
                </div>
                <div class="col-lg-6 pt-4"><img class="d-block mx-auto"
                        src="{{ asset('storage/' . $graphic_service?->second_banner) }}" alt="Web App Interface"></div>
            </div>
        </div>
    </section>

    <section class="bg-center-top bg-no-repeat py-5"
        style="margin-top: -200px; background-image: url({{ asset('assets/images/info01-bg.jpg') }}); background-color: #fffbfb;"
        data-offset-top="50" id="info">
        <div class="container pt-5">
            <div class="row align-items-center">
                <div class="col-md-7 order-2 order-md-1 pt-3 pt-md-0"><img class="d-block mx-auto mx-md-0"
                        src="{{ asset('assets/images/info01.png') }}" alt="Info Block #1"></div>
                <div class="col-md-5 order-1 order-md-2 text-center text-md-right">
                    <h2 class="h4">طراحی UI/UX
                        استثنایی</h2>
                    <p class="text-muted pt-3 pb-3 pb-md-4">

                        تیم گرافیک منحصربفرد و حرفه‌ای چنار خیام با تجربه و تخصصی که دارد، طراحی انواع لوگو، کاراکتر، رابط
                        کاربری وبسایت و اپلیکیشن، انیمیشن و موشن‌گرافی را برای شما انجام می‌دهد.
                        هدف اصلی تیم گرافیک چنار خیام، کم به دیده شدن و ایجاد جلوه‌های بصری شیک و خارق‌العاده برای مشتریان
                        است.
                        <br>
                        ما سعی داریم شما را طوری نشان دهیم که چند پله از رقبایتان بالاتر هستید و این را به شما اثبات
                        می‌کنیم.

                    </p><a class="btn btn-style-4 btn-primary athover" href="#info2">بیشتر بدانید</a>
                    <style>
                        .athover:hover {
                            background-color: #028090 !important;
                        }
                    </style>
                </div>
            </div>
        </div>
    </section>
    <!-- Info Block #2-->
    <section class="bg-center-top bg-no-repeat py-5"
        style="margin-top: -110px; background-image: url({{ asset('assets/images/info02-bg.jpg') }}); background-color: #fffbfb;">
        <div class="container pt-5 pb-3 pb-md-4">
            <div class="row align-items-center">
                <div class="col-md-5 text-center text-md-right">
                    <h2 class="h4">طراحی انیمیشن و موشن گرافیک حرفه ای</h2>
                    <p class="text-muted pt-3 pb-3 pb-md-4">

                        تیم تخصصی انیمیشن و موشن‌گرافیک ما توانسته است انیمیشن‌ها و موشن گرافی هایی برای مشتریان محترم تهیه
                        کند که هم از نظر داستانی و ایده خلاقانه بسیار منحصربفرد بوده اند و هم توانسته اند نظر مشتریان را به
                        خوبی جلب کنند.
                        <br>
                        امروزه بسیاری از کسب و کارها برای جذب مشتری و تبلیغات خاص بیزنس خود از موشن گرافیک و انیمیشن استفاده
                        می‌کنند و ما کمک می‌کنیم شما نیز از قافله عقب نمانید.

                    </p><a class="btn btn-style-4 btn-primary athover" href="#info2">بیشتر بدانید</a>
                </div>
                <div class="col-md-7 pt-3 pt-md-0"><img class="d-block mx-auto ml-md-auto mr-md-0"
                        src="{{ asset('assets/images/info02.png') }}" alt="Info Block #2"></div>
            </div>
        </div>
    </section>
    <section class="position-relative bg-center-top bg-no-repeat py-5" style="background-color: #2d3238;">
        <div class="img-cover bg-auto d-none d-md-block"
            style="background-image: url({{ asset('storage/' . $graphic_service?->third_banner) }});"></div>
        <div class="container bg-content pt-4 py-md-5">
            <div class="row py-lg-5">
                <div class="col-xl-5 col-lg-6 col-md-8 py-lg-5 my-lg-4 text-center text-md-right">
                    <h2 class="h1 text-white pb-4">شما را به بهترین شکلی که هستید، به رخ دیگران می‌کشیم.</h2>

                    <a class="btn btn-style-4 btn-primary athover" href="{{ route('portfolios') }}">مشاهده نمونه‌کارها</a>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5" id="info2">
        <h2 class="h3 block-title text-center pt-3">ویژگی های منحصر به فرد طراحی گرافیک چنار خیام<small>مشخصه هایی که تیم
                گرافیک و UI / UX ما را متمایز می‌کنند
            </small>
        </h2>
        <div class="row pt-3 pb-4 mb-3">
            @foreach ($graphic_service?->features as $feature)
                <div class="col-md-6">
                    <div class="icon-box icon-box-horizontal d-sm-table text-center text-sm-right">
                    <div class="d-sm-table-cell align-top">
                        <div class="icon-box-icon">
                            <img src="{{asset("storage/".$feature->image_path)}}"/>
                        
                            </div>
                    </div>
                    <div class="d-sm-table-cell align-top pr-sm-4">
                        <h3 class="icon-box-title">{{$feature->title}}</h3>
                        <p class="icon-box-text text-sm">
                            
                            {!! $feature->des !!}
                            
                            </p>
                    </div>
                    </div>
            </div>
            @endforeach
        </div>
    </section>
    <section class="container-fluid pb-5">
        <div class="bg-center-top bg-no-repeat py-5" style="background-image: url({{asset("storage/".$graphic_service?->fourth_banner)}}); background-color: #bf43dd;">
          <div class="container px-4 py-5">
            <div class="row justify-content-center py-3">
              <div class="col-xl-7 col-lg-9">
                <h2 class="block-title text-white text-center pb-4">
                    
                    برای اطلاع از قیمتها و مشاوره در خصوص انواع خدمات گرافیکی تماس بگیرید.
                </h2>
                <div class="pt-4 text-center"><a class="btn btn-style-4 btn-light" href="{{$header_phone?->link}}">تماس مستقیم</a></div>
              </div>
            </div>
          </div>
        </div>
    </section>
@endsection
