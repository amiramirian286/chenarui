<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="utf-8">

    <!-- SEO Meta Tags-->

    <!-- Viewport-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon and Touch Icons-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="mask-icon" color="#343b43" href="{{ asset('assets/safari-pinned-tab.svg') }}">
    <meta name="msapplication-TileColor" content="#603cba">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendor Styles including: Font Icons, Plugins, etc.-->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/iziToast.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/noUISlider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/socicon.css') }}">
    <!-- Main Theme Styles + Bootstrap-->
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/theme.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/swiper-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/owl.carousel.min.css') }}">
    <link rel="alternate" type="application/rss+xml" title="چنار خیام RSS Feed" href="https://chenarkhayyam.com/feed/rss" />
    <link rel="alternate" type="application/feed+json" title="چنار خیام JSON Feed" href="https://chenarkhayyam.com/feed/json" />

    <!-- Modernizr-->
    <script src="{{ asset('assets/js/modernizr.min.js') }}"></script>
    @yield('meta')
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17024232144">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17024232144');
</script>
</head>

<body>
    <div class="wrapper">
        <div class="offcanvas-container is-triggered offcanvas-container-reverse" id="mobile-menu"><span
                class="offcanvas-close">
                <!--<img src="top-header.avif" />-->
                <br><i class="fe-icon-x"></i></span>

            <div class="px-4 pb-4">
                <h6>منو</h6>
                <div class="d-flex justify-content-between pt-2">

                    <a class="btn btn-primary btn-sm btn-block" href="{{ route('user.dashboard') }}"
                        style="border-radius: 4px !important;"><i class="fe-icon-user"></i>&nbsp;ورود به حساب کاربری</a>
                </div>
            </div>
            <div class="offcanvas-scrollable-area border-top" style="height:calc(100% - 235px); top: 144px;">
                <!-- Mobile Menu-->
                <div class="accordion mobile-menu" id="accordion-menu">
                    <!-- Home-->
                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="https://chenarkhayyam.com/">صفحه
                                اصلی</a></div>
                        <div class="collapse" id="home-submenu" data-parent="#accordion-menu">
                            <div class="card-body">

                            </div>
                        </div>
                    </div>

                    <!-- Portfolio-->
                    <div class="card">

                        <div class="card-header"><a class="mobile-menu-link" href="{{route("services")}}">خدمات چنار خیام</a><a
                                class="collapsed" href="#portfolio-submenu" aria-label="open submenu items"
                                data-toggle="collapse"></a></div>
                        <div class="collapse" id="portfolio-submenu" data-parent="#accordion-menu">
                            <div class="card-body">
                                <ul>
                                    <li class="dropdown-item"><a href="{{ route('web-development') }}">طراحی سایت</a>
                                    </li>

                                    <li class="dropdown-item"><a href="{{ route('app-development') }}">طراحی
                                            اپلیکیشن</a></li>
                                    <li class="dropdown-item"><a href="{{ route('seo') }}">خدمات سئو</a></li>
                                    <li class="dropdown-item"><a href="{{ route('graphic') }}"> طراحی UI/UX </a></li>



                                </ul>

                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route('shop') }}"> فروشگاه سایت
                                آماده</a>
                        </div>

                    </div>
                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="https://chenarkhayyam.com/">دانلود
                                قالب</a><a class="collapsed" href="#portfolio-submenu"
                                aria-label="open submenu items" data-toggle="collapse"></a></div>
                        <div class="collapse" id="portfolio-submenu" data-parent="#accordion-menu">
                            <div class="card-body">
                                <ul>
                                    <li class="dropdown-item"><a
                                            href="{{ route('template', ['type' => 'wordpress']) }}">قالب وردپرس</a></li>

                                    <li class="dropdown-item"><a
                                            href="{{ route('template', ['type' => 'html']) }}">قالب html</a></li>


                                </ul>

                            </div>
                        </div>
                    </div>
                    <!--Blog-->
                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route("blogs") }}">وبلاگ</a>
                            <!--<a class="collapsed" href="#blog-submenu" data-toggle="collapse"></a>-->
                        </div>
                        <div class="collapse" id="blog-submenu" data-parent="#accordion-menu">

                        </div>
                    </div>

                    <!--samples-->

                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route('portfolios') }}">نمونه
                                کارها</a>
                            <!--<a class="collapsed" href="#blog-submenu" data-toggle="collapse"></a>-->
                        </div>
                        <div class="collapse" id="blog-submenu" data-parent="#accordion-menu">
                        </div>
                    </div>



                    <!-- about us-->
                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route('about') }}">درباره
                                ما</a>
                            <!--<a class="collapsed" href="#blog-submenu" data-toggle="collapse"></a>-->
                        </div>
                        <div class="collapse" id="blog-submenu" data-parent="#accordion-menu">
                        </div>
                    </div>
                    <!--contact us-->


                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route('contact') }}">تماس با
                                ما</a>
                            <!--<a class="collapsed" href="#blog-submenu" data-toggle="collapse"></a>-->
                        </div>
                        <div class="collapse" id="blog-submenu" data-parent="#accordion-menu">
                        </div>
                    </div>



                    <!--FAQ-->

                    <div class="card">
                        <div class="card-header"><a class="mobile-menu-link" href="{{ route('faqs') }}">سوالات
                                متداول</a>
                            <!--<a class="collapsed" href="#blog-submenu" data-toggle="collapse"></a>-->
                        </div>
                        <div class="collapse" id="blog-submenu" data-parent="#accordion-menu">
                        </div>
                    </div>



                </div>
            </div>
            <!--<div -->


        </div>
        <style>
            .img-nav{
                height: 90px;
                width: 90px !important;
            }
            @media (max-width: 991.98px) {
                .img-nav{
                height: 70px;
                width: 70px !important;
            }
            }
        </style>

        <header class="navbar-wrapper navbar-sticky">
            <div class="d-table-cell align-middle pl-md-3"><a class="navbar-brand ml-1"
                    href="https://chenarkhayyam.com/" style="padding: 20px 10px;"><img src="{{ asset('assets/images/logo.webp') }}"
                        alt="لوگوی چنار خیام" width="127" height="127" class="img-nav"
                        alt="لوگوی چنار خیام" /></a></div>
            <div class="d-table-cell w-100 align-middle pl-md-3">
                <div class="navbar-top d-none d-lg-flex justify-content-between align-items-center">
                    <div>
                        @foreach ($contacts as $contact)
                            @if ($contact?->type == 'phone')
                                <a class="navbar-link ml-3" href="{{ $contact?->link }}" style="color: black"><i
                                        class="fe-icon-phone"></i>{{ $contact?->name }}</a>
                            @elseif($contact?->type == 'email')
                                <a class="navbar-link ml-3" href="{{ $contact?->link }}" style="color: black"><i
                                        class="fe-icon-mail"></i>{{ $contact?->name }}</a>
                            @elseif($contact?->type == 'office')
                                <a class="navi-link text-black" href="{{ $contact?->link }}" style="color: black"
                                    target="_blank"> <i
                                        class="fe-icon-map-pin text-black opacity-60"></i>{{ $contact?->name }}</a>
                            @endif
                        @endforeach


                    </div>
                    <div>
                        <ul class="list-inline mb-0">


                        </ul>
                    </div>
                </div>
                <div class="navbar justify-content-end justify-content-lg-between">

                    <ul class="navbar-nav d-none d-lg-block">
                        <!-- Home-->
                        <li class="nav-item mega-dropdown-toggle"><a class="nav-link"
                                href="https://chenarkhayyam.com/">صفحه اصلی</a>
                        </li>

                        <li class="nav-item dropdown-toggle"><a class="nav-link" aria-label="open submenu items"
                                href="{{route("services")}}"> خدمات چنار خیام</a>
                            <ul class="dropdown-menu">

                                <li class="dropdown-item"><a href="{{ route('web-development') }}">طراحی سایت</a>
                                </li>
                                <li class="dropdown-item"><a href="{{ route('app-development') }}">طراحی اپلیکیشن</a>
                                </li>
                                <li class="dropdown-item"><a href="{{ route('seo') }}">خدمات سئو</a></li>
                                <li class="dropdown-item"><a href="{{ route('graphic') }}"> طراحی UI/UX </a></li>

                                <li class="dropdown-item"><a href="{{ route('digital-marketing') }}">دیجیتال مارکتینگ
                                    </a></li>

                            </ul>
                        </li>


                        <li class="nav-item dropdown-toggle"><a class="nav-link" href="{{ route('shop') }}"
                                aria-label="open submenu items"> فروشگاه سایت آماده</a>
                        </li>

                        <li class="nav-item dropdown-toggle"><a class="nav-link" aria-label="open submenu items"
                                href="https://chenarkhayyam.com/"> دانلود قالب</a>
                            <ul class="dropdown-menu">

                                <li class="dropdown-item"><a
                                        href="{{ route('template', ['type' => 'wordpress']) }}">قالب وردپرس</a></li>
                                <li class="dropdown-item"><a href="{{ route('template', ['type' => 'html']) }}">قالب
                                        html</a></li>
                            </ul>
                        </li>
                        <!-- Blog-->
                        <li class="nav-item mega-dropdown-toggle"><a class="nav-link"
                                href="{{ route('blogs') }}">وبلاگ</a>
                        </li>
                        <li class="nav-item mega-dropdown-toggle"><a class="nav-link"
                                href="{{ route('portfolios') }}">نمونه کار</a>
                        </li>

                        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">درباره ما</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">تماس با ما</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('faqs') }}">سؤالات متداول</a></li>
                    </ul>
                    <div>
                        <ul class="navbar-buttons d-inline-block align-middle mr-lg-2">
                            <li class="d-block d-lg-none"><a href="#mobile-menu" aria-label="mobile menu"
                                    data-toggle="offcanvas"><i class="fe-icon-menu"></i></a></li>

                        </ul>
                        <a class="btn btn-gradient mr-3 d-none d-xl-inline-block" href="{{ $direct_call?->link }}"
                            target="_blank" style="border-radius: 4px !important;">تماس مستقیم</a>
                        <a class="btn btn-gradient mr-3 d-none d-xl-inline-block" href="{{ route('user.dashboard') }}"
                            style="border-radius: 4px !important;">ورود به حساب کاربری</a>

                    </div>
                </div>
            </div>

        </header>
        @yield('content')

        <div class="navv">

            <div class="navv-slot ">
                <a href="https://api.whatsapp.com/send?phone=989379050805&text= سلام. وقت بخیر! من از طریق سایت چنار خیام با شما ارتباط میگیرم."
                    role="button" class="floating-button">
                    <i class=""><img src="{{ asset('assets/images/whatsapp.png') }}" /></i>
                </a>
            </div>
            <div class="navv-slot ">
                <a href="tel:02126371682" role="button" class="floating-button">
                    <i class=""><img src="{{ asset('assets/images/call-male.png') }}" /></i>
                </a>
            </div>
            <div class="navv-slot ">
                <a href="{{ $header_phone?->link }}" role="button" class="floating-button">
                    <img src="{{ asset('assets/images/call-male.png') }}" /></i>
                </a>
            </div>
            <div class="navv-slot ">
                <a href="mailto:info@chenarkhayyam.com" role="button" class="floating-button">
                    <img src="{{ asset('assets/images/gmail-login.png') }}" /></i>
                </a>
            </div>


        </div>
        <footer class="bg-dark pt-5">
            <div class="container pt-2">
                <div class="row">
                    <div class="col-lg-3 pb-4 mb-2"><a class="navbar-brand d-inline-block mb-4" href="./"><img
                                src="{{ asset('assets/images/favicon-2.webp') }}" width="127" height="127"
                                alt="لوگوی چنار خیام"></a>
                        <p class="text-sm text-white opacity-50">
                            چنار خیام، سال ها مورد اعتماد سازمان‌ها و شرکت‌های متعدد بوده است و در چنار خیام سعی داشته
                            ایم تا یک تیم کامل طراحی سایت، ساخت اپلیکیشن، سئو، بازاریابی دیجیتال، تبلیغات و طراحی
                            گرافیکی و انیمیشن را برای شما عزیزان فراهم کنیم. با چنار خیام زود به درآمد برسید.
                        </p>


                    </div>
                    <div class="col-lg-6">
                        <div class="widget widget-light-skin mb-0">
                            <h3 class="widget-title">لینک های مفید</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="widget widget-categories widget-light-skin">
                                    <ul>
                                        <li><a href="{{ route('about') }}">درباره ما</a></li>
                                        <li><a href="{{ route('web-development') }}">طراحی سایت</a></li>
                                        <li><a href="{{ route('app-development') }}">طراحی اپلیکیشن موبایل</a></li>
                                        <li><a href="{{ route('seo') }}">سئو حرفه‌ای</a></li>
                                        <li><a href="{{ route('digital-marketing') }}">دیجیتال مارکتینگ</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="widget widget-categories widget-light-skin">
                                    <ul>
                                        <li><a href="{{ route('contact') }}">تماس با ما</a></li>
                                        <li><a href="{{ route('faqs') }}">سوالات پرتکرار</a></li>
                                        <li><a href="{{ route("blogs") }}">وبلاگ</a></li>
                                        <li><a href="{{ route("privacy") }}">سیاست های حریم خصوصی</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">

                        <div class="widget widget-light-skin">
                            <h4 class="widget-title">ارتباط با ما</h4>
                            <ul class="list-icon text-md pb-2">

                                @foreach ($contacts as $contact)
                                    <li>
                                        @if ($contact->type == 'office')
                                            <i class="fe-icon-map-pin text-white opacity-60"></i>
                                        @elseif($contact->type == 'phone')
                                            <i class="fe-icon-phone text-white opacity-60"></i>
                                        @elseif($contact->type == 'email')
                                            <i class="fe-icon-mail text-white opacity-60"></i>
                                        @endif

                                        <a class="navi-link text-white" href="{{ $contact->link }}" target="_blank"
                                            style="font-size: large;">{{ $contact->name }}</a>
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="margin: auto; padding-bottom: 100px;">
                <div class="widget widget-light-skin mb-0">
                    <h4 class="widget-title">مقالات مهم</h4>
                </div>

                <div class="row">

                    @foreach ($impo_blogs->chunk(5) as $blogs)
                        <div class="col-md-3">
                            <div class="widget widget-categories widget-light-skin">
                                <ul>

                                    @foreach ($blogs as $blog)
                                        <li>
                                            <a href="{{ url('single-post?id=' . $blog->id) }}">
                                                {{ $blog->title }}
                                            </a>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>


        </footer>
            <x-float-button />



    </div>
    <a class="scroll-to-top-btn" href="#"><i class="fe-icon-chevron-up"></i></a>
    <div class="site-backdrop"></div>
    <script src="{{ asset('assets/js/vendor/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/gmap3.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/iziToast.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-custom.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/owl.carousel.min.js') }}"></script>

</body>

</html>
