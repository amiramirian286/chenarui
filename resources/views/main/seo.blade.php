@extends('layout.header')
@section('page_name')
    خدمات سئو و گوگل ادز ارزان و تضمینی| چنار خیام
@endsection
@section('meta')
    {!! $seo_service->meta !!}
@endsection
@section('content')
    <section class="bg-center-top bg-no-repeat box-shadow"
        style="background-color: #fbfaff; background-image: url({{ asset('storage/' . $seo_service?->main_banner) }});">
        <div class="container-fluid pt-md-4">
            <div class="row align-items-center">
                <div class="col-xl-5 col-md-6 offset-xl-1 py-5 text-center text-md-right">
                    <h1 class="h2 block-title" style="color: #591a77;margin-top: 3rem;">
                        سئو تضمینی فقط در چنار خیام
                    </h1>
                    <br>
                    <p class="text-lg text-muted pt-3 d-block d-md-none d-lg-block" style="text-align: justify;">
                        در کمتر از 4 ماه وبسایت خود را به درآمد ثابت برسانید. سرویس سئو و دیجیتال مارکتینگ چنار خیام با تخصص
                        خود آمده که به وبسایت شما شتاب بدهد. هدف از هر سایت در نهایت رسیدن به درآمد بیشتر است، و ما با خدمات
                        سئو چنار خیام شما را به این هدف می‌رسانیم.
                    </p>
                    <br>
                    <div class="pt-3">
                        <a class="btn btn-style-4 btn-primary athover"
                            style="background: linear-gradient(to right, #591a77 0%, #ac32e4  100%) !important;"
                            href="{{ $header_phone?->link }}">
                            تماس مستقیم
                        </a>
                        <span class="mb-title"> </span><a class="btn btn-style-4 btn-primary"
                            style="background: linear-gradient(to right, #591a77 0%, #ac32e4  100%) !important;"href="https://api.whatsapp.com/send?phone=989216046570&text= سلام. وقت بخیر! من از طریق سایت چنار خیام با شما ارتباط میگیرم"
                            style="background-color: #028090;">
                            پیام به واتساپ
                        </a>
                    </div>
                </div>
                <div class="col-xl-5 col-md-6"><img class="d-block mx-auto"></div>
            </div>
        </div>
    </section>
    <section class="container py-5 my-2 my-md-4" id="services">
        <h2 class="h3 block-title text-center">چرا چنار خیام بهترین خدمات سئو را ارائه می‌دهد؟</h2>
        <div class="row pt-3">
            @foreach ($seo_service->features as $feature)
                <div class="col-md-6">
                    <a class="icon-box icon-box-horizontal d-sm-table text-center text-sm-right text-decoration-none"
                        href="#">
                        <div class="d-sm-table-cell align-top">
                            <div class="icon-box-image">
                                <img src="{{ asset('storage/' . $feature?->image_path) }}" />
                            </div>
                        </div>
                        <div class="d-sm-table-cell align-top pr-sm-4">
                            <h3 class="icon-box-title">{{ $feature?->title }}</h3>
                            <p class="icon-box-text text-sm mb-0" style="text-align: justify;">
                                {!! $feature?->des !!}
                            </p>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
        <div class="text-center pt-2"><a class="btn btn-primary athover"
                style="background: linear-gradient(to right, #591a77 0%, #ac32e4  100%) !important;"
                href="{{ $header_phone?->link }}">تماس مستقیم جهت مشاوره</a></div>
    </section>

    <section class="bg-center bg-repeat-y pt-3"
        style="background: linear-gradient(to right, #000000 0%, #139fff 100%) !important;">
        <div class="container-fluid pt-4">
            <div class="row align-items-center">
                <div class="col-xl-5 col-md-6 offset-xl-1"><img class="d-block mx-auto"
                        src="{{ asset('storage/' . $seo_service?->second_banner) }}" alt="CreateX Marketing"></div>
                <div class="col-xl-5 col-md-6 text-center text-md-right py-5">
                    <h2 class="h3 block-title text-white" style="color:#e4e4e4  !important;">

                        با سئو حرفه‌ای اصولی، به طور پیوسته رشد کنید و بازار آنلاین را به دست بگیرید

                    </h2>
                    <p class="text-lg text-white py-3" style="text-align: justify;color: white !important;">
                        ما با تمام الگوریتم‌های گوگل و روش‌های پیشرفته سئو آشنایی داریم. کارشناسان سئو در شرکت چنار خیام در
                        کمترین زمان شما را به جایگاه مناسب در رتبه‌بندی گوگل می‌رسانند و درآمد شما را تضمین می‌کنند. تولید
                        محتوای حرفه‌ای، سئو داخلی و سئو خارجی، و همچنین خدمات بک‌لینک و گوگل ادوردز را به کار می‌گیریم تا
                        مشتریانمان از انتخاب خود راضی باشند.
                    </p><a class="scroll-to btn btn-light mb-3 text-white"
                        style="background: linear-gradient(to right, #591a77 0%, #e833b0 100%) !important;border-radius: 4px !important;color:#fff !important"
                        href="{{ $header_phone?->link }}">اکنون تماس بگیرید</a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-secondary pt-5 pb-4">
        <div class="container pt-2 pt-md-4">
            <h2 class="h3 block-title text-center">

                فرایند سئو و بازاریابی در چنار خیام چگونه است؟

            </h2>
            <div class="row pt-3">
                <div class="col-lg-3 col-sm-6">
                    <div class="step">
                        <div class="step-number">۱</div>
                        <h3 class="step-title">آنالیز سایت و اعتبارسنجی</h3>
                        <p class="step-text text-sm">
                            با استفاده از ابزارهای پیشرفته سئو، ابتدا سایت شما را آنالیز می‌کنیم تا آنرا از نظر استانداردهای
                            سئو گوگل بررسی کنیم.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="step">
                        <div class="step-number">۲</div>
                        <h3 class="step-title">بررسی کلیدواژه‌ها و مهندسی مسیر سئو</h3>
                        <p class="step-text text-sm">
                            پس از آنالیز سایت، آنرا از نظر واژه‌های کلیدی بررسی می‌کنیم و نقشه راه سئو و کارهای فنی و
                            محتوایی مورد نیاز برای چند ماه آینده را مشخص می‌کنیم.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="step">
                        <div class="step-number">۳</div>
                        <h3 class="step-title">سئو داخلی و محتوایی</h3>
                        <p class="step-text text-sm">
                            در این مرحله ایرادات فنی سایت گرفته می‌شود، بهینه سازی تصاویر، ویدیوها، متن‌های جایگزین، کدهای
                            متا، اسکیما مارکاپ و غیره انجام می‌شود. درنهایت محتوای مورد نظر سایت به صورت منظم در وبسایت و با
                            چارچوب مشخص بارگزاری می‌شود و محتوای قبلی آپدیت می‌گردد.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="step">
                        <div class="step-number">۴</div>
                        <h3 class="step-title">سئو محلی، سئو خارجی و بک لینک</h3>
                        <p class="step-text text-sm">
                            مرحله آخر، گرفتن بک لینک های باکیفیت، سئو محلی با توجه به محل سکونت شما و سئو خارجی سایت شما
                            است. در این مرحله یک دوره تبلیغاتی برای افزایش بازدید از سایت نیز خواهیم داشت.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container pt-lg-2 pb-5" style="padding-top: 2rem !important;">
        <div class="row align-items-center">
            <div class="col-xl-5 offset-xl-1 col-lg-6 col-md-5 pb-4 text-center text-md-right">
                <h2 style="font-size: 24px;" class="h3">رشد خیره کننده بازدید سایت تنها در ۳ ماه - رسیدن به بزرگترین
                    رقبا در کمتر از ۱ سال</h2>
                <h3>
                    بیش از ۷ هزار کلیک در ۳ ماه!
                </h3>
                <p class="text-muted pt-3 pb-4" style="text-align: justify;">
                    شرکت چنار خیام با به روز نگه داشتن دانش خود در زمینه سئو و مطالعه پیوسته google seo guide اولویت های
                    گوگل برای بهبود رتبه سایت و افزایش حداکثری ترافیک وبسایت را به خوبی می داند. ما با تولید محتوای باکیفیت،
                    بهینه سازی فنی سایت، سئو داخلی و خارجی و ... خیلی سریع شما را به نتایج باورنکردنی می رسانیم.<br>
                    با چنار خیام، اوج قله های گوگل را فتح خواهید کرد.
                    </span></p>

            </div>
            <div class="col-lg-6 col-md-7"><img style="border-radius: 15px;"
                    src="{{ asset('storage/' . $seo_service?->third_banner) }}" alt="نمونه نتایج سئو در شرکت چنار خیام"></div>
        </div>
    </section>

    <section class="container pt-4 pb-5">
        <h2 class="h3 block-title text-center pt-1">
            لیست قیمت سئو در چنار خیام
            <small><span class='font-weight-medium text-danger'>*</span>
                در زیر لیست تعرفه های سئو در چنار خیام را مشاهده می کنید. قیمتها بر اساس هزینه ماهیانه محاسبه شده‌اند.
            </small>
        </h2>
        <div class="pricing-plans pt-4">
            <ul class="nav nav-tabs nav-tabs-style-3 pricing-tabs justify-content-center">
                <li class="nav-item"><a class="nav-link active" href="#" data-toggle="price"
                        data-period="monthly">قیمت‌های روز</a></li>
            </ul>
            <div class="owl-carousel carousel-flush pt-2"
                data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;630&quot;:{&quot;items&quot;:2},&quot;991&quot;:{&quot;items&quot;:3},&quot;1200&quot;:{&quot;items&quot;:3}} }">
                @foreach ($seo_prices as $seo_price)
                    <x-price-item :item="$seo_price" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
