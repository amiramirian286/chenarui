@extends('layout.header')
@section('page_name')
    صفحه اصلی
@endsection
@section('content')
    <section class="bg-parallax bg-dark py-5"><span class="bg-overlay" style="opacity: .65;"></span>
        <div class="bg-parallax-img" data-parallax="{&quot;y&quot; : -100}"><img
                src="{{ asset('assets/images/طراحی-سایت-تهران.webp') }}" alt="Background Image"></div>
        <div class="container bg-parallax-content py-sm-5 my-3 my-md-5 text-center">
            <div class="row justify-content-center">
                <div class="col-xl-9">
                    <h3 class="display-4 text-white"> چنار خیام;طراحی سایت و اپلیکیشن به صورت تخصصی </h3>
                    <div class="d-none d-sm-inline-block align-middle mx-3"><a class="scroll-to btn btn-style-5 btn-primary"
                            href="https://chenarkhayyam.com/portfolios">نمونه کار ها &nbsp;<i
                                class="fe-icon-arrow-down"></i></a></div>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-center-top bg-no-repeat position-relative pt-5 pb-4 pb-md-5"
        style="background-image: url({{ asset('assets/images/world-map.webp') }});">
        <div class="img-cover bg-auto d-none d-md-block"
            style="background-image: url({{ asset('assets/images/world-map.webp') }});"></div>
        <div class="container bg-content py-5 my-md-5 text-center text-md-right">
            <div class="pb-md-5 mt-5 mb-md-5">
                <h5 class="display-3 text-white" style="font-size: 20px;"><span class="d-block break-word"
                        style="font-size: 30px !important;text-align: center; color: black !important;">کیفیت بین المللی را
                        با ما تجربه کنید !</span><br><br>
                    <span class="d-block break-word" style="color: black !important;">با سال ها تجربه در عرصه خدمات دیجیتال
                        در عرصه بین المللی، و کار با ۱۲ کشور دنیا در سه قاره، آماده خدمت‌رسانی به شما هستیم.</span>
                </h5>
                </h5>
            </div>
        </div>
    </section>

    <section class="container" style="margin-top: -250px;">
        <div class="bg-white box-shadow py-5 px-4 px-sm-5">
            <div class="row">
                <div class="col-md-6 pb-4 mb-3">
                    <h5><span class='d-inline-block bg-info text-white px-2 py-1'>۱۲</span> کیفیت با استانداردهای بین المللی
                    </h5>
                    <p class="text-muted pb-3" style="text-align: justify;">
                        چنار خیام، در ۱۲ کشور دنیا در قاره‌های آسیا، اروپا و آمریکا، کار کرده است و تا کنون بیش از ۵۰ پروژه
                        بین‌المللی را با موفقیت به اتمام رسانده‌ایم. مفتخریم که در ایران نیز، با انجام پروژه‌های سازمانی،
                        شرکتی، خصوصی و شخصی، همیشه کیفیت درجه ۱ و بین المللی خود را به تمام مشتریان خود ارائه کرده ایم.
                    </p>
                    <hr>
                </div>
                <div class="col-md-6 pb-4 mb-3">
                    <h5><span class='d-inline-block bg-warning text-white px-2 py-1'>+۱۵۰۰</span> تعداد پروژه‌های ما، نشان
                        دهنده اعتبار ما است</h5>
                    <p class="text-muted pb-3" style="text-align: justify;">
                        ما با تکمیل بیش از ۱۵۰۰ پروژه در ایران و جهان، توانسته‌ایم قدرت برنامه نویسی و مانور خود در دنیای وب
                        و دیجیتال را به رخ همگان بکشیم. شرکت طراحی سایت و اپلیکیشن چنار خیام، در تمامی عرصه‌ها، فقط سعی در
                        جلب حداکثری رضایت مشتریان را داشته است.
                        اعتبار، بزرگترین سرمایه شرکت چنار خیام است.
                    </p>
                    <hr>
                </div>
                <div class="col-md-6 pb-4 mb-3">
                    <h5><span class='d-inline-block bg-accent text-white px-3 py-1'>۴۳</span> خدمات طراحی سایت</h5>
                    <p class="text-muted pb-3" style="text-align: justify;">
                        متخصصان و برنامه نویسی شرکت چنار خیام، روی هم رفته به ۴۳ زبان و پلتفرم برنامه نویسی مختلف تسلط دارند
                        و خدمات طراحی سایت اختصاصی را با همان صورتی که شما می‌خواهید و با مشاوره رایگان، به شما ارائه می
                        کنند. <br>
                        طراحی سایت اختصاصی، هوشمند و با نازل ترین قیمت، شاخصه کار ما است. در طراحی سایت فروشگاهی، شرکتی،
                        شخصی، خبری، صرافی ارز دیجیتال، پزشکی، رزرو تاکسی، رزرو نوبت، پخش ویدیو، و سایتهای مشابه آپارات،
                        دیوار، یوتیوب و غیره، نمونه‌های فوق‌العاده‌ای داریم.
                    </p>
                    <hr>
                </div>
                <div class="col-md-6 pb-4 mb-3">
                    <h5><span class='d-inline-block bg-success text-white px-2 py-1'>۱۶</span> طراحی اپلیکیشن حرفه ای</h5>
                    <p class="text-muted pb-3" style="text-align: justify;">
                        با ۱۶ زبان و فریمورک مختلف، اپلیکیشن‌های نیتیو اندروید و آی او اس را طراحی می‌کنیم. شرکت طراحی
                        اپلیکیشن چنار خیام در تهران، تا کنون سابقه درخشانی در طراحی انواع اپلیکیشن نیتیو اندروید و آی او اس،
                        و وب اپلیکیشن داشته است. <br>
                        خدمات طراحی اپلیکیشن ما، شامل اپلیکیشن‌های فروشگاهی، خدماتی، رزرو نوبت، سازمانی،، شرکتی، هتلینگ،
                        تاکسی رانی و مشابه اسنپ، دیوار و غیره می شود.
                        انتشار اپلیکیشن شما در پلتفرم‌ها را نیز تضمین می‌کنیم.<br>
                        با هوش مصنوعی، به کسب و کار شما رنگ و لعاب دیگری می‌دهیم.
                    </p>
                    <hr>
                </div>
                <div class="col-md-6 pb-4 mb-3" style="text-align: justify;">
                    <h5><span class='d-inline-block bg-primary text-white px-2 py-1'>۱۰۰۰٪</span> ۱۰۰۰ برابر بازدهی، با قدرت
                        هوش مصنوعی</h5>
                    <p class="text-muted pb-3">
                        با استفاده از قدرت هوش مصنوعی و با الگوریتم‌های هوشمند، بهترین روش انجام پروژه شما مشخص می‌شود. سپس
                        با هوش مصنوعی تمامی الگوریتم‌ها و احتمالات موجود برای افزایش حداکثری بازدهی سایت را برآورد می‌کنیم و
                        دست به برنامه ریزی و اجرا می‌زنیم.
                        هوش مصنوعی را به خدمت خودمان گرفته‌ایم تا بتوانیم در کوتاه‌ترین زمان و با صرف حداقل هزینه، بازدهی
                        کسب و کار آنلاین شما را ۱۰۰۰ برابر افزایش دهیم.

                    </p>
                    <hr>
                </div>
                <div class="col-md-6 pb-4 mb-3" style="text-align: justify;">
                    <h5><span class='d-inline-block bg-danger text-white px-3 py-1'>15</span> خدمات سئو و دیجیتال مارکتینگ
                        حرفه‌ای</h5>
                    <p class="text-muted pb-3">
                        با ۱۵ متخصص حرفه‌ای سئو، کمک می‌کنیم در کمترین زمان و بدون هیچ گونه دور زدن گوگل و با استفاده از سئو
                        کلاه سفید، در صدر گوگل بنشینید و به درآمد چند برابری برسید.
                        <br>
                        چنار خیام با کمک هوش مصنوعی، تولید محتوای اختصاصی و ارجینال و همچنین بالا بردن تمام امتیازات شما
                        برای گوگل، رتبه سئو وبسایت شما هر روز بالاتر می برد تا در ۶ ماه به سطح رقابت با برترین های حوزه کسب
                        و کار خود برسید.
                    </p>
                    <hr>
                </div>
            </div><a class="btn btn-style-4 btn-primary athover" href="/contact-us"
                style="background: linear-gradient(to right, #ac32e4 0%, #ac32e4 20%, #e833b0 ) !important;">سفر آنلاین خود
                با تیم بین المللی چنار خیام را شروع کن ...</a>
        </div>
    </section>


    <section class="bg-gradient py-4"
        style=" height: 400px; background-image: url('{{ asset('assets/images/back2.webp') }}') !important;">
        <div class="container position-relative bg-no-repeat bg-center py-5 text-center">
            <h2 class="block-title text-white mt-5 mb-4" style="color: #fff  !important;"> تابستانی پر از خبر های خوب<br><br>در
                شعبه سهروردی 15 تا 25 درصد تخفیف بگیرید</h2>
            <a class="scroll-to btn btn-style-4 btn-gradient btn-icon-right btn-lg" style="background:#ac32e4 !important;"
                href="https://chenarkhayyam.com/portfolios">نمونه کار ها</a>
        </div>
    </section>

    <section class="container pt-lg-2 pb-5" style="padding-top:70px !important">
        <div class="row align-items-center">
            <div class="col-xl-5 offset-xl-1 col-lg-6 col-md-5 pb-4 text-center text-md-right">
                <h2 style="font-size: 24px;" class="h3">رشد خیره کننده بازدید سایت تنها در ۶ ماه - رسیدن به بزرگترین
                    رقبا در کمتر از ۱ سال</h2>
                <h3 style="color: #ac32e4;">
                    بیش از ۴۵ هزار کلیک و ۵ میلیارد فروش در ۶ ماه!
                </h3>
                <h4 style="color: #ac32e4;">
                    بیش از ۶۸۸ هزار بار نمایش ارگانیک در گوگل بدون تبلیغات
                </h4>
                <p class="text-muted pt-3 pb-4" style="text-align: justify;">
                    شرکت چنار خیام با به روز نگه داشتن دانش خود در زمینه سئو و مطالعه پیوسته google seo guide اولویت های
                    گوگل برای بهبود رتبه سایت و افزایش حداکثری ترافیک وبسایت را به خوبی می داند. ما با تولید محتوای باکیفیت،
                    بهینه سازی فنی سایت، سئو داخلی و خارجی و ... خیلی سریع شما را به نتایج باورنکردنی می رسانیم.<br>
                    با چنار خیام، اوج قله های گوگل را فتح خواهید کرد.
                    </span></p>

            </div>
            <div class="col-lg-6 col-md-7"><img style="border-radius: 15px;"
                    src="{{ asset('assets/images/fidaarayeshi.webp') }}" alt="نمونه نتایج سئو در شرکت چنار خیام"></div>
        </div>
    </section>

    <section class="bg-white container-fluid border-top">
        <div class="row">
            <div class="col-md-3 col-sm-6 border-right py-5 border-bottom">
                <div class="animated-digits mx-auto text-center" data-number="1530">
                    <h3 class="animated-digits-digit"><span>0</span>+</h3>
                    <p class="animated-digits-text">مشتریان راضی</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 py-5 border-right border-bottom">
                <div class="animated-digits mx-auto text-center" data-number="97.45">
                    <h3 class="animated-digits-digit"><span>0</span>%</h3>
                    <p class="animated-digits-text">بازخورد مثبت</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 py-5 border-right border-bottom">
                <div class="animated-digits mx-auto text-center" data-number="1547">
                    <h3 class="animated-digits-digit"><span>0</span></h3>
                    <p class="animated-digits-text">پروژه های تکمیل شده</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 py-5 border-bottom">
                <div class="animated-digits mx-auto text-center" data-number="35">
                    <h3 class="animated-digits-digit"><span>0</span></h3>
                    <p class="animated-digits-text">میانگین سفارش در ماه</p>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-dark py-5" id="services"
        style="text-align: center; background: linear-gradient(90deg, #462eb4, #c46bd6);">
        <div class="container pt-4">
            <h2 class="h3 block-title text-white text-center px-3">
                شرکت چنار خیام با بیش از 15 سال سابقه فعال، خدمات متمایز طراحی سایت، اپلیکیشن، سئو و برنامه‌نویسی را ارائه
                می‌کند.
            </h2>
            <div class="row pt-4">
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="web-development" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/webdesign.webp') }}" width="360" height="270"
                            alt="طراحی سایت سفارشی و حرفه ای" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">طراحی
                                سایت سفارشی و حرفه ای</h3>
                        </div>
                    </a></div>
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="graphic" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/UIUX.webp') }}" width="360" height="270"
                            alt="طراحی رابط کاربری حرفه ای" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">
                                طراحی منحصربفرد UI/UX
                            </h3>
                        </div>
                    </a></div>
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="digital-marketing" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/ads.webp') }}" width="360" height="270"
                            alt="تبلیغات دیجیتال و گوگل ادز" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">تبلیغات
                                دیجیتال/گوگل ادز</h3>
                        </div>
                    </a></div>
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="seo" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/seo.webp') }}" width="360" height="270"
                            alt="سئو اصولی و حرفه ای" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">سئو
                                حرفه‌ای و اصولی</h3>
                        </div>
                    </a></div>
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="{{ route("app-development") }}" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/appdesign.webp') }}" width="360" height="270"
                            alt="ساخت اپلیکیشن اندروید و آی او اس" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">ساخت
                                اپلیکیشن موبایل اختصاصی</h3>
                        </div>
                    </a></div>
                <div class="col-lg-4 col-sm-6 mb-30"><a class="d-block bg-white box-shadow text-decoration-none"
                        href="#" style="border-radius: 15px !important;"><img class="d-block w-100"
                            src="{{ asset('assets/images/robot design.webp') }}" width="360" height="270"
                            alt="برنامه نویسی پیشرفته برای ساخت ربات" style="border-radius: 15px !important;">
                        <div class="p-4">
                            <h3 class="text-xl font-weight-bold mb-0" style="padding-bottom: 15px;color: #139fff;">برنامه
                                نویسی انواع ربات</h3>
                        </div>
                    </a></div>
            </div>
        </div>
    </section>

    <section>

    </section>

    <section class="bg-center bg-no-repeat py-5 mt-lg-5"
        style="margin-top: -200px; background-image: url({{ asset('assets/images/info01-bg.webp') }});" alt="طراحی سایتوردپرس"  data-offset-top="50" id="info">
        <div class="container pt-5">
            <div class="row align-items-center">
                <div class="col-md-7 order-2 order-md-1 pt-3 pt-md-0"><img style="border-radius: 15px !important;"
                        class="d-block mx-auto mx-md-0" src="{{ asset('assets/images/wordppress.webp') }}"
                        width="599" height="542" alt="طراحی سایت با وردپرس"></div>
                <div class="col-md-5 order-1 order-md-2 text-center text-md-right">
                    <h2 class="h3" style="
    text-align: justify;
    padding-top: 100px;
">طراحی سایت وردپرس بدون
                        نیاز به کدنویسی با کمترین زمان لود</h2>
                    <p class="text-muted pt-3 pb-3 pb-md-4" style="
    text-align: justify;
     font-size: 16px;
">
                        همانطور که می‌دانید در بازار وبسایت ایران، یکی از رایج‌ترین انواع سایت، سایت‌های وردپرسی می‌باشد.
                        طراحی سایت وردپرس با توجه به اینکه نیازی به کدنویسی ندارد و با قالب آماده انجام می‌شود، امری نسبتا
                        راحت‌تر است. البته طراحی سایت وردپرس نیز دارای ظرافت های خاص خود است که بدون تخصص ممکن است خروجی
                        کار، مطلوب نباشد. شرکت چنار خیام، با حداقل هزینه و زمان، وبسایت وردپرسی سفارشی شما را طوری طراحی
                        می‌کند که با حداکثر سرعت لود شود و جلوه زیبایی داشته باشد.
                    </p><a class="btn btn-style-4 btn-primary athover" href="web-development"
                        style="background-color: #591a77;">چطور سفارش دهم؟</a>
                    <style>
                        .athover:hover {
                            background-color: #37393b !important;
                        }
                    </style>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-center-top bg-no-repeat py-5"
        style="margin-top: -110px; background-image: url({{ asset('assets/images/info01-bg.webp') }});"
        alt="طراحی سایت کدنویسی">
        <div class="container pt-5 pb-3 pb-md-4">
            <div class="row align-items-center">
                <div class="col-md-5 text-center text-md-right">
                    <h2 class="h3" style="
    text-align: justify;
">طراحی سایت کدنویسی سفارشی و حرفه ای</h2>
                    <p class="text-muted pt-3 pb-3 pb-md-4" style="
    text-align: justify;
     font-size: 16px;
">
                        سایت‌های کدنویسی شده با توجه با سبک بودن، اجتناب از کدنویسی اضافه، طراحی سفارشی و بهینه‌تر بودن برای
                        سئو، امروزه طرفداران خاص خود را دارند.
                        البته باید توجه داشته باشید که طراحی سایت کدنویسی شده به تخصص و دانش برنامه‌نویسی بالایی نیاز دارد
                        که شرکت مربوطه باید از آن بهره مند باشد. ما در چنار خیام، نمونه وبسایت‌های کدنویسی بسیار باکیفیت،
                        سریع، و زیبایی را طراحی کرده‌ایم که با دیدن آنها شگفت‌زده خواهید شد.
                    </p><a class="btn btn-style-4 btn-primary athover" href="web-development"
                        style="background-color: #591a77;">چطور سفارش دهم؟
                    </a>
                    <style>
                        .athover:hover {
                            background-color: #37393b !important;
                        }
                    </style>
                </div>
                <div class="col-md-7 pt-3 pt-md-0"><img style="border-radius: 15px !important;"
                        class="d-block mx-auto ml-md-auto mr-md-0"
                        src="{{ asset('assets/images/Exclusive-website-design.webp') }}" width="599" height="542"
                        alt="طراحی سایت کدنویسی سفارشی"></div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-secondary">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between">
              
                <h2 class="h3 block-title text-center mt-2 mb-5">برخی از مشتریان چنار خیام<small>
              سال هاست که معتبرترین شرکت ها و برندها با ما همراه هستند
                </small></h2>
              
              
            <!--<h4 class="mr-3">برخی از مشتریان چنار خیام </h4><a class="navi-link font-weight-bold text-sm text-uppercase py-2" href="#carousel-multiple-items-code" data-toggle="modal">-->
          </div>
            <div class="owl-carousel carousel-flush"
                data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true,&quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;576&quot;:{&quot;items&quot;:2},&quot;768&quot;:{&quot;items&quot;:3},&quot;991&quot;:{&quot;items&quot;:4},&quot;1200&quot;:{&quot;items&quot;:4}} }">
                @foreach ($customer_logos as $customer_logo)
                    <div class="mb-30 pb-3">
                        <div class="card portfolio-card"><a class="portfolio-thumb"
                                href="{{ $customer_logo->web_linke ?? '#' }}"><img
                                    src="{{ asset('storage/' . $customer_logo->image_path) }}" style="width: 300px;height: 300px;object-fit: contain;"
                                    alt="{{ $customer_logo->image_alt }}" /></a>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <section class="bg-center-top bg-no-repeat bg-cover py-5">
        <div class="container-fluid pt-4">
          <div class="row pt-1">
            <div class="col-xl-12 offset-xl-1">
              <h2 class="h3 mb-4 ml-lg-3 text-center text-lg-right">فرایند طراحی سایت در شرکت خیام چگونه است؟</h2>
              <div class="row">
                <div class="col-lg-3 col-sm-6">
                  <!-- Step-->
                  <div class="step step-with-icon">
                    <div class="step-number">۱</div>
                    <div class="step-icon"><img src="{{asset("assets/images/about-us-male.png")}}" alt="آیکون جمع آوری اطلاعات"/></div>
                    <h3 class="step-title">جمع‌آوری اطلاعات مشتری</h3>
                    <p class="step-text text-sm" style="font-weight: 800;">در ابتدا اطلاعات مشتریان عزیز توسط پرسنل ما جمع‌آوری و دسته‌بندی می‌شوند تا طرح‌ریزی کلی سایت انجام شود.</p>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <!-- Step-->
                  <div class="step step-with-icon">
                    <div class="step-number">۲</div>
                    <div class="step-icon"><img src="{{asset("assets/images/overtime.png")}}" alt="آیکون طرح ریزی نقشه سایت"/></div>
                    <h3 class="step-title">طرح‌ریزی نقشه سایت</h3>
                    <p class="step-text text-sm" style="font-weight: 800;">
                        در این مرحله تیم مدیریت پروژه، نقشه سایت شما را طرح‌ریزی می‌کنند و طراحی سایت برنامه ریزی می شود.
                        </p>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <div class="step step-with-icon">
                    <div class="step-number">۳</div>
                    <div class="step-icon"><img src="{{asset("assets/images/krita.png")}}" alt="آیکون طراحی گرافیکی"/></div>
                    <h3 class="step-title">طراحی گرافیکی</h3>
                    <p class="step-text text-sm" style="font-weight: 800;">
                        در این مرحله طراحان گرافیک، تم کلی سایت و صفحات مختلف را در نرم‌افزارهای تخصصی طراحی می‌کنند تا آماده پیاده سازی بر روی وبسایت شود.
                        </p>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <div class="step step-with-icon">
                    <div class="step-number">۴</div>
                    <div class="step-icon"><img src="{{asset("assets/images/laptop-coding.png")}}" alt="آیکون کدنویسی"/></div>
                    <h3 class="step-title">کدنویسی</h3>
                    <p class="step-text text-sm" style="font-weight: 800;">
                        مرحله اصلی طراحی وبسایت کدنویسی آن است که باید بدون نقص و با تست‌های عملکردهای متعدد به انجام برسد.
                        </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
        <section class="main">
            <div class="swiper">
                <h2 class="h3 block-title text-center mt-3">جدیدترین نمونه‌کارها<small>جدیدترین‌ نمونه‌کارهای شرکت چنار را ببینید</small></h2>
                <div class="swiper-wrapper">
                    @foreach ($portfolios as $portfolio )
                    
                        <div class="swiper-slide">
                            <div class="swiper-slide-img">
                            <img src="{{ asset("storage/".$portfolio->image_path) }}" alt="{{ $portfolio->title }}">
                            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
                            </svg>
                            </div>
                            <div class="swiper-slide-content">
                            <div>
                                <h2>{{$portfolio->title}}</h2>
                                <p>{{ $portfolio->short_descriptions }}</p>
                                <a class="show-more" href="{{ $portfolio->link }}" target="_blank"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"></path>
                                </svg></a>
                            </div>
                            </div>
                        </div>
                    @endforeach
                 
            </div>
        </div>

</section>
<div class="text-center pt-2 "><a class="btn btn-style-4 btn-primary btn-icon-right athover" href="portfolios"><i class="fe-icon-arrow-right text-md bg-white text-primary "></i>مشاهده تمام نمونه کارها</a> 
<style>
    .blog-short-description {
    text-align: justify;
    text-align-last: center;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 10;
    overflow: hidden;
}</style>  
    
<section class="container py-5 mb-3">
    <h2 class="h3 block-title text-center mt-3">آخرین مطالب منتشر شده در بلاگ چنار خیام<small>دنیای برنامه نویسی را با ما کشف کنید</small></h2>
        <div class="row pt-4"> 
             @foreach ($blogs as $blog)
                <div class="col-md-4 col-sm-6 mb-30 pb-2">
                    <div class="card portfolio-card"><a class="portfolio-thumb" href=""><img src="{{ asset('storage/'.$blog->image_path) }}"  alt="{{ $blog->alt }}" style="height: 215px; object-fit: cover;"/></a>
                        <div class="card-body" style="height:300px">
                        
                            <h2 class="portfolio-title"><a href="">{{ $blog->title }}</a></h2>
                            <p class="blog-short-description">
                                {{ strip_tags($blog->short_des) }}
                            </p>
                        </div>
                    </div>
                </div>   
             @endforeach
              
        </div>
    <a class="btn btn-style-4 btn-primary btn-icon-right athover" href="{{ route("blogs") }}"><i class="fe-icon-arrow-right text-md bg-white text-primary"></i>مشاهده تمام مطالب بلاگ</a>
</section>    

<section class="bg-secondary pt-5 pb-3">
    <div class="container py-2">
        <h2 class="h3 block-title text-center">
            تماس با ما
            <small>
                خوشحال خواهیم شد که به تمام سوالات شما پاسخ دهیم. ما معمولا در عرض 2 تا 3 روز کاری پاسخ می دهیم
            </small>
        </h2>

        <x-msg-handle/>

        <form class="right-sidebar-box" method="post" action="{{ route('submit-contact-us') }}">
            @csrf

            {{-- Honeypot برای جلوگیری از ربات‌ها --}}
            <input type="text" name="robot_field" style="display:none">

            <div class="row">
                {{-- نام --}}
                <div class="col-md-6">
                    <div class="mb-md-4 mb-3 custom-form" style="display: flex;flex-direction: column;">
                        <label for="contact-name" class="form-label" style="text-align: right">نام</label>
                        <div class="custom-input">
                            <input
                                type="text"
                                class="form-control"
                                id="contact-name"
                                name="name"
                                required
                                placeholder="نام خود را وارد کنید"
                                value="{{ old('name') }}"
                                oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                    document.getElementById('invalids1').style.display='block';"
                                oninput="setCustomValidity('')"
                            >
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <p id="invalids1" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">
                            تکمیل این فیلد ضروری می‌باشد.
                        </p>
                    </div>
                </div>
                @error('name')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                {{-- موضوع پیام --}}
                <div class="col-md-6">
                    <div class="mb-md-4 mb-3 custom-form" style="display: flex;flex-direction: column;">
                        <label for="contact-subject" class="form-label" style="text-align: right">موضوع پیام</label>
                        <div class="custom-input">
                            <input
                                type="text"
                                class="form-control"
                                id="contact-subject"
                                name="subject"
                                required
                                placeholder="موضوع پیام خود را وارد کنید"
                                value="{{ old('subject') }}"
                                oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                    document.getElementById('invalids2').style.display='block';"
                                oninput="setCustomValidity('')"
                            >
                        </div>
                        <p id="invalids2" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">
                            تکمیل این فیلد ضروری می‌باشد.
                        </p>
                    </div>
                </div>
                @error('subject')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                {{-- ایمیل --}}
                <div class="col-xxl-12 col-md-6">
                    <div class="mb-md-4 mb-3 custom-form" style="display: flex;flex-direction: column;">
                        <label for="contact-email" class="form-label" style="text-align: right">آدرس ایمیل</label>
                        <div class="custom-input">
                            <input
                                type="email"
                                class="form-control"
                                id="contact-email"
                                name="email"
                                required
                                placeholder="ایمیل خود را وارد کنید"
                                value="{{ old('email') }}"
                                oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                    document.getElementById('invalids3').style.display='block';"
                                oninput="setCustomValidity('')"
                            >
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <p id="invalids3" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">
                            تکمیل این فیلد ضروری می‌باشد.
                        </p>
                    </div>
                </div>
                @error('email')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                {{-- شماره تماس --}}
                <div class="col-xxl-12 col-md-6">
                    <div class="mb-md-4 mb-3 custom-form" style="display: flex;flex-direction: column;">
                        <label for="contact-phone" class="form-label" style="text-align: right">شماره تماس</label>
                        <div class="custom-input">
                            <input
                                type="tel"
                                class="form-control"
                                id="contact-phone"
                                name="phone"
                                required
                                placeholder="شماره تماس خود را وارد کنید"
                                maxlength="11"
                                inputmode="numeric"
                                pattern="[0-9]{11}"
                                value="{{ old('phone') }}"
                                oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                    document.getElementById('invalids4').style.display='block';"
                                oninput="setCustomValidity('')"
                            >
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <p id="invalids4" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">
                            تکمیل این فیلد ضروری می‌باشد.
                        </p>
                    </div>
                </div>
                @error('phone')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                {{-- پیام --}}
                <div class="col-12">
                    <div class="mb-md-4 mb-3 custom-form" style="display: flex;flex-direction: column;">
                        <label for="contact-message" class="form-label" style="text-align: right">پیام شما</label>
                        <div class="custom-textarea">
                            <textarea
                                class="form-control"
                                id="contact-message"
                                name="message"
                                rows="6"
                                required
                                placeholder="پیام خود را تایپ کنید"
                                oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                    document.getElementById('invalids5').style.display='block';"
                                oninput="setCustomValidity('')"
                            >{{ old('message') }}</textarea>
                            <i class="fa-solid fa-message"></i>
                        </div>
                        <p id="invalids5" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">
                            تکمیل این فیلد ضروری می‌باشد.
                        </p>
                    </div>
                </div>
                @error('message')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror
            </div>

            <div style="align-items: center;display: flex;justify-content: center;">
                <button class="btn btn-primary athover" type="submit">ارسال پیام</button>
            </div>
        </form>
    </div>
</section>



@endsection
