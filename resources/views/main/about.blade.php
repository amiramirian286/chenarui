@extends('layout.header')
@section('meta')
    @foreach ($abouts as $item)
        @if ($item->meta)
            {!! $item->meta !!}
        @endif
    @endforeach
@endsection
@section('page_name')
    درباره ما
@endsection
@section('content')
    <x-breadcrumb title="درباره ما" :category="['درباره ما']" subtitle="چنار خیام را بیشتر بشناسید" />
    <div class="container pb-5 mb-3">
        @foreach ($abouts as $about)
        
            <div class="d-md-table w-100 p-4 p-lg-5 mb-30 box-shadow">
            <div class="d-md-table-cell align-middle mx-auto mb-4 mb-md-0" style="width: 150px;"><img class="d-block w-100" src="{{ asset("storage/".$about->image) }}" alt="{{$about->alt}}"></div>
            <div class="d-md-table-cell align-middle pr-md-4 pr-lg-5 text-center text-md-right">
                <h3 class="h4">{{ $about->title }}</h3>
                <p class="text-muted" style="text-align: justify;">
                    {!! $about->des !!}
                </p>
                @if($about->link_url && $about->link_title)
                <a class="font-weight-medium text-decoration-none" href="{{$about->link_url}}">{{$about->link_title}}<i class="fe-icon-arrow-left d-inline-block align-middle mr-1"></i></a>
                @endif
            </div>
            </div>
        @endforeach
    </div>
    <section class="d-lg-table bg-secondary">
        <div class="d-none d-lg-table-cell align-middle w-50 bg-center bg-no-repeat bg-cover text-center" style="background-image: url({{ asset("assets/images/about-skills-bg.webp") }});"><a class="video-player-button" href="https://player.vimeo.com/video/93641234?color=ac32e4&amp;title=0&amp;byline=0&amp;portrait=0" data-fancybox data-width="1000" data-height="563"><i class="fe-icon-play"></i></a><span class="d-block video-player-label text-muted pt-3"></span></div>
        <div class="d-lg-table-cell py-5 my-lg-5 px-2 px-lg-5">
          <div class="p-3">
            <h2 class="h3 block-title mb-4">مهارت های کلیدی ما</h2>
            <p class="text-muted pb-4" style="text-align: justify;">اگر می‌خواهید بدانید که یک شرکت برنامه نویسی، طراحی سایت و اپلیکیشن چقدر توانمند است، باید به میزان توانایی‌های تیم آن توجه کنید. ما تنها شرکتی هستیم که در حوزه‌های مختلف نظیر طراحی سایت، اپلیکیشن، سئو، دیجیتال مارکتینگ، و گرافیک مسلط هستیم. تمامی پروژه‌ها را با علم روز دنیا انجام می‌دهیم و هرگز به پلتفرم‌های قالب آماده و مبتنی بر وب قناعت نکرده ایم! درصد کارکنان فعال ما در حوزه های مختلف برنامه نویسی و طراحی را در زیر می‌بینید.</p>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar" role="progressbar" style="width: 95%;" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-globe"></i> طراحی و توسعه وب سایت - ٪ 95</span></div>
            </div>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar bg-accent" role="progressbar" style="width: 85%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-monitor"></i>طراح رابط کاربری (UI / UX) - ٪ 85</span></div>
            </div>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar bg-info" role="progressbar" style="width: 100%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-edit"></i>ایلاستریتور و فوتوشاپ و انیمیت - ٪ 100</span></div>
            </div>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar bg-success" role="progressbar" style="width: 80%;" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-feather"></i>ساخت اپلیکیشن - ٪ 80</span></div>
            </div>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar bg-warning" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-database"></i>برنامه نویسی سمت سرور - ٪ 75</span></div>
            </div>
            <!-- Progress-->
            <div class="progress mb-3">
                <div class="progress-bar bg-danger" role="progressbar" style="width: 70%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"><span><i class="fe-icon-settings"></i>هوش مصنوعی - ٪ 70</span></div>
            </div>
          </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="h3 block-title text-center mt-2 mb-5">برخی از مشتریان چنار خیام<small>
                    سال هاست که معتبرترین شرکت ها و برندها با ما همراه هستند
                </small></h2>
            <div class="row">
                @foreach($customer_logos as $customer_logo)
                <div class="col-6 col-md-3">
                    <a class="d-block box-shadow py-5 mb-30" href="{{$customer_logo->web_linke}}">
                        <img class="d-block mx-auto" src="{{asset("storage/".$customer_logo->image_path)}}" style="width:75%; aspect-ratio: 1; object-fit: contain;" width="165" alt="{{$customer_logo->image_alt}}">
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
