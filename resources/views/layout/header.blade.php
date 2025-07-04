<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    @yield('meta')
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="دکتر سفیدپی">
    <link rel="icon" href="{{ asset('assets/images/favicon/1.png') }}" type="image/x-icon">
    <title>@yield('page_name') {{ $shop_name }} </title>

    <!-- Google font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Russo+One&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Indie+Flower&amp;display=swap" rel="stylesheet">

    <!-- bootstrap css -->
    <link id="rtl-link" rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/bootstrap.css') }}">
    <link id="rtl-link" rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/bootstrap.rtl.css') }}">

    <!-- font-awesome css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/font-awesome.css') }}">

    <!-- feather icon css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/feather-icon.css') }}">

    <!-- slick css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/slick/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/slick/slick-theme.css') }}">

    <!-- Iconly css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bulk-style.css') }}">
    <!-- Template css -->
    <link id="color-link" rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font.css') }}">
    <!-- latest jquery-->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('assets/css/style-at.css') }}">
</head>

<body style="padding:0 !important">


    <!--<div class="fullpage-loader">-->
    <!--    <span></span>-->
    <!--    <span></span>-->
    <!--    <span></span>-->
    <!--    <span></span>-->
    <!--    <span></span>-->
    <!--    <span></span>-->
    <!--</div>-->

    <header class="pb-md-0 pb-0">

        <div class="header-top">
            <div class="container-fluid-lg">
                <div class="row" style="    justify-content: space-between;">
                    <div class="col-xxl-3 col-3 d-xl-block d-none">
                        <div class="top-left-header">
                            <a href="#" aria-label="google map">
                                <img src="{{ asset('assets/icons/google.webp') }}" loading="lazy" alt="google maps"
                                    style="width: 25px; margin-left: 7px;">
                            </a>
                            {{-- <a href="">
                                <img src="{{ asset('gallery/icons/balad.webp') }}" alt="balad"
                                    style="width: 25px; margin-left: 7px;">
                            </a>
                            <a href="">
                                <img src="{{ asset('gallery/icons/neshan.webp') }}" alt="neshan"
                                    style="width: 25px; margin-left: 7px;">
                            </a> --}}
                        </div>
                    </div>

                    <div class="col-xxl-6 col-lg-6 d-lg-block d-none">
                        <div class="header-offer">
                            <div class="notification-slider">

                                <div>
                                    <div class="timer-notification">
                                        <h6>
                                            سفارش آنلاین فراورده‌های سلامت غیر داروئی
                                        </h6>
                                    </div>
                                </div>
                                <div>
                                    <div class="timer-notification">
                                        <h6>
                                            سفارش آنلاین مکمل‌های غذایی و لوازم آرایشی و بهداشتی
                                        </h6>
                                    </div>
                                </div>
                                <div>
                                    <div class="timer-notification">
                                        <h6>
                                            در کمترین زمان سفارش خود را درب منزل تحویل بگیرید
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <ul class="about-list right-nav-about">
                            <li class="right-nav-list">
                                <div class="dropdown theme-form-select">
                                    @if($header_phone)
                                    <a href="{{ $header_phone->link }}" style="color:black">
                                        تماس:
                                        {{ $header_phone->name }}</a>
                                    @endif
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="mobile-search">
                <form method="GET" action="{{ route('search') }}">
                    @csrf
                    <div class="search-box px-2 pt-1">
                        <div class="input-group">
                            <input type="search" class="form-control search-input" name="search" placeholder="جستجو" aria-label="" aria-describedby="button-addon2">
                            <button class="btn search-button-2 search-btn" aria-label="search button" type="submit" id="button-addon2" style="background: #0000005d">
                                <i data-feather="search"  style="width: 20px; color:white"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="top-nav top-header sticky-header pb-2" style="z-index:1000">
            <div class="container-fluid-lg">
                <div class="row">
                    <div class="col-12">
                        <div class="navbar-top">
                            <li class="mobile-category d-xl-none d-inline m-2">
                                <a href="#" onclick="javascript:void(0)" aria-label="choose among categories">
                                    <i class="iconly-Category icli js-link" style="color:black; font-size:23px"></i>
                                </a>
                            </li>

                            <a href="{{ route('index') }}" class="web-logo nav-logo">
                                {{-- <img src="{{ asset('assets/images/logo/2.webp') }}" class="img-fluid blur-up lazyload"
                                    alt=""> --}}
                                <x-logo/>
                            </a>
                            <div class="middle-box">
                                <form method="GET" action="{{ route('search') }}">
                                    @csrf
                                    <div class="search-box">
                                        <div class="input-group">
                                            <input type="search" class="form-control search-input" name="search"
                                                placeholder="جستجو" aria-label="" aria-describedby="button-addon2">
                                            <button class="btn search-button-2 search-btn" aria-label="search button"
                                                type="submit" id="button-addon2">
                                                <i data-feather="search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="rightside-box">
                                <div class="search-full">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i data-feather="search" class="font-light"></i>
                                        </span>
                                        <input type="text" class="form-control search-type"
                                            placeholder="جستجو ...">
                                        <span class="input-group-text close-search">
                                            <i data-feather="x" class="font-light"></i>
                                        </span>
                                    </div>
                                </div>
                                <ul class="right-side-menu">
                                    <li class="right-side">
                                    </li>
                                    <a class="right-side" href="{{ route('cart.show') }}">
                                        <div class="onhover-dropdown header-badge" style="cursor: pointer;">
                                            <button type="button" class="btn p-0 position-relative header-wishlist">
                                                <i data-feather="shopping-cart"></i>
                                                <span class="position-absolute top-0 start-100 translate-middle badge">{{ count($menu_cart) }}</span>
                                            </button>
                                        </div>
                                    </a>
                                    <a class="right-side onhover-dropdown" href="{{ route('user.dashboard') }}" aria-label="login">
                                        <div class="delivery-login-box" style="cursor: pointer;">
                                            <div class="delivery-icon">
                                                <i data-feather="user"></i>
                                            </div>
                                        </div>
                                    </a>
                                </ul>
                            </div>

                        </div>
                        <div class="header-nav pt-3">

                            <div class="header-nav-left">

                                <!--***********************    -->
                                <div class="category-dropdown" style="z-index: 100000;">

                                    <div class="category-title">
                                        <h5>دسته بندی</h5>
                                        <button type="button" class="btn p-0 close-button text-content"
                                            aria-label="category choose">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>

                                    <ul class="category-list" style="overflow: auto;max-height: 90vh;">
                                        @foreach ($header_categories as $category)
                                            <li class="onhover-category-list">
                                                <a href="#" onclick="javascript:void(0)" class="category-name">
                                                    <img src="/storage/{{ $category->image_path }}"
                                                        alt="{{ $category->title }}">
                                                    <h6
                                                        onclick="window,location.replace('{{ route('shop.category', ['id'=>$category->id]) }}')">
                                                        {{ $category->title }}</h6>
                                                    <i class="fa-solid fa-angle-left"></i>
                                                </a>
                                                @if (count($category->children) > 0)
                                                    <div class="onhover-category-box">
                                                        @foreach ($category->children as $child)
                                                            <div class="list-1">
                                                                <div class="category-title-box">
                                                                    <a href="{{ route('shop.category', ['id'=>$child->id]) }}">
                                                                        <h5>{{ $child->title }}</h5>
                                                                    </a>
                                                                </div>
                                                                @if (count($child->children) > 0)
                                                                    <ul>
                                                                        @foreach ($child->children as $item)
                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('shop.category', ['id'=>$item->id]) }}">{{ $item->title }}</a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>


                                </div>
                                <!--***********************    -->
                            </div>
                            <div class="header-nav-middle">
                                <div class="main-nav navbar navbar-expand-xl navbar-light navbar-sticky">
                                    <div class="offcanvas offcanvas-collapse order-xl-2" id="primaryMenu">
                                        <div class="offcanvas-header navbar-shadow">
                                            <h5>منو</h5>
                                            <button class="btn-close lead" type="button" data-bs-dismiss="offcanvas"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="offcanvas-body">
                                            <ul class="navbar-nav">
                                                @if ($header_categories)
                                                    @foreach ($header_categories as $item)
                                                        <div class="header-nav-left">
                                                            <button
                                                                class="dropdown-category dropdown-category-2 px-3 py-2">
                                                                <a href="{{ route('shop.category', ['id'=>$item->id]) }}"
                                                                    style="color:black">
                                                                    <span style="font-size: 15px !important;">
                                                                        {{ $item->title }}
                                                                    </span>
                                                                </a>
                                                            </button>
                                                            @if (count($item->children) > 0)
                                                                <div class="category-dropdown">
                                                                    <ul class="category-list" style="width:85vw; ">
                                                                        @foreach ($item->children as $first_child)
                                                                            <li @if ($first_child->has_subcategory == 1) class="onhover-category-list" @endif
                                                                                style="width:revert !important">
                                                                                @if ($first_child->has_subcategory == 1)
                                                                                    <a href="#"
                                                                                        onclick="javascript:void(0)"
                                                                                        class="category-name">
                                                                                        <a
                                                                                            href="{{ route('shop.category', ['id'=>$first_child->id]) }}">

                                                                                            <span>{{ $first_child->title }}</span>
                                                                                            <i
                                                                                                class="fa-solid fa-chevron-down"></i>
                                                                                        </a>
                                                                                    </a>
                                                                                @else
                                                                                    <a
                                                                                        href="{{ route('shop.category', ['id'=>$first_child->id]) }}">
                                                                                        <span>{{ $first_child->title }}</span>
                                                                                    </a>
                                                                                @endif
                                                                                @if (count($first_child->children) > 0)
                                                                                    <div class="onhover-category-box"
                                                                                        style="direction:ltr; height:63vh; display: flex;flex-direction: column;flex-wrap: wrap;">

                                                                                        <ul class="list-container" >
                                                                                            @foreach ($first_child->children as $second_child)
                                                                                            
                                                                                                <li class="category-title-boxat">
                                                                                                    <a href="{{ route('shop.category', ['id'=>$second_child->id]) }}">
                                                                                                        <h5>
                                                                                                            {{ $second_child->title }}
                                                                                                        </h5>
                                                                                                    </a>
                                                                                                </li>
                                                                                                @if (count($second_child->children) > 0)
                                                                                                    @foreach ($second_child->children as $third_child)
                                                                                                        <li>
                                                                                                            <a
                                                                                                                href="{{ route('shop.category', ['id'=> $third_child->id]) }}">
                                                                                                                {{ $third_child->title }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    @endforeach
                                                                                                @endif
                                                                                            @endforeach   
                                                                                        </ul>
                                                                                        
                                                                                        <style>
                                                                                            .list-container{
                                                                                                max-height: 98%;
                                                                                                display: flex;
                                                                                                flex-wrap: wrap;
                                                                                                flex-direction: column;
                                                                                                width: 100%;
                                                                                                overflow: auto;
                                                                                            }
                                                                                            header .header-nav .header-nav-left .category-dropdown .category-list li {
                                                                                                width: auto;
                                                                                            }
                                                                                            header .header-nav .header-nav-left .category-dropdown .category-list ul {
                                                                                                list-style-type: none;
                                                                                            }
                                                                                            .category-title-boxat h5{
                                                                                                font-weight: bold;
                                                                                                color:var(--theme-color);
                                                                                                font-size: 15px !important;
                                                                                                margin-top:5px;
                                                                                            }
                                                                                        </style>


                                                                                    </div>
                                                                                @endif
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>


    </header>

    <!-- mobile fix menu start -->
    <div class="mobile-menu d-xl-none d-block mobile-cart">
        <ul>
            <li class="active">
                <a href="{{ config('app.url') }}">
                    <i class="iconly-Home icli" style="color: #000000 !important;"></i>
                    <span style="color: #000000 !important;">خانه</span>
                </a>
            </li>

            <li class="mobile-category">
                <a href="#" onclick="javascript:void(0)">
                    <i class="iconly-Category icli js-link" style="color: #000000 !important;"></i>
                    <span style="color: #000000 !important;">دسته بندی</span>
                </a>
            </li>

            <li>
                <a href="{{ route('search') }}" class="search-box">
                    <i class="iconly-Search icli" style="color: #000000 !important;"></i>
                    <span style="color: #000000 !important;">جستجو</span>
                </a>
            </li>

            <li>
                <a href="{{ route('user.user-wishlist') }}" >
                    <i class="iconly-Heart icli" style="color: #000000 !important;"></i>
                    <span style="color: #000000 !important;">علاقه‌مندی</span>
                </a>
            </li>

            <li>
                <a href="{{ route('cart.show') }}">
                    <i class="iconly-Bag-2 icli fly-cate" style="color: #000000 !important;"></i>
                    <span style="color: #000000 !important;">سبد خرید</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- mobile fix menu end -->

    <style>
        @media (max-width: 1200px) {
            header .timer-notification {
                text-align: right !important;
            }
            header .header-nav .header-nav-left .category-dropdown .category-list li {
                width:100%;
            }
        }

        @media (min-width: 1200px) {
            header .timer-notification {
                text-align: center !important;
            }
        }

        .onhover-category-list {
            display: block;
            width: revert !important
        }

        .onhover-category-box {
            direction: rtl !important;
        }

        .onhover-category-box::before {
            margin-top: 100px;
        }
            /* Remove bullets from the category list */
        .category-list, .category-list ul {
            list-style-type: none;
            padding: 0; /* Remove default padding */
            margin: 0; /* Remove default margin */
        }

        .onhover-category-list li {
            list-style-type: none;
        }

        .onhover-category-box ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        
        </style>




    @yield('content')



    <footer class="section-t-space">
        <div class="container-fluid-lg">
            <div class="service-section">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="service-contain">
                            <div class="service-box">
                                <div class="service-image">
                                    <img width="40" height="40" loading="lazy"
                                        src="{{ asset('assets/svg/product.webp') }}" class="blur-up lazyload"
                                        alt="لوگوی محصول">
                                </div>

                                <div class="service-detail">
                                    <h3>اصالت کالا</h3>
                                </div>
                            </div>

                            <div class="service-box">
                                <div class="service-image">
                                    <img width="40" height="40" loading="lazy"
                                        src="{{ asset('assets/svg/delivery.svg') }}" class="blur-up lazyload"
                                        alt="delivery">
                                </div>

                                <div class="service-detail">
                                    <h3>ارسال سریع</h3>
                                </div>
                            </div>

                            <div class="service-box">
                                <div class="service-image">
                                    <img width="40" height="40" loading="lazy"
                                        src="{{ asset('assets/svg/discount.svg') }}" class="blur-up lazyload"
                                        alt="discount">
                                </div>

                                <div class="service-detail">
                                    <h3>تخفیف های ویژه</h3>
                                </div>
                            </div>

                            <div class="service-box">
                                <div class="service-image">
                                    <img width="40" height="40" src="{{ asset('assets/svg/market.svg') }}"
                                        loading="lazy" class="blur-up lazyload" alt="market">
                                </div>

                                <div class="service-detail">
                                    <h3>بهترین قیمت</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-footer section-b-space section-t-space">
                <div class="row g-md-4 g-3">
                    <div class="col-xl-3 col-lg-3 col-sm-6">
                        <div class="footer-logo">
                            <div class="theme-logo">
                                <a href="{{ route('index') }}">
                                    {{-- <img width="160" height="35"
                                        src="{{ asset('assets/images/logo/2.webp') }}" loading="lazy"
                                        class="blur-up lazyload" alt="لوگوی سایت"> --}}
                                    <x-logo/>
                                </a>
                            </div>

                            <div class="footer-logo-contain">
                                <p>
                                    <!--?= $shop_name ?--> یکی از داروخانه‌های آنلاین معتبر در ایران است که به شما امکان
                                    می‌دهد انواع داروها، مکمل‌های غذایی، لوازم آرایشی و بهداشتی را به صورت آنلاین سفارش
                                    داده
                                    و در کمترین زمان ممکن درب منزل خود تحویل بگیرید.
                                </p>

                                <ul class="address">
                                    @foreach ($contacts as $contact)
                                        @if ($contact->type == 'office')
                                            <li>
                                                <i data-feather="home"></i>
                                                <a href="{{ $contact->link }}" onclick="javascript:void(0)"
                                                    style="width: 80%;">{{ $contact->name }}</a>
                                            </li>
                                        @elseif($contact->type == 'email')
                                            <li>
                                                <i data-feather="mail"></i>
                                                <a href="{{ $contact->link }}"
                                                    onclick="javascript:void(0)">{{ $contact->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="footer-title">
                            <h4>همراه با
                                <!--?= $shop_name ?-->
                            </h4>
                        </div>

                        <div class="footer-contain">
                            <ul>
                                <li>
                                    <a href="{{ route('about') }}" class="text-content">درباره ما</a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}" class="text-content">تماس با ما</a>
                                </li>
                                <li>
                                    <a href="{{ route('term') }}" class="text-content">قوانین و مقررات</a>
                                </li>
                                <li>
                                    <a href="{{ route('privacy') }}" class="text-content">سیاست‌های حریم خصوصی</a>
                                </li>
                                <li>
                                    <a href="{{ route('faqs') }}" class="text-content">پرسش‌های متداول</a>
                                </li>
                                {{-- <li>
                                    <a href="{{ route('certificate') }}" class="text-content">مجوز‌ها</a>
                                </li> --}}
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl col-lg-2 col-sm-3">
                        <div class="footer-title">
                            <h4>دسترسی سریع</h4>
                        </div>

                        <div class="footer-contain">
                            <ul>
                                <li>
                                    <a href="{{ route('index') }}" class="text-content">خانه</a>
                                </li>
                                <li>
                                    <a href="{{ route('shop') }}" class="text-content">فروشگاه</a>
                                </li>
                                <li>
                                    <a href="{{ route('cart.show') }}" class="text-content">سبد خرید</a>
                                </li>
                                <li>
                                    <a href="{{ route('login') }}" class="text-content">ورود / ثبت‌نام</a>
                                </li>
                                <li>
                                    <a href="{{ route('user.dashboard') }}" class="text-content">حساب کاربری</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-2 col-sm-3">
                        <div class="footer-title">
                            <h4>راهنمای خرید</h4>
                        </div>

                        <div class="footer-contain">
                            <ul>
                                <li>
                                    <a href="{{ route('search') }}" class="text-content">جستجوی محصول</a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}" class="text-content">مشاوره خرید</a>
                                </li>

                                <li>
                                    <a href="{{ route('cart.show') }}" class="text-content">ثبت سفارش</a>
                                </li>
                                <li>
                                    <a href="{{ route('user.user-orders') }}" class="text-content">پیگیری سفارش</a>
                                </li>
                                <li>
                                    <a href="{{ route('blogs') }}" class="text-content">تازه‌ها</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-sm-6">
                        <div class="footer-title">
                            <h4>تماس با ما</h4>
                        </div>

                        <div class="footer-contact">
                            <ul>
                                @foreach ($contacts as $contact)
                                    @if ($contact->type == 'phone')
                                        <li>
                                            <div class="footer-number">
                                                <i data-feather="phone"></i>
                                                <div class="contact-number">
                                                    <h5 class="text-content">{{ $contact->title }}</h5>
                                                    <h5>
                                                    </h5>
                                                    <a href="{{ $contact->link }}">
                                                        <h5>{{ $contact->name }}</h5>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    @elseif($contact->type == 'email')
                                        <li>
                                            <div class="footer-number">
                                                <i data-feather="mail"></i>
                                                <div class="contact-number">
                                                    <h5 class="text-content">{{ $contact->title }}</h5>
                                                    <a href="{{ $contact->link }}">
                                                        <h5>{{ $contact->name }}</h5>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-1 col-sm-3">
                        <a referrerpolicy="origin" aria-label="trust e-namad" target="_blank"
                            href="https://trustseal.enamad.ir/?id=488002&amp;Code=oGTSx4eqqe6BllJM4oEBNyC8wkBSqXtj"><img
                                width="125" height="136" loading="lazy" referrerpolicy="origin"
                                src="https://trustseal.enamad.ir/logo.aspx?id=488002&amp;Code=oGTSx4eqqe6BllJM4oEBNyC8wkBSqXtj"
                                alt="" style="cursor:pointer" code="oGTSx4eqqe6BllJM4oEBNyC8wkBSqXtj"></a>
                    </div>
                </div>
            </div>

            <div class="sub-footer section-small-space" style=" display: flex;flex-direction: column;align-items: center;justify-content: center;">
                <div class="reserve">
                    <p class="text-content">
                        Copyright 2025 © تمامی حقوق مادی و معنوی این وبسایت متعلق به {{ $shop_name }} می‌باشد.
                    </p>
                </div>

                <div class="social-link">
                    @foreach ($socials as $social)
                        @if($social->sidebar == 0)
                            <li>
                                <a href="{{ $social->link }}" target="_blank">
                                    <img src="/storage/{{ $social->icon }}"
                                        style="height: 25px;width:25px;object-fit:contain">
                                </a>
                            </li>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>





    </footer>





    <!-- Bg overlay Start -->
    <!-- Bg overlay End -->
    <div class="theme-option">
        <div class="back-to-top">
            <a id="back-to-top" href="#" aria-label="back to top" tabindex="0">
                <i class="fas fa-chevron-up"></i>
            </a>
        </div>
    </div>


    <style>
        img {
            max-width: 100%;
            height: auto;
        }
        li{
            font-size:13px !important;
        }
        .fa-chevron-down::before{
            font-size: 8px;
            margin-right: -5px;
        }
        header .header-nav .header-nav-left .category-dropdown .category-list{
            gap: 15px !important;
        }
        header span{
            font-size: 12px;
        }
    </style>

    <x-float-button />

    <!-- Tap to top start -->
    <div class="theme-option">
        <div class="back-to-top">
            <a id="back-to-top" href="#" aria-label="back to top">
                <i class="fas fa-chevron-up"></i>
            </a>
        </div>
    </div>







    <!-- jquery ui-->
    {{-- <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script> --}}
    <!-- Bootstrap js-->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap/bootstrap-notify.min.js') }}"></script>
    <!-- feather icon js-->
    <script src="{{ asset('assets/js/feather/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/feather/feather-icon.js') }}"></script>
    <!-- Lazyload Js -->
    <script src="{{ asset('assets/js/lazysizes.min.js') }}"></script>
    <!-- Slick js-->
    <script src="{{ asset('assets/js/slick/slick.js') }}"></script>
    <script src="{{ asset('assets/js/slick/slick-animation.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick/custom_slick.js') }}"></script>
    <!-- script js -->
    {{-- <script src="{{ asset('assets/js/script.js') }}"></script> --}}
    <!-- thme setting js -->
    <script src="{{ asset('assets/js/theme-setting.js') }}"></script>
    <!-- Price Range Js -->
    <script src="{{ asset('assets/js/ion.rangeSlider.min.js') }}"></script>
    <!-- sidebar open js -->
    <script src="{{ asset('assets/js/filter-sidebar.js') }}"></script>
    <!-- Quantity js -->
    <script src="{{ asset('assets/js/quantity-2.js') }}"></script>
    <!-- Zoom Js -->
    <script src="{{ asset('assets/js/jquery.elevatezoom.js') }}"></script>
    <script src="{{ asset('assets/js/zoom-filter.js') }}"></script>
    <!-- Timer Js -->
    {{-- <script src="{{ asset('assets/js/timer1.js') }}"></script> --}}
    <!-- Sticky-bar js -->
    <script src="{{ asset('assets/js/sticky-cart-bottom.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom-wow.js') }}"></script>


    <div class="bg-overlay" style="z-index: 0"></div>
</body>

</html>
