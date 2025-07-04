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
    <x-breadcrumb title="درباره ما" :category="['درباره ما']" />
    @foreach ($abouts as $about)
        <section class="fresh-vegetable-section section-lg-space">
            <div class="container-fluid-lg">
                <div class="row gx-xl-5 gy-xl-0 g-3 ratio_148">
                    <div class="col-xl-4 col-12">
                        <div class="row">
                            <div class="col-12">
                                <div class="fresh-image-2">
                                    <div>
                                        <img src="{{ asset('storage/'.$about->image) }}" class="bg-img blur-up lazyload"
                                            alt="درباره داروخانه دکتر سفیدپی بیشتر بدانید">
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-xl-8 col-12">
                        <div class="fresh-contain p-center-left">
                            <div>

                                <div class="delivery-list">
                                    <h3>
                                        <strong>
                                            {{ $about->title }}
                                        </strong>
                                    </h3>
                                    <p class="text-content">

                                        {!! $about->des !!}
                                    </p>
                                    
                                    <div>
                                        <img src="{{ asset('assets/images/delivery.svg') }}" style="width:30px" />
                                        <p>ارسال ارزان و سریع</p>
                                    </div>
                                    <div>
                                        <img src="{{ asset('assets/images/leaf.svg') }}" style="width:30px" />
                                        <p>لوازم آرایشی و بهداشتی اورجینال</p>
                                    </div>
                                    <div>
                                        <img src="{{ asset('assets/images/0x3D3vALVqIFKhN7l6T0ov9m5wISjycEEk2A5M6b.png') }}" style="width:30px" />
                                        <p>بالاترین تنوع</p>
                                    </div>
                                    <div>
                                        <img src="{{ asset('assets/images/b87ZH1B5M0j6p6FDrRYhgZelZDZVpHUNJVpVNU0w.png') }}" style="width:40px" />
                                        <p>مشاوره رایگان</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach
    <!-- Fresh Vegetable Section End -->

    <!-- Client Section Start -->
    <section class="client-section section-lg-space">
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-12">
                    <div class="about-us-title text-center">
                        <h2>چرا {{ $shop_name }}؟</h2>
                        <h3 class="center">چه چیزی {{ $shop_name }} را به داروخانه مورد اعتماد شما تبدیل کرده است؟</h3>
                    </div>

                    <div class="slider-3_1 product-wrapper">
                        <div>
                            <div class="clint-contain">
                                <div class="client-icon">
                                    <img src="{{ asset('assets/svg/3/work.svg') }}" class="blur-up lazyload" alt="تجربه بالا">
                                </div>
                                <h4>سالها تجربه</h4>
                                <p>
                                    با سالها تجربه در زمینه داروخانه و مشاوره دارویی و بهداشتی به بیماران، توانسته ایم
                                    سالها تجربه اندوخته را به کار گیریم، تا حداکثر رضایت را برای شما حاصل کنیم. </p>
                            </div>
                        </div>

                        <div>
                            <div class="clint-contain">
                                <div class="client-icon">
                                    <img src="{{ asset('assets/svg/3/buy.svg') }}" class="blur-up lazyload" alt="برندهای معتبر">
                                </div>
                                <h4>فروش معتبرترین برندهای بهداشتی</h4>
                                <p>
                                    {{ $shop_name }} تنها برندهای مورد اعتماد، اصل و دارای مجوزهای لازم را، که از
                                    سلامت
                                    و کارائی آنها اطمینان کامل دارد، به فروش می رساند. ما به سلامت شما اهمیت می دهیم.


                                </p>
                            </div>
                        </div>

                        <div>
                            <div class="clint-contain">
                                <div class="client-icon">
                                    <img src="{{ asset('assets/svg/3/user.svg') }}" class="blur-up lazyload" alt="رضایت مشتریان">
                                </div>
                                <h4>حداکثر رضایت مشتریان</h4>
                                <p>
                                    با ارائه مشاوره های دارویی و بهداشتی رایگان و اهمیت به نیازها و خواسته های شما، و
                                    احترام ۱۰۰ درصدی به مشتریان، بیشترین رضایت خاطر را برای مشتریان خود فراهم نموده ایم.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Client Section End -->



    <!-- Blog Section Start -->
    <section class="section-lg-space">
        <div class="container-fluid-lg">
            <div class="about-us-title text-center">
                <h4 class="text-content" style="color: black !important;">تازه‌ها</h4>
                <h2 class="center">آخرین مطالب </h2>




            </div>
            <div class="row">
                <div class="col-12">
                    <div class="slider-5 ratio_87">
                        @foreach ($blogs as $blog)
                            <x-blog :blog="$blog" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .delivery-list p {
            text-align: justify;
        }
        figure a img {
            max-width: 40px;
        }
        .figcaption{
            color:black !important;
        }
    </style>
@endsection
