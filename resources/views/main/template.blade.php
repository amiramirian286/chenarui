@extends('layout.header')
@section('page_name')
    قالب های رایگان| چنار خیام
@endsection

@section('meta')
    <meta name="description" content="در این صفحه، برخی از نمونه کارهای شرکت برنامه نویسی چنار خیام را مشاهده می‌کنید.">
    <meta name="keywords"
        content="multipurpose, portfolio, blog, shop, e-commerce, modern, flat style, responsive,  business, corporate, mobile, bootstrap 4, html5, css3, jquery, js, gallery, slider, touch, creative, clean">
@endsection

@section('content')
    <x-breadcrumb title="قالب رایگان {{ $type == 'wordpress' ? 'ورد پرس' : 'html' }}" :category="['قالب سایت']"
        subtitle="قالب های رایگان چنارخیام" />

    <div class="container pb-5 mb-3">
        <div class="isotope-grid filter-grid cols-2">
            <div class="gutter-sizer"></div>
            <div class="grid-sizer"></div>
            @foreach ($templates as $template)
                <div class="grid-item mobile-apps mb-30 pb-2">
                    <div class="card portfolio-card"><a class="portfolio-thumb" href="{{ $template->demo_link }}"
                            target="_blank" rel="nofollow"><img src="{{ asset('storage/' . $template->image_path) }}"
                                alt="{{ $template->title }}" style="height: 345px;" /></a>
                        <div class="card-body">
                            <div class="portfolio-meta"><span><i class="fe-icon-user"></i>شرکت طراحی سایت چنار خیام</span>
                            </div>
                            <h5 class="portfolio-title"><a href="https://themes.woocommerce.com/storefront/" target="_blank"
                                    rel="nofollow">{{ $template->title }}
                                    <br>

                                </a></h5>
                            <div class="mt-2 row" style="gap: 5px">
                                <a href="{{ $template->dl_link }}" class="btn btn-style-5 btn-primary btn-sm">دانلود</a>
                                <a href="{{ $template->demo_link }}" class="btn btn-style-5 btn-secondary btn-sm">مشاهده
                                    دمو</a>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div><a class="tag-link" href="#">{{ $template->template_category?->title }}</a></div>
                            <div class="portfolio-meta"><a href="#"><i
                                        class="fe-icon-heart text-accent"></i>{{ $template->like }}</a></div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
    @if (count($features) > 0)
        <section>
            <div class="container pb-5">
                <h2 class="h3 block-title text-center">دانلود قالب {{ $type }} رایگان<small>در چنار خیام، بهترین
                        قالب های {{ $type }} را به صورت کاملا رایگان و بصورت اختصاصی دانلود کنید.</small></h2>
                <div class="row pt-3">
                    @foreach ($features as $feature)
                        <div class="col-lg-4 col-sm-6 mb-30">
                            <div class="icon-box text-center bg-white box-shadow mx-auto">
                                <div class="icon-box-icon">
                                    <img src="{{ asset('storage/' . $feature->image_path) }}" />
                                </div>
                                <h3 class="icon-box-title">{{ $feature->title }}</h3>
                                <p class="icon-box-text text-sm">
                                   {!! $feature->des !!}
                                </p>
                                
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    @endif
@endsection
