@extends('layout.header')
@section('page_name')
     طراحی سایت حرفه ای و ارزان | چنار خیام
@endsection
@section('meta')
    {!! $site_service->meta !!}
@endsection
@section('content')

<section class="bg-center-top bg-no-repeat py-5" style="background-image: url({{asset("storage/".$site_service?->main_banner)}}); background-color: #fffbfb; max-width: 100%; height: auto;">
  <div class="container-fluid pt-4 pt-lg-5 pb-5 my-lg-5">
    <div class="row align-items-center pb-lg-5">
      <div class="col-lg-6 pt-lg-5 pt-xl-0 pb-lg-5 mb-lg-5">
        <div class="mx-auto mr-lg-auto ml-lg-0 text-center text-lg-right" style="max-width: 555px;">
          <h2 class="text-white" style="color: #591a77 !important;">با طراحی یک سایت حرفه‌ای <span class='font-weight-normal'>کسب و کار خود را متحول کنید</span></h2>
          <p class="text-white opacity-80 pb-4" style="color: #000 !important;">
              طراحی سایت تخصصی و حرفه ای با گرافیگ بی‌نظیر و سرعت فوق‌العاده.
              <br>
              انواع خدمات طراحی سایت وردپرس و کدنویسی شده با طراحی اختصاصی با نازل‌ترین قیمت و بالاترین کیفیت.
          </p>
          <a class="scroll-to btn btn-style-4 btn-light btn-icon-right mb-3 ml-3" href="#info" style="background: linear-gradient(to right, #591a77 0%, #ac32e4 100%) !important; color: white !important;">بیشتر بدانید<i class="fe-icon-arrow-down"></i></a>
          <a class="btn btn-style-4 btn-warning mb-3 athover" style="background: linear-gradient(to right, #591a77 0%, #ac32e4 100%) !important;" href="{{ $header_phone?->link }}">تماس با ما</a>
        </div>
      </div>
    </div>
  </div>
</section>
      <section class="bg-center-top bg-no-repeat py-5" style=" background-image: url({{ asset("assets/images/info01-bg.webp") }}); background-color: #fffbfb; max-width: 100%; height: auto;" data-offset-top="50" id="info">
        <div class="container pt-5">
          <div class="row align-items-center">
            <div class="col-md-7 order-2 order-md-1 pt-3 pt-md-0">
                <img class="d-block mx-auto mx-md-0" style="border-radius: 15px; max-width: 100%;  min-height: 400px; ;" src="{{asset("assets/images/WEBSITE-banner.avif")}}"  alt="طراحی سایت ارزان"></div>
            <div class="col-md-5 order-1 order-md-2 text-center text-md-right">
              <h2 class="h4" style="color: #591a77;">در چنار خیام چه نوع وبسایت‌هایی طراحی می‌شوند؟</h2>
              <p class="text-muted pt-3 pb-3 pb-md-4" style="text-align: justify;font-size: 16px;">
                ما در چنار خیام انواع سایت های فروشگاهی، شرکتی، سازمانی، خدماتی، آموزشی و … را طراحی می کنیم. همچنین سایت های خدماتی مشابه اسنپ، سایت های فروشگاهی مشابه دیجی کالا را نیز در ایران و خارج از کشور طراحی کرده ایم. هر آنچه برای گسترش کسب و کار خود نیاز دارید را می توانید از چنار خیام بخواهید. ما اینجا هستیم تا به کسب و کار آنلاین شما رونق ببخشیم.
                <br>
                
                      با طراحی نزدیک به هزار پروژه موفق توانسته‌ایم هم کلاس کاری مشتریان عزیز را بالا ببریم و هم به فروش و دریافت مشتری آنها کمک شایانی بکنیم.
             
                  </p><a class="btn btn-style-4 btn-primary athover" href="{{$header_phone->link}}">تماس مستقیم جهت مشاوره</a>
                  
     <a class="libutton" href="https://www.linkedin.com/comm/mynetwork/discovery-see-all?usecase=PEOPLE_FOLLOWS&followMember=chenar-khayyam" target="_blank">Follow on LinkedIn</a>
      <style>
        .libutton {
          display: flex;
          flex-direction: column;
          justify-content: center;
          padding: 7px;
          text-align: center;
          outline: none;
          text-decoration: none !important;
          color: #ffffff !important;
          width: 200px;
          height: 32px;
          border-radius: 16px;
          background-color: #0A66C2;
          font-family: "SF Pro Text", Helvetica, sans-serif;
        }
      </style>

                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  <style>
                  .athover:hover{
                      background-color:#37393b !important;
                  }
              </style>
            </div>
          </div>
        </div>
      </section>
      <!-- Info Block #2-->
      <section class="bg-center-top bg-no-repeat py-5" style="margin-top: -110px; background-image: url({{ asset("assets/images/info02-bg.avif") }}); background-color: #fffbfb;  min-height: 400px;">
        <div class="container pt-5 pb-3 pb-md-4">
          <div class="row align-items-center">
            <div class="col-md-5 text-center text-md-right">
              <h2 class="h4" style="color: #591a77;">طراحی سایت اختصاصی با گرافیک خیره‌کننده</h2>
              <p class="text-muted pt-3 pb-3 pb-md-4" style="text-align: justify;font-size: 16px;">
                  با بهره‌گیری از سالها تجربه و دانش تخصصی، می‌توانیم وبسایت‌هایی زیبا و خیره‌کننده برای شما طراحی کنیم که هم زیبایی قابل توجهی دارند و هم سرعت لود آنها بسیار بالا است. رابط کاربری بهینه، عملکرد فوق‌العاده و استفاده از به‌روزترین تکنولوژی‌ها و پلتفرم‌های دنیا برای طراحی سایت، چنار خیام را منحصربفرد کرده است. 
                  <br> 
                  اگر می‌خواهید یک وبسایت سفارشی با قیمت مناسب داشته باشید و به دنبال شرکتی هستید که زود شما را به درآمد می‌رساند، با ما تماس بگیرید.
              </p><a class="btn btn-style-4 btn-primary athover" href="{{$header_phone->link}}">تماس مستقیم جهت مشاوره</a>
              <style>
                  .athover:hover{
                      background-color:#37393b !important;
                  }
              </style>
            </div>
            <div class="col-md-7 pt-3 pt-md-0"><img class="d-block mx-auto ml-md-auto" style="border-radius: 15px; max-width: 100%; height: auto; " src="{{asset("assets/images/web-development-sample.webp")}}" alt="طراحی سایت حرفه ای"></div>
          </div>
        </div>
      </section>
      <section class="bg-dark bg-center-top bg-no-repeat position-relative pt-5 pb-4 pb-md-5" >
        <div class="container bg-content py-5 my-md-5 text-center text-md-right">
          <div class="pb-md-5 mt-5 mb-md-5" >
            <h4 class="display-3 text-white" style="font-size: 20px;"><span class="d-block break-word" style="font-size: 30px !important;text-align: center;">کیفیت بین المللی را با ما تجربه کنید !</span><br><br>
            <span class="d-block break-word">با سالها تجربه در عرصه خدمات دیجیتال در عرصه بین المللی، و کار با ۱۲ کشور دنیا در سه قاره، آماده خدمت‌رسانی به شما هستیم.</span></h5>
            </h4>
          </div>
        </div>
      </section>
      <div style="height: 250px;"></div>

      <section class="container" style="margin-top: -250px;">
        <div class="bg-white box-shadow py-5 px-4 px-sm-5">
          <div class="row">
            @foreach ($site_service?->counters as $counter  )
            
              <div class="col-md-6 pb-4 mb-3">
                <h5><span class='d-inline-block   text-white px-2 py-1' style="background-color: {{ $counter->counter_color }}">{{$counter->value}}</span> {{$counter->title}}</h5>
                <p class="text-muted pb-3" style="text-align: justify;">
                  {!! $counter->des !!}
                </p>
                <hr>
              </div>
            @endforeach


          </div>
        </div>

      </section>

      <section class="position-relative bg-center-top bg-no-repeat" style="background-color: #2d3238;">
        <div class="img-cover bg-auto d-none d-md-block" style="background-image: url({{ asset("storage/".$site_service?->second_banner) }}); "></div>
        <div class="container bg-content pt-4 py-md-5">
          <div class="row py-lg-5">
            <div class="col-xl-6 col-lg-6 col-md-8 py-lg-5 my-lg-4 text-center text-md-right">
              <h2 class="h3 text-white pb-4">هر طرحی که در ذهنتان دارید را ما اینجا در چنار خیام عملی می‌کنیم.</h2>
            
                  <a class="btn btn-style-4 btn-primary athover" href="{{ route("portfolios") }}">بررسی نمونه وبسایت‌های چنار خیام</a>
                  <style>
                  .athover:hover{
                      background-color:#37393b !important;
                  }
              </style>
            </div>
          </div>
        </div>
      </section>
      <section class="container py-5">
        <h2 class="h3 block-title text-center pt-3">ویژگی های منحصر به فرد چنار خیام<small>
          چرا چنار خیام توانسته است رضایت اکثر مشتریان خود را به دست بیاورد؟
            </small></h2>
          <div class="row pt-3 pb-4 mb-3">
            @foreach ($site_service?->features as $feature)
            
                <div class="col-md-6">
                  <div class="icon-box icon-box-horizontal d-sm-table text-center text-sm-right">
                    <div class="d-sm-table-cell align-top">

                      <div class="icon-box-icon">
                        <img src="{{asset("storage/".$feature->image_path)}}" alt="{{ $feature->title }}"/>
                      </div>
                    </div>
                    <div class="d-sm-table-cell align-top pr-sm-4">
                      <h3 class="icon-box-title">{{ $feature->title }}</h3>
                      <p class="icon-box-text text-sm" style="text-align: justify;">
                        {!! $feature->des !!}
                          </p>
                    </div>
                  </div>
                </div>
            @endforeach
          </div>
      </section>
      <section class="container pt-lg-2 pb-5">
        <div class="row align-items-center">
          <div class="col-xl-5 offset-xl-1 col-lg-6 col-md-5 pb-4 text-center text-md-right">
            <h2 style="font-size: 24px;" class="h3">رشد خیره کننده بازدید سایت تنها در ۶ ماه رسیدن به بزرگترین رقبا در کمتر از ۱ سال</h2>
            <h3 style="color: #ac32e4;">
                بیش از ۴۵ هزار کلیک و ۵ میلیارد فروش در ۶ ماه!
            </h3>
             <h4 style="color: #ac32e4;">
                بیش از ۶۸۸ هزار بار نمایش ارگانیک در گوگل بدون تبلیغات
            </h4>
            <p class="text-muted pt-3 pb-4" style="text-align: justify;">
              شرکت چنار خیام با به روز نگه داشتن دانش خود در زمینه سئو و مطالعه پیوسته google seo guide اولویت های گوگل برای بهبود رتبه سایت و افزایش حداکثری ترافیک وبسایت را به خوبی می داند. ما با تولید محتوای باکیفیت، بهینه سازی فنی سایت، سئو داخلی و خارجی و ... خیلی سریع شما را به نتایج باورنکردنی می رسانیم.<br>
              با چنار خیام، اوج قله های گوگل را فتح خواهید کرد.
            </span></p>
          
          </div>
          <div class="col-lg-6 col-md-7"><img style="border-radius: 15px; max-width: 100%; height: auto; " src="{{ asset("storage/".$site_service?->third_banner) }}"  alt="نمونه نتایج سئو در شرکت چنار خیام"></div>
        </div>
      </section>

    <section class="container pt-4 pb-5">
        <h2 class="h3 block-title text-center pt-1">
                لیست قیمت طراحی سایت وردپرس در چنار خیام
            <small><span class='font-weight-medium text-danger'>*</span>
                توجه داشته باشید که با توجه به نرخ خریداری دامنه و هاست، ممکن است مقداری به تعرفه‌ها اضافه شود
            </small></h2>
        <div class="pricing-plans pt-4">
          <ul class="nav nav-tabs nav-tabs-style-3 pricing-tabs justify-content-center">
            <li class="nav-item"><a class="nav-link active" href="#" data-toggle="price" data-period="monthly">قیمت‌های روز</a></li>
          </ul>
           <div class="owl-carousel carousel-flush pt-2" data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;630&quot;:{&quot;items&quot;:2},&quot;991&quot;:{&quot;items&quot;:3},&quot;1200&quot;:{&quot;items&quot;:3}} }">
             @foreach ($wordpress_prices as $wordpress_price )
              <x-price-item :item="$wordpress_price" />
              @endforeach
           </div>
        </div>
    </section>
    <section class="container pt-4 pb-5">
        <h2 class="h3 block-title text-center pt-1">
               لیست قیمت طراحی سایت کدنویسی شده در چنار خیام
            <small><span class='font-weight-medium text-danger'>*</span>
            توجه داشته باشید که با توجه به نرخ خریداری دامنه و هاست، ممکن است مقداری به تعرفه‌ها اضافه شود
            </small></h2>
        <div class="pricing-plans pt-4">
          <ul class="nav nav-tabs nav-tabs-style-3 pricing-tabs justify-content-center">
            <li class="nav-item"><a class="nav-link active" href="#" data-toggle="price" data-period="monthly">قیمت‌های روز</a></li>
          </ul>
           <div class="owl-carousel carousel-flush pt-2" data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;630&quot;:{&quot;items&quot;:2},&quot;991&quot;:{&quot;items&quot;:3},&quot;1200&quot;:{&quot;items&quot;:3}} }">
            @foreach ($web_prices as $web_price )
             <x-price-item :item="$web_price" />
            @endforeach
           </div>
        </div>
    </section>
    <section class="container-fluid pb-5">
        <div class="bg-center-top bg-no-repeat py-5" style="background-image: url({{ asset("storage/".$site_service?->fourth_banner) }}); background-color: darkblue; " >
          <div class="container px-4 py-5">
            <div class="row justify-content-center py-3">
              <div class="col-xl-10 col-lg-9">
                  <h2 class=" text-white text-center pb-4">کیفیتی که انتظار داشتید، قیمتی که انتظار نداشتید</h2>
                  <br>
                <h2 class=" text-white text-center pb-4">سایت رویایی شما از اینجا شروع می شود</h2>
                <div class="pt-4 text-center"><a class="btn btn-style-4 btn-light" href="{{ $header_phone?->link }}">تماس مستقیم با واحد مشاوره</a></div>
              </div>
            </div>
          </div>
        </div>
      </section>
@endsection

