@extends('layout.header')
@section('page_name')
    طراحی و ساخت اپلیکیشن حرفه‌ای و ارزان | چنار خیام
@endsection
@section('meta')
    {!! $app_service?->meta !!}
@endsection
@section('content')
    <section class="pt-2">
        <div class="bg-center-top bg-no-repeat box-shadow"
            style="background-image: url({{ asset('storage/' . $app_service?->main_banner) }});">
            <div class="container pt-5 pb-5 pb-md-2">
                <div class="row">
                    <div class="col-lg-7 col-md-6"><img class="d-block mx-auto mr-md-5"
                            src="{{ asset('storage/' . $app_service?->mockup) }}" alt="CreateX App"></div>
                    <div class="col-lg-5 col-md-6 pt-md-5 text-center text-md-right">
                        <h1 class="pt-md-5 pb-md-4"
                            style="color: #591a77;margin-top: 50px;font-size:2rem;padding-top: 0.5rem !important;padding-bottom: 1.5rem !important;">
                            طراحی و ساخت اپلیکیشن‌های موبایل و انتشار در پلتفرم‌ها</h1>

                        <div class="pt-4 mt-md-3"><a class="market-btn apple-btn ml-3 mb-3"
                                style="background-color: #f9aa7b;" href="#"><span class="mb-subtitle">انتشار اپلیکیشن
                                    شما در</span><span class="mb-title">App Store</span></a>
                            <a class="market-btn google-btn mb-3" style="background-color: #9ec5b8;" href="#"><span
                                    class="mb-subtitle">انتشار اپلیکیشن شما در</span><span class="mb-title">Google
                                    Play</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-center-top bg-no-repeat"
        style="background-image: url({{ asset('assets/images/features-bg.png') }});">
        <div class="container py-5">
            <h2 class="h3 block-title text-center">طراحی اپلیکیشن در چنار خیام<small>اپلیکیشن‌های ساخته شده ما چه ویژگی‌هایی
                    دارند
                </small>
            </h2>
            <div class="row pt-3">
                @foreach ($app_service?->features as $feature)
                    <div class="col-lg-4 col-sm-6 mb-30">
                        <!-- Icon Box-->
                        <div class="icon-box text-center bg-white box-shadow mx-auto">
                            <div class="icon-box-icon">
                                <img src="{{ asset('storage/' . $feature?->image_path) }}" />
                            </div>
                            <h3 class="icon-box-title">{{ $feature->title }}</h3>
                            <p class="icon-box-text text-sm" style="text-align: justify;">
                                {!! $feature->des !!}
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
        <div class="container pb-3 pt-lg-2">
            <h2 class="h3 block-title text-center">نمونه اپلیکیشن<small>چند نمونه از اپلیکیشن‌های توسعه یافته توسط چنار خیام
                    را در زیر می‌بینید.</small></h2>
        </div>
    </section>
    <div class="container-fluid pb-5">
        <div class="owl-carousel carousel-flush"
            data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;500&quot;:{&quot;items&quot;:2},&quot;920&quot;:{&quot;items&quot;:3},&quot;1200&quot;:{&quot;items&quot;:4},&quot;1400&quot;:{&quot;items&quot;:5}} }">
            @foreach ($app_service?->mockups as $mockup)
                <figure class="figure mb-4" style="border-radius: 15px;padding:80px"><img style="border-radius: 15px;"
                        class="figure-img" src="{{ asset('storage/' . $mockup->image_path) }}" alt="{{ $mockup->title }}">
                    <figcaption class="figure-caption text-center">{{ $mockup->title }}</figcaption>
                </figure>
            @endforeach

        </div>
    </div>
    <section class="container pt-lg-2 pb-5">
        <div class="row align-items-center">
            <div class="col-xl-4 offset-xl-2 col-lg-6 col-md-5 pb-4 text-center text-md-right">
                <h2 class="h3">ساخت اپلیکیشن با کیفیت بین‌المللی</h2>
                <p class="text-muted pt-3 pb-4" style="text-align: justify;">
                    با دانش علمی و تجربه‌ای که داریم، اپلیکیشن‌های ساخت چنار خیام از کیفیتی برخوردار هستند که به سادگی قابل
                    انتشار در اپل استور و گوگل پلی هستند. هر اپلیکیشن حرفه‌ای که بخواهید را با طراحی سفارشی و عملکرد بی‌نقص
                    برایتان آماده می‌کنیم. ساخت انواع اپلیکیشن‌های حرفه‌ای فروشگاهی، دریافت سفارش، مسیریابی، مشابه دیوار،
                    اسنپ، اسپاتیفای، اینستاگرام و غیره فقط از چنار خیام بر می‌آید.
                    </span></p>
                <div class="text-md-nowrap"><a class="market-btn apple-btn ml-3 mb-3" style="background-color: #9ec5b8;"
                        href="#"><span class="mb-subtitle">دانلود از</span><span class="mb-title">App
                            Store</span></a><a class="market-btn google-btn mb-3" style="background-color: #f9aa7b;"
                        href="#"><span class="mb-subtitle">دانلود از</span><span class="mb-title">Google
                            Play</span></a></div>
            </div>
            <div class="col-lg-6 col-md-7"><img style="border-radius: 15px;"
                    src="{{ asset('storage/' . $app_service->second_banner) }}" alt="طراحی اپلیکیشن اختصاصی"></div>
        </div>
    </section>
    <section class="bg-center-top bg-no-repeat bg-cover pb-4"
        style="background-image: url({{ asset('storage/' . $app_service->third_banner) }}); background-color: darkblue;">
        <div class="container-fluid pb-4">
            <div class="row">
                <div class="col-md-3 col-sm-6 border-white border-right py-5 border-bottom">
                    <div class="animated-digits text-white mx-auto text-center" data-number="2">
                        <h5 class="animated-digits-digit text-white"><span>0</span>k+</h5>
                        <p class="animated-digits-text">مشتریان راضی</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 py-5 border-white border-right border-bottom">
                    <div class="animated-digits text-white mx-auto text-center" data-number="95">
                        <h5 class="animated-digits-digit text-white"><span>0</span>%</h5>
                        <p class="animated-digits-text">بازخورد مثبت</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 py-5 border-white border-right border-bottom">
                    <div class="animated-digits text-white mx-auto text-center" data-number="15">
                        <h5 class="animated-digits-digit text-white"><span>0</span>K+</h5>
                        <p class="animated-digits-text">نصب اپلیکیشن‌ها</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 py-5 border-white border-bottom">
                    <div class="animated-digits text-white mx-auto text-center" data-number="25">
                        <h5 class="animated-digits-digit text-white"><span>0</span></h5>
                        <p class="animated-digits-text">دولوپرهای اپلیکیشن ما</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container py-5 text-center">
            <h2 class="h3 block-title text-white"> مشاوره رایگان و سفارش</h2>
            <div class="row justify-content-center pt-3">
                <div class="col-xl-7 col-lg-8 col-md-10">
                    <p class="text-white opacity-60 pb-4" style="color: #fff !important; font-weight: bolder;">
                        در هر جای جهان که هستید، در هر لحظه می‌توانید با ما تماس بگیرید یا پیغام بگذارید. در اسرع وقت به شما
                        مشاوره رایگان می‌دهیم و می‌توانید سفارش ساخت اپلیکیشن خود را ثبت کنید. اپلیکیشن حرفه‌ای شما طبق موعد
                        قرارداد به شما تحویل داده می‌شود می‌توانید از آن استفاده کنید.

                    </p><a class="btn btn-style-4 btn-primary athover" href="{{ $header_phone->link }}">
                        تماس مستقیم
                    </a>
                    <style>
                        .athover:hover {
                            background-color: #37393b !important;
                        }
                    </style><span class="mb-title"> </span></a><a class="btn btn-style-4 btn-primary athover"
                        href="https://api.whatsapp.com/send?phone=989216046570&text= سلام. وقت بخیر! من از طریق سایت چنار خیام با شما ارتباط میگیرم">
                        پیام به واتساپ
                    </a>
                </div>
            </div>
        </div>




    </section>
    <section class="container pt-4 pb-5">
        <h2 class="h3 block-title text-center pt-1">
            لیست قیمت طراحی اپلیکیشن در چنار خیام
            <small><span class='font-weight-medium text-danger'>*</span>
                توجه داشته باشید که نرخ ساخت اپلیکیشن برای یک پلتفرم می‌باشد و اگر مایل به طراحی در دو پلتفرم آی او اس و
                اندروید هستید،، قیمتها دو برابر می‌شود
            </small>
        </h2>
        <div class="pricing-plans pt-4">
            <ul class="nav nav-tabs nav-tabs-style-3 pricing-tabs justify-content-center">
                <li class="nav-item"><a class="nav-link active" href="#" data-toggle="price"
                        data-period="monthly">قیمت‌های روز</a></li>
            </ul>
            <div class="owl-carousel carousel-flush pt-2" data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;630&quot;:{&quot;items&quot;:2},&quot;991&quot;:{&quot;items&quot;:3},&quot;1200&quot;:{&quot;items&quot;:3}} }">
             @foreach ($application_prices as $application_price )
              <x-price-item :item="$application_price" />
              @endforeach
           </div>
        </div>
    </section>
@endsection
