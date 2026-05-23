@extends('layout.header')
@section('page_name')
    انواع خدمات دیجیتال مارکتینگ | چنار خیام
@endsection
@section('meta')
    {!! $marketing_service?->meta !!}
@endsection
@section('content')
    <section class="bg-center-top bg-no-repeat box-shadow"
        style="background-color: #fbfaff; background-image: url({{ asset('storage/' . $marketing_service?->main_banner) }});">
        <div class="container-fluid pt-md-4">
            <div class="row align-items-center">
                <div class="col-xl-5 col-md-6 offset-xl-1 py-5 text-center text-md-right">
                    <h1 class="h2 block-title">

                        دیجیتال مارکتینگ حرفه‌ای و افزایش چندبرابری ترافیک سایت

                    </h1>
                    <p class="text-lg text-muted pt-3 d-block d-md-none d-lg-block">

                        تیم دیجیتال مارکتینگ حرفه‌ای چنار خیام، با سالها سابقه و تجارب گوناگون درمورد دنیای دیجیتال
                        مارکتینگ، انواع خدمات گوگل ادوردز، تبلیغات اینترنتی، ایمیلی، انیمیشنی، و ... را برای شما مدیریت
                        می‌کند. درنتیجه با حداقل هزینه می‌توانید از سایت و اپلیکیشن خود به درآمد برسید.

                    </p>

                    <div class="pt-3">
                        <a class="btn btn-style-4 btn-primary athover" href="{{ $header_phone?->link }}">
                            تماس مستقیم
                        </a><span class="mb-title"> </span></a><a class="btn btn-style-4 btn-primary"
                            href="https://api.whatsapp.com/send?phone=989216046570&text= سلام. وقت بخیر! من از طریق سایت چنار خیام با شما ارتباط میگیرم"
                            style="background-color: #028090;">
                            پیام به واتساپ
                        </a>
                        <style>
                            .athover:hover {
                                background-color: #028090 !important;
                            }
                        </style>
                    </div>
                </div>
                <div class="col-xl-5 col-md-6"><img class="d-block mx-auto"
                        src="{{ asset('storage/' . $marketing_service?->second_banner) }}" alt="CreateX Marketing"></div>
            </div>
        </div>
    </section>
    <section class="container py-5 my-2 my-md-4" id="services">
        <h2 class="h3 block-title text-center">انواع خدمات ویژه دیجیتال مارکتینگ در چنار خیام</h2>
        <div class="row pt-3">
            @foreach ($marketing_service?->features as $feature)
            
                <div class="col-md-6">
                    <a class="icon-box icon-box-horizontal d-sm-table text-center text-sm-right text-decoration-none"
                        href="#">
                        <div class="d-sm-table-cell align-top">
                            <div class="icon-box-image"><img src="{{ asset("storage/".$feature->image_path) }}" /></div>
                        </div>
                        <div class="d-sm-table-cell align-top pr-sm-4">
                            <h3 class="icon-box-title">{{ $feature->title }}</h3>
                            <p class="icon-box-text text-sm mb-0">
                                {!! $feature->des !!}

                            </p>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    </section>
    <section class="bg-center bg-repeat-y pt-3" style="background: linear-gradient(45deg, #3123ae, #c46bd6);">
        <div class="container-fluid pt-4">
          <div class="row align-items-center">
            <div class="col-xl-5 col-md-6 offset-xl-1"><img class="d-block mx-auto" src="{{ asset("storage/".$marketing_service->third_banner) }}" alt="خدمات دیجیتال مارکتینگ چنارخیام"></div>
            <div class="col-xl-5 col-md-6 text-center text-md-right py-5">
              <h2 class="h3 block-title text-white">راز موفقیت در کسب و کار، درخشیدن در دنیای دیجیتال است.</h2>
              <p class="text-lg text-white py-3">
                  
                  اگر می‌خواهید ترافیک ورودی به وبسایت خود را افزایش دهید یا حتی تماس های ورودی به شرکت یا کسب و کار خود را بیشتر کنید، یکی از بهترین و به‌صرفه‌ترین روش‌ها، تبلیغات دیجیتال است. با توجه به این نیاز مشتریان و همچنین توانمندی‌هایی که در عرصه دیجیتال مارکتینگ داریم، برآن شدیم که مجموعه‌ای کامل از تبلیغات دیجیتال را برای مشتریان محترم فراهم کنیم.
                  
              </p><a class="scroll-to btn btn-light mb-3 text-white" href="{{ $header_phone?->link }}">تماس مستقیم</a>
            </div>
          </div>
        </div>
    </section>
    <section class="bg-secondary pt-5 pb-4">
        <div class="container pt-2 pt-md-4">
          <h2 class="h3 block-title text-center">فرایند دیجیتال مارکتینگ در چنار خیام چگونه است؟</h2>
          <div class="row pt-3">
            <div class="col-lg-3 col-sm-6">
              <div class="step">
                <div class="step-number">۱</div>
                <h3 class="step-title">ارزیابی کسب و کار</h3>
                <p class="step-text text-sm">
                    در ابتدا باید کسب و کار شما را به دقت ارزیابی کنیم تا نقاط قوت و ضعف شما شناسایی شود. سپس در خصوص نحوه ارتقاء نقطه قوت و رفع نقطه ضعف‌ها به شما مشاوره می‌دهیم.
                    
                    </p>
              </div>
            </div>
            <div class="col-lg-3 col-sm-6">
              <div class="step">
                <div class="step-number">۲</div>
                <h3 class="step-title">آنالیز دقیق مشتریان هدف و بازار موجود</h3>
                <p class="step-text text-sm">
                    
                    در مرحله دوم از کار، مشتریان هدف و بازار شما به دقت آنالیز می‌شود. در این مرحله پتانسیل موجود و مسیرهای ارتباط با مشتریان هدف مشخص می‌شوند تا به سمت طرح ریزی تبلیغات حرکت کنیم.
                    
                    </p>
              </div>
            </div>
            <div class="col-lg-3 col-sm-6">
              <div class="step">
                <div class="step-number">۳</div>
                <h3 class="step-title">برنامه‌ریزی و طرح‌ریزی نقشه‌راه تبلیغات</h3>
                <p class="step-text text-sm">
                    در این مرحله با توجه به مراحل یک و دو، با توجه به شرایط موجود و آنالیزها بهترین برنامه تبلیغات دیجیتال طرح‌ریزی می‌شود. در این مرحله هدف اصلی ما برنامه ریزی برای تبلیغات پربازده و با کمترین هزینه ممکن است. 
                    </p>
              </div>
            </div>
            <div class="col-lg-3 col-sm-6">
              <div class="step">
                <div class="step-number">۴</div>
                <h3 class="step-title">اجرای تبلیغات دیجیتال</h3>
                <p class="step-text text-sm">
                    در مرحله نهایی، تبلیغات در بازه‌های یک، روزه، سه روزه و یک هفته ای اجرا و آنالیز می‌شود. سپس در نهایت یک بار دیگر تبلیغات بهینه می‌شود تا شما به بهترین بازخورد برسید. سعی داریم شما را هر چه سریع‌تر به درآمد برسانیم.
                    </p>
              </div>
            </div>
          </div>
        </div>
    </section>
     <section class="container-fluid pb-5" style="padding:0px !important">
        <div class="bg-center-top bg-no-repeat py-5" style="background-color: #3724b9;">
          <div class="container px-4">
            <div class="row align-items-center">
              <div class="col-md-7 py-3">
                <h2 class="h3 text-white pb-3">اجرای سریع گوگل ادز فقط با چنار خیام!</h2>
                <p class="text-lg text-white font-weight-medium">اجرای گوگل ادز فقط در دو الی سه روز کاری.</p>
                <p class="text-white pb-3">
                    
                    گوگل ادز خود را به ما بسپارید. طرح های گوگل ادز از 50 دلار به بالا هستند و می‌توانید اکانت خود را به هر میزان که می‌خواهید شارژ کنید. متخصصان ما با کمترین هزینه مدیریت، سرویس گوگل ادز را برای شما فعال می‌کنند.
                    </p><a class="btn btn-light" href="{{ $header_phone?->link }}">تماس بگیرید</a>
              </div>
              <div class="col-md-5"><img class="d-block mx-auto" src="{{ asset("storage/".$marketing_service?->fourth_banner) }}" alt="CreateX Marketing"></div>
            </div>
          </div>
        </div>
      </section>
@endsection
